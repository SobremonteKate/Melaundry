document.addEventListener("DOMContentLoaded", function () {
    // Attach click event to each delete button to pass the customer ID to the modal
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function () {
            const customerId = this.getAttribute('data-customer-id');
            document.getElementById('confirmDelete').setAttribute('data-customer-id', customerId);
        });
    });

    // Confirm deletion
    document.getElementById('confirmDelete').addEventListener('click', function () {
        const customerId = this.getAttribute('data-customer-id');

        fetch('Customers.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'deleteCustomer=true&customerID=' + customerId
        })
            .then(response => response.text())
            .then(data => {
                // Close the modal using Bootstrap 5's JavaScript API
                const deleteModalEl = document.getElementById('deleteModal');
                const deleteModal = bootstrap.Modal.getInstance(deleteModalEl);
                if (deleteModal) {
                    deleteModal.hide();
                }

                // Remove the deleted row from the table
                const row = document.querySelector(`.btn-delete[data-customer-id='${customerId}']`)?.closest("tr");
                if (row) row.remove();

                // Optional: show a message
                alert(data);
            })
            .catch(error => {
                console.error('Error deleting customer:', error);
            });
    });
});
