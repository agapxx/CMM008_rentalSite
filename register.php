<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Equipment Rental</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-6">
            <i class="fas fa-user-plus text-3xl text-blue-600 mb-2"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Create an account</h2>
            <p class="text-gray-500 text-sm mt-1">Join EquipRentals as a user</p>
        </div>

        <form id="registerForm" class="space-y-4">
            <!-- Full Name -->
            <div>
                <label for="fullname" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-user-circle text-gray-400 mr-2"></i>Full Name
                </label>
                <input type="text" id="fullname" name="fullname" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Philip Evans">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-envelope text-gray-400 mr-2"></i>Email
                </label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="philsevans@gmail.com">
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-user text-gray-400 mr-2"></i>Username
                </label>
                <input type="text" id="username" name="username" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Choose a username (e.g., philip_evans)">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-lock text-gray-400 mr-2"></i>Password
                </label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="At least 6 characters">
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-lock text-gray-400 mr-2"></i>Confirm Password
                </label>
                <input type="password" id="confirm_password" name="confirm_password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Re‑type your password">
            </div>
            
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg transition duration-200 flex items-center justify-center gap-2 mt-2">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>

        <p class="mt-6 text-sm text-center text-gray-600">
            Already have an account?
            <a href="index.php" class="text-blue-600 hover:underline font-medium">Sign in</a>
        </p>
    </div>

    <!-- Basic client‑side validation for registration -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('registerForm');

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                const password = document.getElementById('password').value;
                const confirm = document.getElementById('confirm_password').value;

                if (password.length < 6) {
                    event.preventDefault();
                    alert('Password must be at least 6 characters long.');
                    return;
                }

                if (password !== confirm) {
                    event.preventDefault();
                    alert('Passwords do not match.');
                    return;
                }
                let formData = new FormData(form);

                fetch('backend/register.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                           window.location.href="index.php?status=successful"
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