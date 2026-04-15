<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Equipment Rental</title>
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/fa/css/all.min.css">
    <!-- Check if Database and Backend have been configured -->
    <script>
        (async function () {
            await fetch('backend/check_db_connect.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.configured) {
                        // Redirect backend have not been configured
                        window.location.href = 'setup.html';
                    }
                })
                .catch(error => {
                    console.error('Configuration check failed:', error);
                    window.location.href = 'setup.html';
                });
        })();
    </script>
</head>

<body class="bg-gray-100 h-screen flex items-center justify-center p-4">

    <div class="flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-xl shadow-lg overflow-hidden">

        <!-- Project Info -->
        <div class="w-full md:w-1/2 bg-blue-600 text-white p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-6">
                <i class="fas fa-toolbox text-4xl mb-4"></i>
                <h1 class="text-3xl font-bold mb-2">EquipRentals</h1>
                <p class="text-blue-100 text-sm uppercase tracking-wider">Equipment Rental System</p>
            </div>

            <p class="text-blue-50 mb-6 leading-relaxed">
                A simple and secure platform for managing equipment inventory.
                Rent tools, track returns, and keep everything organised.
            </p>

            <div class="space-y-3 text-blue-100">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span>Search and rent equipment</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span>Real‑time availability</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span>Role‑based access control</span>
                </div>
            </div>

            <div class="mt-8 text-sm text-blue-200">
                <i class="far fa-copyright mr-1"></i> 2026 EquipRentals
            </div>
        </div>

        <!-- Login Form -->
        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-gray-800">Welcome back</h2>
                <p class="text-gray-500 text-sm mt-1">Please sign in to continue</p>
            </div>

            <form id="loginForm" class="space-y-5">
                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user text-gray-400 mr-2"></i>Username
                    </label>
                    <input type="text" id="username" name="username" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        placeholder="Enter your username">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-lock text-gray-400 mr-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        placeholder="* * * * * * * *">
                </div>

                <!-- Role selection -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user-tag text-gray-400 mr-2"></i>Sign in as
                    </label>
                    <select id="role" name="role" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="user">User</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Log in
                </button>
            </form>

            <!-- Link to registration page -->
            <p class="mt-5 text-sm text-center text-gray-600">
                Don't have an account?
                <a href="register.php" class="text-blue-600 hover:underline font-medium">Register here</a>
            </p>
        </div>
    </div>

    <!-- Basic client‑side validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('loginForm');

            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent default form submission
                const username = document.getElementById('username').value.trim();
                const password = document.getElementById('password').value;

                if (password.length < 6) {
                    event.preventDefault();
                    alert('Password must be at least 6 characters long.');
                    return;
                }

                let formData = new FormData(form);

                fetch('backend/login.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if(data.role === 'admin') {
                                window.location.href = 'admin/index.php';
                            } else {
                                window.location.href = 'user/index.php';
                            }
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred. Please try again.');
                    });


            });
        });
    </script>
</body>

</html>