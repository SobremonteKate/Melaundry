document.addEventListener('DOMContentLoaded', function() {
  console.log('EmpDBScript.js is loaded and running');
  // Fetch chart data from the correct endpoint
  fetch('empDB.php?getChartData=true')
    .then(response => response.json())
    .then(data => {
      console.log(data); // Check data in browser console
      const ctx = document.getElementById('myChart');

      new Chart(ctx, {
        type: 'pie',
        data: {
          labels: ['Pending', 'Completed'],
          datasets: [{
            label: 'Order Status',
            data: [data.Pending, data.Completed],
            backgroundColor: [
              'rgb(255, 205, 86)',   // Yellow (Pending)
              'rgb(75, 192, 192)'    // Teal (Completed)
            ],
            hoverOffset: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              align: 'center',
              labels: {
                usePointStyle: true,
                boxWidth: 10,
                padding: 15
              }
            }
          },
          layout: {
            padding: 10
          }
        }
      });
    })
    .catch(error => {
      console.error('Error fetching chart data:', error);
      // Add more detailed error handling
      document.querySelector('.chart-container').innerHTML += 
        '<div class="alert alert-danger mt-3">Failed to load chart data. Please check console for details.</div>';
    });
});