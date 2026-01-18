document.addEventListener('DOMContentLoaded', () => {
    // ====== LAUNDRY MODAL FUNCTIONALITY ======
    const laundryTable = document.getElementById('laundryModalTable');
    const laundryForm = document.getElementById('laundryForm');
    
    if (laundryTable && laundryForm) {
      // IMPORTANT FIX: Use the correct ID for the laundry original fullname
      const laundryOriginalFullname = document.getElementById('laundry_original_fullname');
      
      // Add click event listener to laundry table rows
      laundryTable.addEventListener('click', (event) => {
        const row = event.target.closest('tr');
        if (!row) return;
        
        // Get data from the clicked row
        const nameElement = row.querySelector('.service-name');
        const serviceElement = row.querySelector('.service-subtext');
        const statusElement = row.querySelector('.badge-status');
        
        if (!nameElement || !serviceElement || !statusElement) return;
        
        const fullname = nameElement.textContent.trim();
        const service = serviceElement.textContent.trim();
        const status = statusElement.textContent.trim();
        
        // IMPORTANT FIX: Set form values using the correct IDs
        laundryOriginalFullname.value = fullname;
        document.getElementById('laundry_fullname').value = fullname;
        document.getElementById('servicesAvail').value = service;
        
        // Set the appropriate laundry status option
        const laundryStatSelect = document.getElementById('laundryStat');
        if (status.toLowerCase().includes('completed')) {
          laundryStatSelect.value = 'Completed';
        } else {
          laundryStatSelect.value = 'Pending';
        }
        
        console.log('Selected laundry row data:', { fullname, service, status });
      });
      
      // Form validation before submission
      laundryForm.addEventListener('submit', (event) => {
        // Check if a customer has been selected
        if (!laundryOriginalFullname.value.trim()) {
          event.preventDefault();
          alert('Please select a customer first by clicking on a row in the table');
          return false;
        }
        
        // For update action, check if fields are filled
        if (event.submitter.value === 'update') {
          const fullname = document.getElementById('laundry_fullname').value.trim();
          const service = document.getElementById('servicesAvail').value.trim();
          const status = document.getElementById('laundryStat').value;
          
          if (!fullname || !service || status === 'Choose an option') {
            event.preventDefault();
            alert('Please fill all fields (Name, Service, and Status)');
            return false;
          }
        }
        
        // All good, let the form submit
        return true;
      });
    }
  
    // ====== PAYMENT MODAL FUNCTIONALITY ======
    const paymentTable = document.getElementById('paymentModalTable');
    const paymentForm = document.querySelector('#paymentModal form');
    
    if (paymentTable && paymentForm) {
      const paymentOriginalFullname = paymentForm.querySelector('input[name="original_fullname"]');
      
      // Add click event listener to payment table rows
      paymentTable.addEventListener('click', (event) => {
        const row = event.target.closest('tr');
        if (!row || !row.dataset.fullname) return;
        
        // Get data from the clicked row
        const fullname = row.dataset.fullname;
        const amountText = row.querySelector('.service-subtext').textContent.trim();
        const amount = amountText.replace(/[^\d.]/g, ''); // Extract only numbers
        const status = row.querySelector('.badge-status').textContent.trim();
        
        // Set form values
        paymentOriginalFullname.value = fullname;
        document.getElementById('payment_fullname').value = fullname;
        document.getElementById('payment_amount').value = amount;
        
        // Set the appropriate payment status option
        const paymentStatus = document.getElementById('payment_status');
        if (status.toLowerCase().includes('paid')) {
          paymentStatus.value = 'Paid';
        } else {
          paymentStatus.value = 'Pending Payment';
        }
        
        console.log('Selected payment row data:', { fullname, amount, status });
      });
      
      // Form validation before submission
      paymentForm.addEventListener('submit', (event) => {
        if (!paymentOriginalFullname.value.trim()) {
          event.preventDefault();
          alert('Please select a customer by clicking on a row in the table');
          return false;
        }
        
        // For update action, ensure payment fields are filled
        if (event.submitter.name === 'action' && event.submitter.value === 'update') {
          const fullname = document.getElementById('payment_fullname').value.trim();
          const amount = document.getElementById('payment_amount').value.trim();
          const status = document.getElementById('payment_status').value;
          
          if (!fullname || !amount || status === 'Choose an option') {
            event.preventDefault();
            alert('Please fill all payment fields (Name, Amount, and Status)');
            return false;
          }
        }
        
        return true;
      });
    }
    
    // ====== SORTING FUNCTIONALITY ======
    
    // Sort laundry table
    window.sortLaundryTable = function(sortOption, isModal = false) {
      const tableId = isModal ? 'laundryModalTable' : 'laundrytable';
      const tableBody = document.getElementById(tableId).querySelector('tbody');
      
      if (!tableBody) return;
      
      const rows = Array.from(tableBody.querySelectorAll('tr'));
      
      rows.sort((a, b) => {
        const aName = a.querySelector('.service-name')?.textContent.toLowerCase() || '';
        const bName = b.querySelector('.service-name')?.textContent.toLowerCase() || '';
        const aService = a.querySelector('.service-subtext')?.textContent.toLowerCase() || '';
        const bService = b.querySelector('.service-subtext')?.textContent.toLowerCase() || '';
        const aStatus = a.querySelector('.badge-status')?.textContent.toLowerCase() || '';
        const bStatus = b.querySelector('.badge-status')?.textContent.toLowerCase() || '';
        
        switch (sortOption) {
          case 'service-asc':
            return aName.localeCompare(bName) || aService.localeCompare(bService);
          case 'service-desc':
            return bName.localeCompare(aName) || bService.localeCompare(aService);
          case 'status-asc': // Pending first
            return (aStatus.includes('pending') ? -1 : 1) - (bStatus.includes('pending') ? -1 : 1);
          case 'status-desc': // Completed first
            return (aStatus.includes('completed') ? -1 : 1) - (bStatus.includes('completed') ? -1 : 1);
          default:
            return 0;
        }
      });
      
      // Clear and re-add sorted rows
      while (tableBody.firstChild) {
        tableBody.removeChild(tableBody.firstChild);
      }
      
      rows.forEach(row => tableBody.appendChild(row));
    };
    
    // Sort payment table
    window.sortPaymentTable = function(sortOption, isModal = false) {
      const tableId = isModal ? 'paymentModalTable' : 'paymentTable';
      const tableBody = document.getElementById(tableId).querySelector('tbody');
      
      if (!tableBody) return;
      
      const rows = Array.from(tableBody.querySelectorAll('tr'));
      
      rows.sort((a, b) => {
        const aName = a.querySelector('.service-name')?.textContent.toLowerCase() || '';
        const bName = b.querySelector('.service-name')?.textContent.toLowerCase() || '';
        const aStatus = a.querySelector('.badge-status')?.textContent.toLowerCase() || '';
        const bStatus = b.querySelector('.badge-status')?.textContent.toLowerCase() || '';
        
        switch (sortOption) {
          case 'name-asc':
            return aName.localeCompare(bName);
          case 'name-desc':
            return bName.localeCompare(aName);
          case 'status-asc': // Pending first
            return (aStatus.includes('pending') ? -1 : 1) - (bStatus.includes('pending') ? -1 : 1);
          case 'status-desc': // Paid first
            return (aStatus.includes('paid') ? -1 : 1) - (bStatus.includes('paid') ? -1 : 1);
          default:
            return 0;
        }
      });
      
      // Clear and re-add sorted rows
      while (tableBody.firstChild) {
        tableBody.removeChild(tableBody.firstChild);
      }
      
      rows.forEach(row => tableBody.appendChild(row));
    };
    
    // ====== FILTERING FUNCTIONALITY ======
    
    // Filter laundry table
    window.filterLaundryTable = function(searchValue) {
      const input = searchValue.toLowerCase();
      const tables = [
        document.getElementById('laundrytable')?.querySelector('tbody'),
        document.getElementById('laundryModalTable')?.querySelector('tbody')
      ];
      
      tables.forEach(tableBody => {
        if (!tableBody) return;
        
        const rows = tableBody.getElementsByTagName('tr');
        
        for (let row of rows) {
          const name = row.querySelector('.service-name')?.textContent.toLowerCase() || '';
          const service = row.querySelector('.service-subtext')?.textContent.toLowerCase() || '';
          const status = row.querySelector('.badge-status')?.textContent.toLowerCase() || '';
          
          if (name.includes(input) || service.includes(input) || status.includes(input)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        }
      });
    };
    
    // Filter payment table
    window.filterPaymentTable = function(searchValue) {
      const input = searchValue.toLowerCase();
      const tables = [
        document.getElementById('paymentTable')?.querySelector('tbody'),
        document.getElementById('paymentModalTable')?.querySelector('tbody')
      ];
      
      tables.forEach(tableBody => {
        if (!tableBody) return;
        
        const rows = tableBody.getElementsByTagName('tr');
        
        for (let row of rows) {
          const name = row.querySelector('.service-name')?.textContent.toLowerCase() || '';
          const amount = row.querySelector('.service-subtext')?.textContent.toLowerCase() || '';
          const status = row.querySelector('.badge-status')?.textContent.toLowerCase() || '';
          
          if (name.includes(input) || amount.includes(input) || status.includes(input)) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        }
      });
    };
  });