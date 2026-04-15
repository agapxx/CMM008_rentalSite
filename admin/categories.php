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
    <title>Category Management - EquipRentals</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <!-- Top bar -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Category Management</h1>
                <button id="openAddModalBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Add New Category
                </button>
            </div>

            <!-- Categories Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Data loaded via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Category Modal -->
    <div id="categoryModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg w-full max-w-md p-6">
            <h2 id="modalTitle" class="text-xl font-semibold mb-4">Add New Category</h2>
            <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
            <form id="categoryForm">
                <input type="hidden" id="categoryId" name="id" value="">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="closeModalBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save</button>
                </div>
            </form>
            </div>
        </div>
    </div>

    <script>
        // Set the categories menu item as active-menu
        document.querySelector('#sidebar-nav a[href="categories.php"]').classList.add('active-menu');

        // Reference elements
        const modal = document.getElementById('categoryModal');
        const openBtn = document.getElementById('openAddModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const form = document.getElementById('categoryForm');
        const modalTitle = document.getElementById('modalTitle');
        const categoryIdInput = document.getElementById('categoryId');

        // Open modal for adding
        openBtn.addEventListener('click', () => {
            modalTitle.textContent = 'Add New Category';
            categoryIdInput.value = '';
            form.reset();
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

        // Load categories table
        function loadCategories() {
            fetch('../backend/admin/categories-list.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('categoriesTableBody');
                    tbody.innerHTML = '';
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No categories found.</td></tr>';
                        return;
                    }
                    data.forEach(cat => {
                        const row = document.createElement('tr');
                        const createdDate = new Date(cat.created_at).toLocaleDateString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric'
                        });
                        row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${cat.id}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">${cat.name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${createdDate}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button onclick="editCategory(${cat.id})" class="text-blue-600 hover:text-blue-900 mr-3"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteCategory(${cat.id})" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                        </td>
                    `;
                        tbody.appendChild(row);
                    });
                });
        }

        // Edit category
        window.editCategory = function(id) {
            fetch(`../backend/admin/category-get.php?id=${id}`)
                .then(res => res.json())
                .then(cat => {
                    modalTitle.textContent = 'Edit Category';
                    categoryIdInput.value = cat.id;
                    document.getElementById('name').value = cat.name;
                    modal.classList.remove('hidden');
                });
        };

        // Delete category
        window.deleteCategory = function(id) {
            if (confirm('Are you sure you want to delete this category? Equipment in this category will be affected.')) {
                fetch('../backend/admin/category-delete.php', {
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
                            loadCategories();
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
            const url = id ? '../backend/admin/category-update.php' : '../backend/admin/category-create.php';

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
                        loadCategories();
                    } else {
                        alert('Error: ' + result.message);
                    }
                });
        });

        // Initial load
        document.addEventListener('DOMContentLoaded', loadCategories);
    </script>
</body>

</html>