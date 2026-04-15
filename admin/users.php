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
    <title>User Management - EquipRentals</title>
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <?php include_once 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">User Management</h1>
                <button id="openAddModalBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Add New User
                </button>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit User Modal -->
    <div id="userModal" class="fixed inset-0 bg-gray-800/50 backdrop-blur flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg w-full max-w-md">
            <h2 id="modalTitle" class="text-xl font-semibold p-6 pb-2">Add New User</h2>
            <div class="max-h-[80vh] overflow-y-auto px-6 pt-1 pb-5">
                <form id="userForm">
                    <input type="hidden" id="userId" name="id" value="">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" id="firstname" name="firstname" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" id="lastname" name="lastname" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" id="username" name="username" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select id="role" name="role" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                <option value="user">User</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password <span id="passwordHint" class="text-gray-400 text-xs">(min 6 chars)</span></label>
                            <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <p id="passwordNote" class="text-xs text-gray-500 mt-1">Leave blank to keep existing password when editing.</p>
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
        // Set the users menu item as active-menu
        document.querySelector('#sidebar-nav a[href="users.php"]').classList.add('active-menu');

        // User Modal References
        const modal = document.getElementById('userModal');
        const openBtn = document.getElementById('openAddModalBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const form = document.getElementById('userForm');
        const modalTitle = document.getElementById('modalTitle');
        const userIdInput = document.getElementById('userId');
        const passwordField = document.getElementById('password');
        const passwordNote = document.getElementById('passwordNote');
        const passwordHint = document.getElementById('passwordHint');

        openBtn.addEventListener('click', () => {
            modalTitle.textContent = 'Add New User';
            userIdInput.value = '';
            form.reset();
            passwordField.required = true;
            passwordNote.classList.remove('hidden');
            passwordHint.classList.remove('hidden');
            modal.classList.remove('hidden');
        });

        closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });

        let loadUsers = async () => {
            await fetch('../backend/admin/user-list.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('usersTableBody');
                    tbody.innerHTML = '';
                    if (!data.length) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No users found.</td></tr>';
                        return;
                    }
                    data.forEach(user => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                        <td class="px-6 py-4 text-sm text-gray-900">${user.id}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${user.firstname} ${user.lastname}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">${user.username}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">${user.email}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs rounded-full ${user.role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'}">${user.role}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <button onclick="editUser(${user.id})" class="text-blue-600 hover:text-blue-900 mr-3"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                        </td>
                    `;
                        tbody.appendChild(row);
                    });
                });
        }

        let editUser = async (id) => {
            await fetch(`../backend/admin/user-get.php?id=${id}`)
                .then(res => res.json())
                .then(user => {
                    modalTitle.textContent = 'Edit User';
                    userIdInput.value = user.id;
                    document.getElementById('firstname').value = user.firstname;
                    document.getElementById('lastname').value = user.lastname;
                    document.getElementById('username').value = user.username;
                    document.getElementById('email').value = user.email;
                    document.getElementById('phone').value = user.phone || '';
                    document.getElementById('role').value = user.role;
                    passwordField.required = false;
                    passwordField.value = '';
                    passwordNote.classList.remove('hidden');
                    passwordHint.classList.add('hidden');
                    modal.classList.remove('hidden');
                });
        };

        let deleteUser = async (id) => {
            if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                fetch('../backend/admin/user-delete.php', {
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
                        if (data.success) loadUsers();
                        else alert(data.message);
                    });
            }
        };

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            const id = data.id;
            const url = id ? '../backend/admin/user-update.php' : '../backend/admin/user-create.php';

            // If password empty in edit mode, remove it from payload
            if (id && !data.password) delete data.password;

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
                        loadUsers();
                    } else {
                        alert(result.message);
                    }
                });
        });

        document.addEventListener('DOMContentLoaded', loadUsers);
    </script>
</body>

</html>