document.addEventListener('DOMContentLoaded', function() {
  // Fetch chart data using the correct endpoint parameter
  fetch('AdminDB.php?api=dashboard_data')
    .then(response => response.json())
    .then(data => {
      console.log(data); // Check data in browser console
      const ctx = document.getElementById('myChart');
      
      // Extract weekly sales data
      const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
      const salesValues = daysOfWeek.map(day => data.WeeklySales[day] || 0);
      
      // Create bar chart with responsive configuration
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: daysOfWeek,
          datasets: [{
            label: 'Daily Sales Amount',
            data: salesValues,
            backgroundColor: [
              'rgba(54, 162, 235, 0.7)',   // Blue
              'rgba(75, 192, 192, 0.7)',    // Teal
              'rgba(153, 102, 255, 0.7)',   // Purple
              'rgba(255, 159, 64, 0.7)',    // Orange
              'rgba(255, 99, 132, 0.7)',    // Red
              'rgba(255, 205, 86, 0.7)',    // Yellow
              'rgba(201, 203, 207, 0.7)'    // Grey
            ],
            borderColor: [
              'rgb(54, 162, 235)',
              'rgb(75, 192, 192)',
              'rgb(153, 102, 255)',
              'rgb(255, 159, 64)',
              'rgb(255, 99, 132)',
              'rgb(255, 205, 86)',
              'rgb(201, 203, 207)'
            ],
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          layout: {
            padding: {
              left: 10,
              right: 20,
              top: 0,
              bottom: 10
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Amount'
              },
              ticks: {
                // Add PHP currency symbol to the y-axis labels
                callback: function(value) {
                  return '₱' + value.toFixed(2);
                }
              }
            },
            x: {
              title: {
                display: true,
                text: 'Day of Week'
              }
            }
          },
          plugins: {
            legend: {
              display: true,
              position: 'top'
            },
            tooltip: {
              callbacks: {
                // Add PHP currency symbol to the tooltip
                label: function(context) {
                  return 'Sales: ₱' + context.raw.toFixed(2);
                }
              }
            }
          }
        }
      });
    })
    .catch(error => {
      console.error('Error fetching chart data:', error);
      document.getElementById('myChart').innerHTML = 'Failed to load chart data. Please check console for details.';
    });
});