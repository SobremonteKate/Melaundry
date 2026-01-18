document.querySelectorAll('#edit').forEach(button => {
    button.addEventListener('click', function() {
      // Get the customer data from the button's data attributes
      const customerId = this.getAttribute('data-customer-id');
      const fullname = this.getAttribute('data-fullname');
      const contact = this.getAttribute('data-contact');
      const address = this.getAttribute('data-address');
  
      // Set the values in the modal form fields
      document.getElementById('editCustomerId').value = customerId;  // Hidden field for customer ID
      document.getElementById('editCustomerName').value = fullname;  // Full name field
      document.getElementById('editCustomerContact').value = contact;  // Contact field
      document.getElementById('editCustomerAddress').value = address;  // Address field
    });
  });
  