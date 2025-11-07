<?php
$currentPath = getCurrentPath($_SERVER);
?>
<nav id="navbar" class="sticky top-0 z-50 w-full transition-colors duration-300">
    <div class="flex items-center justify-between px-6 max-w-7xl h-[65px] w-full mx-auto">
        <div>
            <a href="<?= BASE_URL ?>" class="flex items-center gap-4">
                <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" alt="CSU Logo" width="35">
            </a>
        </div>
        <?php if (session('user,role') === 'student'): ?>
            <nav class="hidden flex-1 items-center justify-center gap-6 md:flex">
                <a href="<?= BASE_URL ?>" class="group relative inline-block py-1 text-sm font-medium transition-colors duration-300 <?= $currentPath === "/" ? "text-primary" : "hover:text-primary" ?>">
                    Home
                    <span class="absolute bottom-0 left-0 h-0.5 transition-all duration-300 ease-out bg-primary <?= $currentPath === "/" ? "w-full" : "w-0 group-hover:w-full" ?>"></span>
                </a>
                <a href="<?= BASE_URL ?>/scholarships" class="group relative inline-block py-1 text-sm font-medium transition-colors duration-300 text-muted-foreground <?= str_contains($currentPath, "scholarships") ? "text-primary" : "hover:text-primary" ?>"">
                    Scholarships
                    <span class=" absolute bottom-0 left-0 h-0.5 transition-all duration-300 ease-out bg-primary <?= str_contains($currentPath, "scholarships") ? "w-full" : "w-0 group-hover:w-full" ?>"></span>
                </a>
                <a href="<?= BASE_URL ?>/my-applications" class="group relative inline-block py-1 text-sm font-medium transition-colors duration-300 text-muted-foreground <?= str_contains($currentPath, "my-applications") ? "text-primary" : "hover:text-primary" ?>"">
                    My Applications
                    <span class=" absolute bottom-0 left-0 h-0.5 transition-all duration-300 ease-out bg-primary <?= str_contains($currentPath, "my-applications") ? "w-full" : "w-0 group-hover:w-full" ?>"></span>
                </a>
            </nav>
        <?php endif ?>
        <div class="flex items-center gap-8">
            <?php if (session('user,role') === 'student'): ?>
                <div class="relative mt-2">
                    <button id="notifBtn" class="relative focus:outline-none">
                        <i id="notifBell" data-count="<?= $inAppNotifications['unreadCount'] ?>" class="fi fi-rr-bell text-2xl block"></i>
                        <?php if (!empty($inAppNotifications) && $inAppNotifications['unreadCount'] > 0): ?>
                            <span
                                class="absolute h-[22px] w-[22px] -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 border border-white">
                                <?= $inAppNotifications['unreadCount'] ?>
                            </span>
                        <?php endif; ?>
                    </button>
                    <div id="notifDropdown"
                        class="hidden absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <div class="p-3 border-b font-semibold text-neutral-700">Notifications</div>

                        <ul class="max-h-60 overflow-y-auto">
                            <?php if (!empty($inAppNotifications['notifications'])): ?>
                                <?php foreach ($inAppNotifications['notifications'] as $notif): ?>
                                    <li class="hover:bg-gray-50">
                                        <a href="<?= BASE_URL . htmlspecialchars($notif->link) ?>?notif=<?= $notif->id ?>"
                                            class="block px-4 py-2 text-sm text-gray-700 <?= $notif->is_read === 0 ? "font-black" : "font-normal" ?>">
                                            <div class="flex">
                                                <?= htmlspecialchars($notif->title) ?>
                                                <?php if ($notif->is_read === 0): ?>
                                                    <div class="w-2 h-2 bg-primary rounded-full"></div>
                                                <?php endif ?>
                                            </div>
                                            <div class="text-sm text-gray-500"><?= htmlspecialchars($notif->message) ?></div>
                                            <small class="block w-full border-b"><?= convertTZ($notif->created_at, 'M d, Y h:i A') ?></small>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="px-4 py-3 text-sm text-gray-500">No new notifications</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="relative">
                    <button
                        id="userMenuButton"
                        type="button"
                        class="text-flex items-center justify-center font-extrabold rounded-full bg-white shadow-md h-12 w-12 text-lg hover:scale-95 duration-100 transition-transform hover:border"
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
                        <nav class="flex flex-col justify-center md:hidden">
                            <a href="<?= BASE_URL ?>" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">
                                Home
                            </a>
                            <a href="<?= BASE_URL ?>/scholarships" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">
                                Scholarships
                            </a>
                            <a href=" <?= BASE_URL ?>/my-applications" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">
                                My Applications
                            </a>
                        </nav>
                        <a href=" <?= BASE_URL ?>/my-profile" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">My Profile</a>
                        <a href="<?= BASE_URL ?>/auth/logout" class="block px-4 py-2 text-sm hover:bg-gray-100" role="menuitem">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login" class="bg-primary text-white py-2 px-5 rounded-md hover:bg-[#c94040] duration-300 hover:shadow-md hover:shadow-primary/20">Login</a>
            <?php endif ?>
        </div>
    </div>
</nav>