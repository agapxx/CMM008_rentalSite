<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Management - EquipRentals</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Rental Requests</h1>
                <p class="text-gray-600 text-sm">Manage rental approvals and returns</p>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-4 mb-6 flex flex-wrap gap-3 items-center">
                <label class="text-sm font-medium text-gray-700">Filter by status:</label>
                <select id="statusFilter" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                    <option value="all">All</option>
                    <option value="pending">Pending Approval</option>
                    <option value="approved">Active Rentals</option>
                    <option value="rejected">Rejected</option>
                    <option value="return_pending">Return Pending</option>
                    <option value="returned">Returned</option>
                </select>
                <button id="applyFilterBtn" class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-blue-700">Apply</button>
            </div>

            <!-- Rentals Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="rentalsTableBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Rejection Reason Modal -->
    <div id="rejectModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg w-full max-w-md">
            <h2 class="text-xl font-semibold p-6 pb-2">Reject Rental Request</h2>
            <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
                <form id="rejectForm">
                    <input type="hidden" id="rejectRentalId" name="id">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reason for rejection</label>
                        <textarea id="rejectionReason" name="reason" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" id="closeRejectModalBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        
        // Set the rentals menu item as active-menu
        document.querySelector('#sidebar-nav a[href="rentals.php"]').classList.add('active-menu');

        // References for rental management elements
        const rejectModal = document.getElementById('rejectModal');
        const closeRejectBtn = document.getElementById('closeRejectModalBtn');
        const rejectForm = document.getElementById('rejectForm');
        let currentRentalId = null;

        function loadRentals(filter = 'all') {
            let url = '../backend/admin/rental-list.php';
            if (filter !== 'all') url += `?filter=${filter}`;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('rentalsTableBody');
                    tbody.innerHTML = '';
                    if (!data.length) {
                        tbody.innerHTML = '<tr><td colspan="8" class="px-6 py-4 text-center text-gray-500">No rental requests found.</td></tr>';
                        return;
                    }
                    data.forEach(r => {
                        const row = document.createElement('tr');
                        const statusBadge = getStatusBadge(r);
                        const requestedDate = new Date(r.requested_at).toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric'
                        });
                        const dueDate = r.due_date ? new Date(r.due_date).toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric'
                        }) : '-';

                        row.innerHTML = `
                        <td class="px-6 py-4 text-sm text-gray-900">${r.id}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${r.equipment_name}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${r.username}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${r.quantity}</td>
                        <td class="px-6 py-4 text-sm">${statusBadge}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${requestedDate}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${dueDate}</td>
                        <td class="px-6 py-4 text-sm">${getActionButtons(r)}</td>
                    `;
                        tbody.appendChild(row);
                    });
                });
        }

        function getStatusBadge(r) {
            if (r.request_status === 'pending') return '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Approval</span>';
            if (r.request_status === 'rejected') return '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Rejected</span>';
            if (r.request_status === 'approved') {
                if (r.return_status === 'pending') return '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Return Pending</span>';
                if (r.return_status === 'confirmed') return '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Returned</span>';
                return '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>';
            }
            return '';
        }

        function getActionButtons(r) {
            let btns = '';
            if (r.request_status === 'pending') {
                btns += `<button onclick="approveRental(${r.id})" class="text-green-600 hover:text-green-900 mr-2"><i class="fas fa-check"></i> Approve</button>`;
                btns += `<button onclick="openRejectModal(${r.id})" class="text-red-600 hover:text-red-900"><i class="fas fa-times"></i> Reject</button>`;
            } else if (r.request_status === 'approved' && r.return_status === 'pending') {
                btns += `<button onclick="confirmReturn(${r.id})" class="text-blue-600 hover:text-blue-900"><i class="fas fa-undo-alt"></i> Confirm Return</button>`;
            } else if (r.request_status === 'approved' && r.return_status === 'not_requested') {
                btns += '<span class="text-gray-400">Waiting for return</span>';
            } else {
                btns += '<span class="text-gray-400">—</span>';
            }
            return btns;
        }

        let approveRental = async (id) => {
            if (!confirm('Approve this rental request?')) return;
            await fetch('../backend/admin/rental-approve.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) loadRentals(document.getElementById('statusFilter').value);
                    else alert(data.message);
                });
        };

        let openRejectModal = (id) => {
            currentRentalId = id;
            document.getElementById('rejectRentalId').value = id;
            document.getElementById('rejectionReason').value = '';
            rejectModal.classList.remove('hidden');
        };

        let confirmReturn = async (id) => {
            if (!confirm('Confirm that the equipment has been returned?')) return;
            await fetch('../backend/admin/rental-confirm-return.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) loadRentals(document.getElementById('statusFilter').value);
                    else alert(data.message);
                });
        };

        // Reject form submission
        rejectForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const reason = document.getElementById('rejectionReason').value;
            fetch('../backend/admin/rental-reject.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: currentRentalId,
                        reason: reason
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        rejectModal.classList.add('hidden');
                        loadRentals(document.getElementById('statusFilter').value);
                    } else {
                        alert(data.message);
                    }
                });
        });

        closeRejectBtn.addEventListener('click', () => rejectModal.classList.add('hidden'));
        rejectModal.addEventListener('click', (e) => {
            if (e.target === rejectModal) rejectModal.classList.add('hidden');
        });

        document.getElementById('applyFilterBtn').addEventListener('click', () => {
            loadRentals(document.getElementById('statusFilter').value);
        });

        document.addEventListener('DOMContentLoaded', () => loadRentals());
    </script>
</body>

</html>