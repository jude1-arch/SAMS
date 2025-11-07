<div class="bg-white flex h-screen items-center justify-center">
    <a href="<?= BASE_URL ?>/auth/login" class="fixed top-3 left-3 text-blue-600 w-max z-20 flex items-center gap-2"><i class="fi fi-rr-arrow-left"></i> <span class="hover:underline decoration-dashed underline-offset-8 mb-1">Back to Login</span></a>
    <div class="w-full lg:w-1/2 h-full relative p-8 flex items-center justify-center">
        <div class="p-8 flex flex-col items-center">
            <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" width="100" alt="CSU Logo">
            <div class="flex flex-col items-center gap-4 mt-5 mb-5">
                <label class="text-2xl">Reset Password</label>
                <label class="text-neutral-700 text-center">Enter your new password below</label>
                <?php if (isset($studentName)): ?>
                    <p class="text-sm text-gray-600">Resetting password for: <strong><?= htmlspecialchars($studentName) ?></strong></p>
                <?php endif; ?>
            </div>

            <?php if (isset($error)): ?>
                <div class="w-80 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <span class="block"><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="w-80 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <span class="block"><?= htmlspecialchars($success) ?></span>
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/auth/login" class="text-green-800 hover:underline font-medium">← Go to Login</a>
                    </div>
                </div>
            <?php else: ?>
                <form id="reset-password-form" method="post" action="<?= BASE_URL ?>/auth/reset-password">
                    <div class="flex flex-col gap-4 w-80">
                        <div class="flex flex-col gap-1 w-full max-w-80">
                            <label for="password" class="text-neutral-700 font-bold">New Password</label>
                            <div class="relative flex items-center">
                                <input class="border pl-2 py-1 pr-[40px] rounded-md focus-visible:ring-4 w-full" type="password" id="password" name="password" minlength="8" required>
                            </div>
                            <span id="password-err" class="text-red-600"></span>
                            <small class="text-gray-500">Password must be at least 8 characters long</small>
                        </div>

                        <div class="flex flex-col gap-1 w-full max-w-80">
                            <label for="confirm-password" class="text-neutral-700 font-bold">Confirm New Password</label>
                            <div class="relative flex items-center">
                                <input class="border pl-2 py-1 pr-[40px] rounded-md focus-visible:ring-4 w-full" type="password" id="confirm-password" name="confirm_password" minlength="8" required>
                            </div>
                            <span id="confirm-password-err" class="text-red-600"></span>
                        </div>

                        <button id="reset-password-button" class="bg-primary disabled:bg-gray-300 disabled:cursor-not-allowed text-white p-2 font-medium rounded shadow-2xl outline-none mt-4 h-[40px] flex items-center justify-center gap-3">Reset Password</button>
                    </div>
                    <input type="hidden" value="<?= $token ?? "" ?>" name="token">
                    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
                </form>
            <?php endif; ?>

            <div class="max-w-[350px] w-full self-center mt-8 select-none flex flex-col items-center border-t pt-8 gap-2">
                <div>
                    Remember your password? <a href="<?= BASE_URL ?>/auth/login" class="text-blue-600 hover:underline decoration-dashed underline-offset-8">Back to Login</a>
                </div>
                <small class="text-gray-500 text-center italic">For security reasons, this reset link will expire after 1 hour.</small>
            </div>
        </div>
    </div>

    <div class="hidden lg:flex lg:w-1/2 items-center justify-center h-full">
        <div class="hero-right h-full w-full flex items-end justify-center" style="background-image: url('<?= BASE_URL ?>/assets/images/jpg-csu-andrews-campus.jpg');">
            <div class="bg-white/90 p-8 font-bold text-3xl text-center text-primary w-full flex flex-col items-center gap-4 shadow-lg">
                <span>Cagayan State University - Andrews Campus</span>
                <span>Create New Password</span>
            </div>
        </div>
    </div>
</div>