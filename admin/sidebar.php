<aside class="w-64 bg-blue-800 text-white flex flex-col">
    <div class="p-5 border-b border-blue-700">
        <h2 class="text-2xl font-bold flex items-center gap-2">
            <i class="fas fa-toolbox"></i>
            <span>EquipRentals</span>
        </h2>
        <p class="text-blue-200 text-xs mt-1">Admin Panel</p>
    </div>

    <nav class="flex-1 p-4 space-y-2" id="sidebar-nav">
        <a href="index.php" class="flex items-center gap-3 px-3 py-2 rounded-lg">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span>Dashboard</span>
        </a>
        <a href="equipment.php" class="flex items-center gap-3 px-3 py-2 rounded-lg">
            <i class="fas fa-cogs w-5"></i>
            <span>Equipment</span>
        </a>
        <a href="users.php" class="flex items-center gap-3 px-3 py-2 rounded-lg">
            <i class="fas fa-users w-5"></i>
            <span>Users</span>
        </a>
        <a href="rentals.php" class="flex items-center gap-3 px-3 py-2 rounded-lg">
            <i class="fas fa-clipboard-list w-5"></i>
            <span>Rentals</span>
        </a>
        <a href="categories.php" class="flex items-center gap-3 px-3 py-2 rounded-lg">
            <i class="fas fa-tags w-5"></i>
            <span>Categories</span>
        </a>
    </nav>

    <div class="p-4 border-t border-blue-700">
        <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-user-circle text-2xl"></i>
            <div>
                <p class="text-sm font-medium">
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </p>
                <p class="text-xs text-blue-200">Administrator</p>
            </div>
        </div>
        <a href="../backend/logout.php"
            class="flex items-center gap-2 text-sm text-blue-200 hover:text-white transition">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>