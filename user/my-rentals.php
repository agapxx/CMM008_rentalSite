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
    <title>My Rentals - EquipRent</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">My Rentals</h1>
                <p class="text-gray-600 text-sm">Track your rental requests and history</p>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 mb-6">
                <nav class="flex space-x-4">
                    <button id="tabActive" class="px-4 py-2 text-sm font-medium border-b-2 border-blue-600 text-blue-600">Active & Pending</button>
                    <button id="tabHistory" class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">History</button>
                </nav>
            </div>

            <!-- Active Rentals Table -->
            <div id="activeRentalsSection">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody id="activeRentalsBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>

            <!-- History Table (hidden initially) -->
            <div id="historySection" class="hidden">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Returned</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody id="historyBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Set the my-rentals menu item as active-menu
        document.querySelector('#sidebar-nav a[href="my-rentals.php"]').classList.add('active-menu');
    
        let allRentals = [];

        function loadRentals() {
            fetch('../backend/user/my-rentals.php')
                .then(res => res.json())
                .then(data => {
                    allRentals = data;
                    renderActiveRentals();
                    renderHistory();
                });
        }

        function renderActiveRentals() {
            const tbody = document.getElementById('activeRentalsBody');
            tbody.innerHTML = '';
            const active = allRentals.filter(r =>
                r.request_status === 'pending' ||
                (r.request_status === 'approved' && r.return_status !== 'confirmed')
            );

            if (active.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No active rentals.</td></tr>';
                return;
            }

            active.forEach(r => {
                const row = document.createElement('tr');
                const requested = new Date(r.requested_at).toLocaleDateString();
                const dueDate = r.due_date ? new Date(r.due_date).toLocaleDateString() : '-';

                let statusBadge = '';
                let actionBtn = '';
                if (r.request_status === 'pending') {
                    statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Approval</span>';
                    actionBtn = '<span class="text-gray-400">Waiting</span>';
                } else if (r.request_status === 'approved') {
                    if (r.return_status === 'not_requested') {
                        statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>';
                        actionBtn = `<button onclick="requestReturn(${r.id})" class="text-blue-600 hover:text-blue-900"><i class="fas fa-undo-alt"></i> Return</button>`;
                    } else if (r.return_status === 'pending') {
                        statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Return Pending</span>';
                        actionBtn = '<span class="text-gray-400">Awaiting confirmation</span>';
                    }
                } else if (r.request_status === 'rejected') {
                    statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
                    actionBtn = '<span class="text-gray-400">-</span>';
                }

                row.innerHTML = `
                <td class="px-6 py-4 text-sm text-gray-900">
                    <div class="font-medium">${r.equipment_name}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">${r.quantity}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${requested}</td>
                <td class="px-6 py-4 text-sm">${statusBadge}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${dueDate}</td>
                <td class="px-6 py-4 text-sm">${actionBtn}</td>
            `;
                tbody.appendChild(row);
            });
        }

        function renderHistory() {
            const tbody = document.getElementById('historyBody');
            tbody.innerHTML = '';
            const history = allRentals.filter(r =>
                r.request_status === 'rejected' ||
                (r.request_status === 'approved' && r.return_status === 'confirmed')
            );

            if (history.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No history.</td></tr>';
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
                <td class="px-6 py-4 text-sm text-gray-900">${r.equipment_name}</td>
                <td class="px-6 py-4 text-sm text-gray-900">${r.quantity}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${requested}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${returned}</td>
                <td class="px-6 py-4 text-sm">${statusBadge}</td>
            `;
                tbody.appendChild(row);
            });
        }

        window.requestReturn = function(rentalId) {
            if (confirm('Confirm return request?')) {
                fetch('../backend/user/request-return.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            rental_id: rentalId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            loadRentals();
                            alert('Return request submitted.');
                        } else {
                            alert(data.message);
                        }
                    });
            }
        };

        // Tab switching
        document.getElementById('tabActive').addEventListener('click', () => {
            document.getElementById('activeRentalsSection').classList.remove('hidden');
            document.getElementById('historySection').classList.add('hidden');
            document.getElementById('tabActive').classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('tabHistory').classList.remove('border-blue-600', 'text-blue-600');
        });

        document.getElementById('tabHistory').addEventListener('click', () => {
            document.getElementById('activeRentalsSection').classList.add('hidden');
            document.getElementById('historySection').classList.remove('hidden');
            document.getElementById('tabHistory').classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('tabActive').classList.remove('border-blue-600', 'text-blue-600');
        });

        document.addEventListener('DOMContentLoaded', loadRentals);
    </script>
</body>

</html>