document.getElementById("sort").addEventListener("change", function () {
    const sortValue = this.value;
    const tbody = document.getElementById("customerTableBody");
    const rows = Array.from(tbody.querySelectorAll("tr"));

    rows.sort((a, b) => {
        const nameA = a.querySelector("td").textContent.trim().toLowerCase();
        const nameB = b.querySelector("td").textContent.trim().toLowerCase();

        if (sortValue === "name-asc") {
            return nameA.localeCompare(nameB);
        } else if (sortValue === "name-desc") {
            return nameB.localeCompare(nameA);
        } else {
            return 0; // no sort or default
        }
    });

    // Clear and re-append rows
    tbody.innerHTML = "";
    rows.forEach(row => tbody.appendChild(row));
});

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");

    searchInput.addEventListener("input", function () {
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll("#customerTableBody tr");

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
});
