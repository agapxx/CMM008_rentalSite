<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'user') {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental History - EquipRent</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Rental History</h1>
                <p class="text-gray-600 text-sm">View all your past rentals and rejected requests</p>
            </div>

            <!-- History Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Returned</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                        </tr>
                    </thead>
                    <tbody id="historyBody" class="bg-white divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        // Set the history menu item as active-menu
        document.querySelector('#sidebar-nav a[href="history.php"]').classList.add('active-menu');

        function loadHistory() {
            fetch('../backend/user/my-rentals.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('historyBody');
                    tbody.innerHTML = '';

                    const history = data.filter(r =>
                        r.request_status === 'rejected' ||
                        (r.request_status === 'approved' && r.return_status === 'confirmed')
                    );

                    if (history.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No rental history.</td></tr>';
                        return;
                    }

                    history.forEach(r => {
                        const row = document.createElement('tr');
                        const requested = new Date(r.requested_at).toLocaleDateString();
                        const returned = r.returned_at ? new Date(r.returned_at).toLocaleDateString() : '-';

                        let statusBadge = '';
                        if (r.request_status === 'rejected') {
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
                        } else {
                            statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Returned</span>';
                        }

                        row.innerHTML = `
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="font-medium">${r.equipment_name}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">${r.quantity}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${requested}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${returned}</td>
                        <td class="px-6 py-4 text-sm">${statusBadge}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="rental-detail.php?id=${r.id}" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    `;
                        tbody.appendChild(row);
                    });
                });
        }

        document.addEventListener('DOMContentLoaded', loadHistory);
    </script>
</body>

</html>