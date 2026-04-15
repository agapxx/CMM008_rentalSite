<?php
// Start session and check admin access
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
    <title>Admin Dashboard - EquipRentals</title>
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="./../assets/css/styles.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="./../assets/fa/css/all.min.css">
</head>

<body class="bg-gray-100">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar include -->
        <?php include_once 'sidebar.php'; ?>

        <!-- Main Dashboard Content -->
        <main class="flex-1 overflow-y-auto p-6">

            <!-- Top bar -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
                <div class="text-sm text-gray-600">
                    <i class="far fa-calendar-alt mr-1"></i>
                    <span id="currentDate"></span>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Card: Total Equipment -->
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-blue-100 p-3 mr-4">
                        <i class="fas fa-tools text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Equipment</p>
                        <p id="totalEquipment" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>

                <!-- Card: Total Users -->
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-green-100 p-3 mr-4">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p id="totalUsers" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>

                <!-- Card: Pending Rentals -->
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-yellow-100 p-3 mr-4">
                        <i class="fas fa-hourglass-half text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Pending Requests</p>
                        <p id="pendingRentals" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>

                <!-- Card: Active Rentals -->
                <div class="bg-white rounded-lg shadow p-5 flex items-center">
                    <div class="rounded-full bg-purple-100 p-3 mr-4">
                        <i class="fas fa-hand-holding text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Active Rentals</p>
                        <p id="activeRentals" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>

            <!-- Recent Rental Requests Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Recent Rental Requests</h2>
                    <a href="rentals.php" class="text-sm text-blue-600 hover:underline">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Equipment</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    User</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantity</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Requested</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody id="recentRentalsBody" class="bg-white divide-y divide-gray-200">
                            <!-- Rows will be inserted by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions / Additional Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Equipment Status Overview -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-md font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-pie text-blue-600"></i>
                        Equipment by Condition
                    </h3>
                    <div id="conditionContainer" class="space-y-3">
                        <!-- Condition bars will be inserted here -->
                    </div>
                </div>

                <!-- Recent Returns Pending Confirmation -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-md font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-undo-alt text-green-600"></i>
                        Returns Pending Confirmation
                    </h3>
                    <div id="pendingReturnsContainer">
                        <!-- List will be inserted here -->
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        // Set the dashborad menu item as active-menu
        document.querySelector('#sidebar-nav a[href="index.php"]').classList.add('active-menu');
        
        // Set current date in the top bar
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', options);

        // Fetch dashboard data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            fetch('../backend/admin/dashboard-data.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to load dashboard data');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updateSummaryCards(data.summary);
                        updateRecentRentals(data.recentRentals);
                        updateConditionBars(data.conditionData, data.summary.totalEquipment);
                        updatePendingReturns(data.pendingReturns);
                    } else {
                        console.error('Error:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    // Optionally show an error message to the user
                });
        });

        function updateSummaryCards(summary) {
            document.getElementById('totalEquipment').textContent = summary.totalEquipment;
            document.getElementById('totalUsers').textContent = summary.totalUsers;
            document.getElementById('pendingRentals').textContent = summary.pendingRentals;
            document.getElementById('activeRentals').textContent = summary.activeRentals;
        }

        function updateRecentRentals(rentals) {
            const tbody = document.getElementById('recentRentalsBody');
            tbody.innerHTML = '';

            if (rentals.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No recent rental requests.</td></tr>';
                return;
            }

            rentals.forEach(rental => {
                const row = document.createElement('tr');

                let statusBadgeClass = 'bg-yellow-100 text-yellow-800';
                if (rental.request_status === 'approved') statusBadgeClass = 'bg-green-100 text-green-800';
                if (rental.request_status === 'rejected') statusBadgeClass = 'bg-red-100 text-red-800';

                const requestedDate = new Date(rental.requested_at).toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });

                row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rental.equipment_name}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rental.username}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rental.quantity}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full capitalize ${statusBadgeClass}">
            ${rental.request_status}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${requestedDate}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">
          <a href="rental-detail.php?id=${rental.id}" class="text-blue-600 hover:text-blue-900">View</a>
        </td>
      `;
                tbody.appendChild(row);
            });
        }

        function updateConditionBars(conditionData, totalEquipment) {
            const container = document.getElementById('conditionContainer');
            container.innerHTML = '';

            if (conditionData.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-500">No equipment data available.</p>';
                return;
            }

            conditionData.forEach(cond => {
                const percentage = totalEquipment > 0 ? (cond.count / totalEquipment) * 100 : 0;

                const div = document.createElement('div');
                div.innerHTML = `
        <div>
          <div class="flex justify-between text-sm mb-1">
            <span>${cond.condition}</span>
            <span class="font-medium">${cond.count}</span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: ${percentage}%"></div>
          </div>
        </div>
      `;
                container.appendChild(div);
            });
        }

        function updatePendingReturns(returns) {
            const container = document.getElementById('pendingReturnsContainer');
            container.innerHTML = '';

            if (returns.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-500">No returns awaiting confirmation.</p>';
                return;
            }

            const ul = document.createElement('ul');
            ul.className = 'divide-y divide-gray-200';

            returns.forEach(ret => {
                const li = document.createElement('li');
                li.className = 'py-3 flex justify-between items-center';
                li.innerHTML = `
        <div>
          <p class="text-sm font-medium text-gray-800">${ret.equipment_name}</p>
          <p class="text-xs text-gray-500">User: ${ret.username}</p>
        </div>
        <a href="rental-detail.php?id=${ret.id}" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Review</a>
      `;
                ul.appendChild(li);
            });
            container.appendChild(ul);
        }
    </script>

</body>

</html>