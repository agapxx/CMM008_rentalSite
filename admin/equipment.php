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
    <title>Equipment Management - EquipRentals</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <!-- Top bar -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Equipment Management</h1>
                <button id="openAddModalBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Add New Equipment
                </button>
            </div>

            <!-- Equipment Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Serial #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Condition</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Data loaded via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Equipment Modal -->
    <div id="equipmentModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg w-full max-w-md">
            <h2 id="modalTitle" class="text-xl font-semibold mb-4 px-6 py-3">Add New Equipment</h2>
            <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
                <form id="equipmentForm">
                    <input type="hidden" id="equipmentId" name="id" value="">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Equipment Name</label>
                            <input type="text" id="name" name="name" placeholder="Equipment Name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                            <select id="category_id" name="category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select category</option>
                                <!-- Categories loaded via JS -->
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
                            <input type="text" id="serial_number" name="serial_number" placeholder="Serial Number" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                            <select id="condition" name="condition" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                <option value="New">New</option>
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                                <option value="Under Repair">Under Repair</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" id="quantity" name="quantity" min="0" placeholder="Quantity" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea id="description" name="description" rows="3" placeholder="Enter Equipment Description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 resize-none"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image Path (optional)</label>
                            <input type="text" id="image_path" name="image_path" placeholder="Image Url/Path" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., images/excavator.jpg">
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" id="closeModalBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fa-solid fa-save"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Set the equipment menu item as active-menu
        document.querySelector('#sidebar-nav a[href="equipment.php"]').classList.add('active-menu');

        // Reference to modal and form elements
        const modal = document.getElementById('equipmentModal');
        const openBtn = document.getElementById('openAddModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const form = document.getElementById('equipmentForm');
        const modalTitle = document.getElementById('modalTitle');
        const equipmentIdInput = document.getElementById('equipmentId');

        // Open modal for adding
        openBtn.addEventListener('click', () => {
            modalTitle.textContent = 'Add New Equipment';
            equipmentIdInput.value = '';
            form.reset();
            loadCategories(); // Ensure dropdown is populated
            modal.classList.remove('hidden');
        });

        // Close modal
        closeBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });

        // Close modal on outside click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });

        // Load categories for dropdown
        let loadCategories =async () => {
            await fetch('../backend/admin/categories-list.php')
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('category_id');
                    select.innerHTML = '<option value="">Select category</option>';
                    data.forEach(cat => {
                        select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
                    });
                });
        }

        // Load equipment table
        function loadEquipment() {
            fetch('../backend/admin/equipment-list.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('equipmentTableBody');
                    tbody.innerHTML = '';
                    data.forEach(eq => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${eq.image_path ? `<img src="${eq.image_path}" alt="${eq.name}" class="h-10 w-10 object-cover rounded">` : '<i class="fas fa-image text-gray-400 text-xl"></i>'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${eq.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${eq.category_name || 'N/A'}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${eq.serial_number}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${eq.condition}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${eq.quantity}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button onclick="editEquipment(${eq.id})" class="text-blue-600 hover:text-blue-900 mr-3"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteEquipment(${eq.id})" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                        </td>
                    `;
                        tbody.appendChild(row);
                    });
                });
        }

        // Edit equipment
        let editEquipment = (id) => {
            fetch(`../backend/admin/equipment-get.php?id=${id}`)
                .then(res => res.json())
                .then(eq => {
                    modalTitle.textContent = 'Edit Equipment';
                    equipmentIdInput.value = eq.id;
                    document.getElementById('name').value = eq.name;
                    document.getElementById('serial_number').value = eq.serial_number;
                    document.getElementById('condition').value = eq.condition;
                    document.getElementById('quantity').value = eq.quantity;
                    document.getElementById('description').value = eq.description || '';
                    document.getElementById('image_path').value = eq.image_path || '';
                    loadCategories().then(() => {
                        document.getElementById('category_id').value = eq.category_id;
                    });
                    modal.classList.remove('hidden');
                });
        };

        // Delete equipment
        let deleteEquipment = (id) => {
            if (confirm('Are you sure you want to delete this equipment?')) {
                fetch('../backend/admin/equipment-delete.php', {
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
                        if (data.success) {
                            loadEquipment();
                        } else {
                            alert('Delete failed: ' + data.message);
                        }
                    });
            }
        };

        // Handle form submit (create/update)
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const id = data.id;
            const url = id ? '../backend/admin/equipment-update.php' : '../backend/admin/equipment-create.php';

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        modal.classList.add('hidden');
                        loadEquipment();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
        });

        // Initial load
        document.addEventListener('DOMContentLoaded', () => {
            loadEquipment();
            loadCategories();
        });
    </script>
</body>

</html>