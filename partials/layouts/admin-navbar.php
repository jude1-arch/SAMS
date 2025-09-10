<nav class="bg-primary text-white shadow-md absolute top-0 left-0 w-full">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex-shrink-0">
                <a href="<?= BASE_URL ?>/admin/dashboard" class="flex items-center gap-4">
                    <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" alt="CSU Logo" width="35">
                </a>
            </div>

            <div class="relative">
                <button
                    id="userMenuButton"
                    type="button"
                    class="flex items-center justify-center font-extrabold rounded-full p-2 bg-white/15 h-12 w-12 text-lg hover:scale-95 duration-100 transition-transform hover:border"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-controls="userDropdown">
                    <?= $avatar ?>
                </button>
                <div
                    id="userDropdown"
                    role="menu"
                    aria-label="User menu"
                    class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg ring-1 ring-black/5 py-1 hidden z-50">
                    <a href="<?= BASE_URL ?>/admin/profile" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">Profile</a>
                    <a href="<?= BASE_URL ?>/auth/logout" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">Logout</a>
                </div>
            </div>

        </div>
    </div>
</nav>