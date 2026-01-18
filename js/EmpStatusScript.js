// Sort Laundry Table Preview
function sortLaundryTable(value, isModal = false) {
    const table = isModal 
        ? document.querySelector("#laundryModalTable tbody") 
        : document.querySelector("section.status-card.flex-fill.me-md-3 table.status-table tbody");
    const rows = Array.from(table.querySelectorAll("tr"));
    if (value === "default") {
        return;
    }
    rows.sort((a, b) => {
        const serviceA = a.querySelector("td:first-child .service-name").textContent.toLowerCase();
        const serviceB = b.querySelector("td:first-child .service-name").textContent.toLowerCase();
        const statusA = a.querySelector("td:last-child span").textContent.toLowerCase();
        const statusB = b.querySelector("td:last-child span").textContent.toLowerCase();

        switch (value) {
            case "service-asc":
                return serviceA.localeCompare(serviceB);
            case "service-desc":
                return serviceB.localeCompare(serviceA);
            case "status-asc":
                return statusA === "pending" ? -1 : 1;
            case "status-desc":
                return statusA === "completed" ? -1 : 1;
            default:
                return 0;
        }
    });
    rows.forEach((row) => table.appendChild(row));
}

// Sort Payment Table Preview
function sortPaymentTable(value, isModal = false) {
    const table = isModal 
        ? document.querySelector("#paymentModalTable tbody") 
        : document.querySelector("section.status-card.flex-fill.ms-md-3 table.status-table tbody");
    const rows = Array.from(table.querySelectorAll("tr"));
    if (value === "default") {
        return;
    }
    rows.sort((a, b) => {
        const nameA = a.querySelector("td:first-child .service-name").textContent.toLowerCase();
        const nameB = b.querySelector("td:first-child .service-name").textContent.toLowerCase();
        const statusA = a.querySelector("td:last-child span").textContent.toLowerCase();
        const statusB = b.querySelector("td:last-child span").textContent.toLowerCase();

        switch (value) {
            case "name-asc":
                return nameA.localeCompare(nameB);
            case "name-desc":
                return nameB.localeCompare(nameA);
            case "status-asc":
                return statusA.includes("pending") ? -1 : 1;
            case "status-desc":
                return statusA.includes("paid") ? -1 : 1;
            default:
                return 0;
        }
    });
    rows.forEach((row) => table.appendChild(row));
}