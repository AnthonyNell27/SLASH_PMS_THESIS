<div class="col-md-12">
    <h4 class="text-dark">Audit Logs</h4>
    <hr style="border-bottom:2px solid #000">

    <!-- Logs Table -->
    <div class="table-responsive">
        <div class="d-flex justify-content-between mb-2">
            <label for="records-per-page" class="form-label">Records per page:</label>
            <select id="records-per-page" class="form-select w-auto">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            <input type="text" id="search-logs" class="form-control w-auto" placeholder="Search logs..." style="width: 250px; margin-left: auto;">
        </div>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Time and Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <!-- Rows will be populated dynamically -->
            </tbody>
        </table>
    </div>

    <!-- Pagination Controls -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <button id="prev-btn" class="btn btn-primary" disabled>Previous</button>
        <span id="page-info" class="text-secondary">Page 1</span>
        <button id="next-btn" class="btn btn-primary">Next</button>
    </div>
</div>

<script>
let currentPage = 1;
let logsPerPage = 10;

// Fetch audit logs with pagination and search
function fetchAuditLogs(page = 1) {
    const recordsPerPage = document.getElementById('records-per-page').value;
    const search = document.getElementById('search-logs').value;

    fetch(`fetch_audit_logs.php?page=${page}&logs_per_page=${recordsPerPage}&search=${encodeURIComponent(search)}`)
        .then(response => response.json())
        .then(data => {
            let tbody = document.querySelector('.table tbody');
            tbody.innerHTML = ''; // Clear current rows

            if (data.error) {
                // If there's an error, display it
                tbody.innerHTML = `<tr><td colspan="4" class="text-center text-danger">${data.error}</td></tr>`;
                console.error('Error from fetch_audit_logs.php:', data.error);
            } else {
                // Populate the table with logs
                if (data.logs.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center text-warning">No logs available.</td></tr>`;
                } else {
                    data.logs.forEach(log => {
                        let row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${log.timestamp}</td>
                            <td>${log.user}</td>
                            <td>${log.action}</td>
                            <td>${log.details || 'N/A'}</td>
                        `;
                        tbody.appendChild(row);
                    });
                }

                // Update pagination controls
                document.getElementById('page-info').innerText = `Page ${data.current_page} of ${Math.ceil(data.total_logs / data.logs_per_page)}`;
                document.getElementById('prev-btn').disabled = data.current_page <= 1;
                document.getElementById('next-btn').disabled = data.current_page >= Math.ceil(data.total_logs / data.logs_per_page);

                // Save the current page
                currentPage = data.current_page;
            }
        })
        .catch(error => {
            console.error('Error fetching audit logs:', error);
            let tbody = document.querySelector('.table tbody');
            tbody.innerHTML = `<tr><td colspan="4" class="text-center text-danger">An error occurred while fetching logs.</td></tr>`;
        });
}

// Event listeners for pagination, records per page, and search
document.getElementById('prev-btn').addEventListener('click', () => {
    if (currentPage > 1) fetchAuditLogs(currentPage - 1);
});

document.getElementById('next-btn').addEventListener('click', () => {
    fetchAuditLogs(currentPage + 1);
});

document.getElementById('records-per-page').addEventListener('change', () => {
    fetchAuditLogs(1); // Reset to first page
});

document.getElementById('search-logs').addEventListener('input', () => {
    fetchAuditLogs(1); // Reset to first page
});

// Initial fetch
fetchAuditLogs();
</script>
