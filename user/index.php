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
    <title>User Dashboard - EquipRent</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <!-- Welcome header -->
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800 capitalize">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p class="text-gray-600 text-sm">Browse and rent heavy equipment</p>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-blue-100 p-3 mr-4">
                        <i class="fas fa-box text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Available Equipment</p>
                        <p id="totalAvailable" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-green-100 p-3 mr-4">
                        <i class="fas fa-hand-holding text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Active Rentals</p>
                        <p id="activeRentalsCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-yellow-100 p-3 mr-4">
                        <i class="fas fa-hourglass-half text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Pending Requests</p>
                        <p id="pendingRequestsCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" id="searchInput" placeholder="Equipment name..." class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select id="categoryFilter" class="px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">All Categories</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <select id="conditionFilter" class="px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="">Any Condition</option>
                            <option value="New">New</option>
                            <option value="Excellent">Excellent</option>
                            <option value="Good">Good</option>
                            <option value="Fair">Fair</option>
                        </select>
                    </div>
                    <button id="searchBtn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </div>

            <!-- Available Equipment Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Available Equipment</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Condition</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentTableBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>

            <!-- My Active Rentals -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">My Active Rentals</h2>
                    <a href="my-rentals.php" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rented Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody id="activeRentalsBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Rent Request Modal -->
    <div id="rentModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg w-full max-w-md">
            <h2 class="text-xl font-semibold p-6 pb-2">Request to Rent</h2>
            <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
                <form id="rentForm">
                    <input type="hidden" id="rentEquipmentId" name="equipment_id">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Equipment</label>
                            <input type="text" id="rentEquipmentName" readonly class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" id="rentQuantity" name="quantity" min="1" max="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <p id="maxQuantityHint" class="text-xs text-gray-500 mt-1">Maximum available: <span id="maxQuantity">1</span></p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" id="closeRentModalBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Set the dashborad menu item as active-menu
        document.querySelector('#sidebar-nav a[href="index.php"]').classList.add('active-menu');
        
        // Reference to modal elements
        const rentModal = document.getElementById('rentModal');
        const closeRentBtn = document.getElementById('closeRentModalBtn');
        const rentForm = document.getElementById('rentForm');

        // Load categories for filter dropdown
        function loadCategories() {
            fetch('../backend/user/categories-list.php')
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('categoryFilter');
                    select.innerHTML = '<option value="">All Categories</option>';
                    data.forEach(cat => {
                        select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
                    });
                });
        }

        // Load equipment list based on filters
        function loadEquipment() {
            const search = document.getElementById('searchInput').value;
            const category = document.getElementById('categoryFilter').value;
            const condition = document.getElementById('conditionFilter').value;

            let url = '../backend/user/equipment-list.php?';
            if (search) url += `search=${encodeURIComponent(search)}&`;
            if (category) url += `category=${category}&`;
            if (condition) url += `condition=${condition}&`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('equipmentTableBody');
                    tbody.innerHTML = '';
                    let totalAvailable = 0;
                    data.forEach(eq => {
                        totalAvailable += eq.quantity;
                        const row = document.createElement('tr');
                        row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${eq.image_path ? `<img src="${eq.image_path}" class="h-10 w-10 object-cover rounded">` : '<i class="fas fa-image text-gray-400 text-xl"></i>'}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="font-medium">${eq.name}</div>
                            <div class="text-xs text-gray-500">${eq.description ? eq.description.substring(0, 50) + '...' : ''}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">${eq.category_name || 'N/A'}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${eq.condition}</td>
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">${eq.quantity}</td>
                        <td class="px-6 py-4 text-sm">
                            <button onclick="openRentModal(${eq.id}, '${eq.name.replace(/'/g, "\\'")}', ${eq.quantity})" 
                                    class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700" ${eq.quantity == 0 ? 'disabled' : ''}>
                                <i class="fas fa-cart-plus mr-1"></i>Rent
                            </button>
                        </td>
                    `;
                        tbody.appendChild(row);
                    });
                    document.getElementById('totalAvailable').textContent = totalAvailable;
                });
        }

        // Load user's active rentals and pending requests
        function loadUserRentals() {
            fetch('../backend/user/my-rentals.php')
                .then(res => res.json())
                .then(data => {
                    const activeBody = document.getElementById('activeRentalsBody');
                    activeBody.innerHTML = '';
                    let activeCount = 0;
                    let pendingCount = 0;

                    data.forEach(rental => {
                        if (rental.request_status === 'approved' && rental.return_status !== 'confirmed') {
                            activeCount++;
                        }
                        if (rental.request_status === 'pending') {
                            pendingCount++;
                        }

                        // Only show active or pending in this table (limit to 5 recent)
                        if ((rental.request_status === 'approved' && rental.return_status !== 'confirmed') || rental.request_status === 'pending') {
                            const row = document.createElement('tr');
                            const rentedDate = rental.rented_at ? new Date(rental.rented_at).toLocaleDateString() : '-';
                            const dueDate = rental.due_date ? new Date(rental.due_date).toLocaleDateString() : '-';
                            let statusBadge = '';
                            let actionBtn = '';

                            if (rental.request_status === 'pending') {
                                statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending Approval</span>';
                                actionBtn = '<span class="text-gray-400">Waiting</span>';
                            } else if (rental.request_status === 'approved') {
                                if (rental.return_status === 'not_requested') {
                                    statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>';
                                    actionBtn = `<button onclick="requestReturn(${rental.id})" class="text-blue-600 hover:text-blue-900"><i class="fas fa-undo-alt"></i> Return</button>`;
                                } else if (rental.return_status === 'pending') {
                                    statusBadge = '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Return Pending</span>';
                                    actionBtn = '<span class="text-gray-400">Awaiting confirmation</span>';
                                }
                            }

                            row.innerHTML = `
                            <td class="px-6 py-4 text-sm text-gray-900">${rental.equipment_name}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">${rental.quantity}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">${rentedDate}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">${dueDate}</td>
                            <td class="px-6 py-4 text-sm">${statusBadge}</td>
                            <td class="px-6 py-4 text-sm">${actionBtn}</td>
                        `;
                            activeBody.appendChild(row);
                        }
                    });

                    if (activeBody.children.length === 0) {
                        activeBody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No active rentals.</td></tr>';
                    }

                    document.getElementById('activeRentalsCount').textContent = activeCount;
                    document.getElementById('pendingRequestsCount').textContent = pendingCount;
                });
        }

        // Open rent modal
        let openRentModal = (equipmentId, equipmentName, maxQty) => {
            document.getElementById('rentEquipmentId').value = equipmentId;
            document.getElementById('rentEquipmentName').value = equipmentName;
            document.getElementById('rentQuantity').max = maxQty;
            document.getElementById('rentQuantity').value = 1;
            document.getElementById('maxQuantity').textContent = maxQty;
            rentModal.classList.remove('hidden');
        };

        // Request return
        let requestReturn = async (id) => {
            if (confirm('Request to return this equipment?')) {
                await fetch('../backend/user/request-return.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            rental_id: id
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            loadUserRentals();
                            alert('Return request submitted. Waiting for admin confirmation.');
                        } else {
                            alert(data.message);
                        }
                    });
            }
        };

        // Handle rent form submission
        rentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const equipmentId = document.getElementById('rentEquipmentId').value;
            const quantity = document.getElementById('rentQuantity').value;

            await fetch('../backend/user/rent-request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        equipment_id: equipmentId,
                        quantity: quantity
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        rentModal.classList.add('hidden');
                        loadEquipment();
                        loadUserRentals();
                        alert('Rental request submitted. Waiting for admin approval.');
                    } else {
                        alert(data.message);
                    }
                });
        });

        // Event listeners
        closeRentBtn.addEventListener('click', () => rentModal.classList.add('hidden'));
        rentModal.addEventListener('click', (e) => {
            if (e.target === rentModal) rentModal.classList.add('hidden');
        });

        document.getElementById('searchBtn').addEventListener('click', loadEquipment);
        document.getElementById('searchInput').addEventListener('keyup', (e) => {
            if (e.key === 'Enter') loadEquipment();
        });

        // Initial load
        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();
            loadEquipment();
            loadUserRentals();
        });
    </script>
</body>

</html>