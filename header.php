<div class="fixed top-4 right-4 z-50">
    <div class="relative inline-block text-left">
        <button id="userMenuButton" class="flex items-center space-x-2 bg-white rounded-full shadow-lg border border-gray-200 pl-1 pr-3 py-1">
            <?php if(isset($_SESSION['first_name'])): ?>
                <?php
                $firstInitial = substr($_SESSION['first_name'], 0, 1);
                $lastInitial = isset($_SESSION['last_name']) ? substr($_SESSION['last_name'], 0, 1) : '';
                $initials = $firstInitial . $lastInitial;
                ?>
                <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium text-sm">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <span class="text-sm font-medium text-gray-800"><?= htmlspecialchars($_SESSION['first_name']) ?> <?= isset($_SESSION['last_name']) ? htmlspecialchars(substr($_SESSION['last_name'], 0, 1)).'.' : '' ?></span>
                <i class="fas fa-chevron-down text-xs text-gray-500 ml-1"></i>
            <?php else: ?>
                <div class="w-9 h-9 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-medium">G</div>
                <span class="text-sm font-medium text-gray-800">Guest</span>
            <?php endif; ?>
        </button>

        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 z-50 border">
            <?php if(isset($_SESSION['first_name'])): ?>
                <div class="px-4 py-3 border-b">
                    <div class="text-xs text-gray-500">Account</div>
                </div>
                <a href="profile.php" class="block px-4 py-2.5 text-sm hover:bg-gray-50"><i class="fas fa-user-circle mr-3"></i> My Profile</a>
                <form method="POST" action="logout.php">
                    <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 border-t">
                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                    </button>
                </form>
            <?php else: ?>
                <a href="login.php" class="block px-4 py-2.5 text-sm text-blue-600 hover:bg-gray-50"><i class="fas fa-sign-in-alt mr-3"></i> Login</a>
                <a href="register.php" class="block px-4 py-2.5 text-sm hover:bg-gray-50 border-t"><i class="fas fa-user-plus mr-3"></i> Create Account</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userMenuButton = document.getElementById('userMenuButton');
    const userDropdown = document.getElementById('userDropdown');

    if (userMenuButton && userDropdown) {
        userMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function() {
            userDropdown.classList.add('hidden');
        });
    }
});
</script>
