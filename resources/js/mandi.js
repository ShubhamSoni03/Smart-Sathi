document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Client-Side Live Search for Market Column
    const searchInput = document.getElementById('market-search');
    const tableBody = document.getElementById('mandi-table-body');
    let debounceTimer;

    if (searchInput && tableBody) {
        searchInput.addEventListener('input', function (e) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const filter = e.target.value.toLowerCase();
                const rows = tableBody.getElementsByTagName('tr');

                Array.from(rows).forEach(row => {
                    // Skip the 'no records' row
                    if (row.children.length > 1) {
                        const marketText = row.children[1].textContent.toLowerCase();
                        if (marketText.includes(filter)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            }, 250); 
        });
    }

    // 2. Table Header Sorting Logic
    const getCellValue = (tr, idx) => tr.children[idx].innerText || tr.children[idx].textContent;

    const comparer = (idx, asc) => (a, b) => ((v1, v2) => {
        // Strip out currency symbols/commas to allow numeric sorting
        const num1 = parseFloat(v1.replace(/[^0-9.-]+/g, ""));
        const num2 = parseFloat(v2.replace(/[^0-9.-]+/g, ""));
        
        if (!isNaN(num1) && !isNaN(num2)) {
            return num1 - num2;
        }
        return v1.toString().localeCompare(v2);
    })(getCellValue(asc ? a : b, idx), getCellValue(asc ? b : a, idx));

    document.querySelectorAll('th.sortable').forEach(th => th.addEventListener('click', function () {
        const table = th.closest('table');
        const tbody = table.querySelector('tbody');
        const columnIndex = Array.from(th.parentNode.children).indexOf(th);
        
        // Toggle sort tracking boolean
        this.asc = !this.asc;
        
        Array.from(tbody.querySelectorAll('tr'))
            .sort(comparer(columnIndex, this.asc))
            .forEach(tr => tbody.appendChild(tr));
    }));
});