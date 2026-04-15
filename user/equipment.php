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
    <title>Browse Equipment - EquipRent</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Browse Equipment</h1>
                <p class="text-gray-600 text-sm">Find and rent heavy equipment</p>
            </div>

            <!-- Filter Bar -->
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
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <button id="clearBtn" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50">
                        Clear
                    </button>
                </div>
            </div>

            <!-- Equipment Grid -->
            <div id="equipmentGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Cards will be inserted here by JavaScript -->
            </div>
        </main>
    </div>

    <!-- Rent Modal -->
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
                            <input type="number" id="rentQuantity" name="quantity" min="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <p class="text-xs text-gray-500 mt-1">Available: <span id="maxQuantity"></span></p>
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
        // Set the equipment menu item as active-menu
        document.querySelector('#sidebar-nav a[href="equipment.php"]').classList.add('active-menu');

        // Get elements
        const rentModal = document.getElementById('rentModal');
        const closeRentBtn = document.getElementById('closeRentModalBtn');
        const rentForm = document.getElementById('rentForm');

        // Load categories dropdown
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

        // Load equipment with filters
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
                    const grid = document.getElementById('equipmentGrid');
                    grid.innerHTML = '';
                    if (data.length === 0) {
                        grid.innerHTML = '<p class="text-gray-500 col-span-full text-center py-8">No equipment found.</p>';
                        return;
                    }
                    data.forEach(eq => {
                        const card = document.createElement('div');
                        card.className = 'bg-white rounded-lg shadow overflow-hidden';
                        card.innerHTML = `
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            ${eq.image_path ? `<img src="${eq.image_path}" alt="${eq.name}" class="h-full w-full object-cover">` : '<i class="fas fa-image text-gray-400 text-4xl"></i>'}
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800">${eq.name}</h3>
                            <p class="text-sm text-gray-500 mb-2">${eq.category_name || 'Uncategorized'}</p>
                            <p class="text-sm text-gray-700 mb-3">${eq.description ? eq.description.substring(0, 100) + '...' : 'No description available.'}</p>
                            <div class="flex justify-between items-center mb-3">
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">${eq.condition}</span>
                                <span class="text-sm font-medium">Available: ${eq.quantity}</span>
                            </div>
                            <button onclick="openRentModal(${eq.id}, '${eq.name.replace(/'/g, "\\'")}', ${eq.quantity})" 
                                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 ${eq.quantity == 0 ? 'opacity-50 cursor-not-allowed' : ''}" ${eq.quantity == 0 ? 'disabled' : ''}>
                                <i class="fas fa-cart-plus mr-2"></i>Rent Now
                            </button>
                        </div>
                    `;
                        grid.appendChild(card);
                    });
                });
        }

        // Open rent modal
        let openRentModal = (id, name, maxQty) => {
            document.getElementById('rentEquipmentId').value = id;
            document.getElementById('rentEquipmentName').value = name;
            document.getElementById('rentQuantity').max = maxQty;
            document.getElementById('rentQuantity').value = 1;
            document.getElementById('maxQuantity').textContent = maxQty;
            rentModal.classList.remove('hidden');
        };

        // Submit rent request
        rentForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const equipmentId = document.getElementById('rentEquipmentId').value;
            const quantity = document.getElementById('rentQuantity').value;

            fetch('../backend/user/rent-request.php', {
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
        document.getElementById('clearBtn').addEventListener('click', () => {
            document.getElementById('searchInput').value = '';
            document.getElementById('categoryFilter').value = '';
            document.getElementById('conditionFilter').value = '';
            loadEquipment();
        });
        document.getElementById('searchInput').addEventListener('keyup', (e) => {
            if (e.key === 'Enter') loadEquipment();
        });

        // Initial load
        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();
            loadEquipment();
        });
    </script>
</body>

</html>