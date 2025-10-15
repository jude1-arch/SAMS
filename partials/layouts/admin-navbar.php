<nav class="bg-primary text-white shadow-md absolute top-0 left-0 w-full">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex gap-3 items-center">
                <a href="<?= BASE_URL ?>/admin/dashboard" class="flex items-center gap-4">
                    <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" alt="CSU Logo" width="35">
                </a>
                <button id="sidebarToggle" class="text-white focus:outline-none flex items-center">
                    <i class="fi fi-rr-menu-burger text-2xl h-6 inline-block"></i>
                </button>
            </div>
            <div class="flex items-center gap-8">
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
    </div>
</nav>