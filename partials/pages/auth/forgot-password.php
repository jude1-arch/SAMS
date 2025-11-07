<div class="bg-white flex h-screen items-center justify-center">
    <a href="<?= BASE_URL ?>/auth/login" class="fixed top-3 left-3 text-blue-600 w-max z-20 flex items-center gap-2"><i class="fi fi-rr-arrow-left"></i> <span class="hover:underline decoration-dashed underline-offset-8 mb-1">Back to Login</span></a>
    <div class="w-full lg:w-1/2 h-full relative p-8 flex items-center justify-center">
        <div class="p-8 flex flex-col items-center">
            <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" width="100" alt="CSU Logo">
            <div class="flex flex-col items-center gap-4 mt-5 mb-5">
                <label class="text-2xl">Forgot Password?</label>
                <label class="text-neutral-700 text-center">Enter your Student ID and email address to receive a password reset link</label>
            </div>
            <form id="forgot-password-form" method="post" action="<?= BASE_URL ?>/auth/forgot-password">
                <div class="flex flex-col gap-4 w-80">
                    <div class="flex flex-col gap-1 w-full max-w-80">
                        <label for="student-id" class="text-neutral-700 font-bold">Student ID Number</label>
                        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="student-id" name="student_id" placeholder="e.g., 2021-123456" autocomplete="off" autofocus>
                        <span id="student-id-err" class="text-red-600"></span>
                    </div>
                    <div class="flex flex-col gap-1 w-full max-w-80">
                        <label for="email" class="text-neutral-700 font-bold">Email Address</label>
                        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="email" id="email" name="email" placeholder="your.email@example.com">
                        <span id="email-err" class="text-red-600"></span>
                    </div>
                    <button id="forgot-password-button" class="bg-primary disabled:bg-gray-300 disabled:cursor-not-allowed text-white p-2 font-medium rounded shadow-2xl outline-none mt-4 h-[40px] flex items-center justify-center gap-3">Send Reset Link</button>
                </div>
                <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
            </form>
            <div class="max-w-[350px] w-full self-center mt-8 select-none flex flex-col items-center border-t pt-8 gap-2">
                <div>
                    Remember your password? <a href="<?= BASE_URL ?>/auth/login" class="text-blue-600 hover:underline decoration-dashed underline-offset-8">Back to Login</a>
                </div>
                <small class="text-gray-500 text-center italic">If you don't receive an email within a few minutes, please check your spam folder or contact support.</small>
            </div>
        </div>
    </div>

    <div class="hidden lg:flex lg:w-1/2 items-center justify-center h-full">
        <div class="hero-right h-full w-full flex items-end justify-center" style="background-image: url('<?= BASE_URL ?>/assets/images/jpg-csu-andrews-campus.jpg');">
            <div class="bg-white/90 p-8 font-bold text-3xl text-center text-primary w-full flex flex-col items-center gap-4 shadow-lg">
                <span>Cagayan State University - Andrews Campus</span>
                <span>Password Recovery</span>
            </div>
        </div>
    </div>
</div>