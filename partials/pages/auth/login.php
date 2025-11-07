<div class="bg-white flex h-screen items-center justify-center">
    <a href="<?= BASE_URL ?>" class="fixed top-3 left-3 text-blue-600 w-max z-20 flex items-center gap-2"><i class="fi fi-rr-house-chimney"></i> <span class="hover:underline decoration-dashed underline-offset-8 mb-1">Go back homepage</span></a>
    <div class="w-full lg:w-1/2 h-full relative p-8 flex items-center justify-center">
        <div class="p-8 flex flex-col items-center">
            <img src="<?= BASE_URL ?>/assets/images/png-csu-logo.png" width="100" alt="CSU Logo">
            <div class="flex flex-col items-center gap-4 mt-5 mb-5">
                <label class="text-2xl">Welcome!</label>
                <label class="text-neutral-700">Login to your account</label>
            </div>
            <form id="login-form" method="post" action="<?= BASE_URL ?>/auth/login">
                <div class="flex flex-col gap-4 w-80">
                    <div class="flex flex-col gap-1 w-full max-w-80">
                        <label for="username" class="text-neutral-700 font-bold">Username</label>
                        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="username" name="username" autocomplete="off" autofocus>
                        <span id="username-err" class="text-red-600"></span>
                    </div>
                    <div class="flex flex-col gap-1 w-full max-w-80">
                        <label for="password" class="text-neutral-700 font-bold">Password</label>
                        <div class="relative flex items-center">
                            <input class="border pl-2 py-1 pr-[40px] rounded-md focus-visible:ring-4 w-full" type="password" id="password" name="password">
                            <button id="show-password-button" class="absolute right-[1px] h-[32px] w-[32px] bg-slate-100 rounded-e-md" type="button" title="Show password"><i class="fi fi-rr-eye flex items-center justify-center"></i></button>
                        </div>
                        <span id="password-err" class="text-red-600"></span>
                    </div>
                    <div class="flex items-center justify-between gap-2 my-2">
                        <div class="flex items-center gap-2 leading-none">
                            <input type="checkbox" id="chk-remember-me" name="remember-me" class="h-4 w-4">
                            <label for="chk-remember-me" class="h-3 select-none">Remember me</label>
                        </div>
                        <a href="<?= BASE_URL ?>/auth/forgot-password" class="text-blue-600 hover:underline decoration-dashed underline-offset-8 select-none">Forgot password?</a>
                    </div>
                    <button id="login-button" class="bg-primary disabled:bg-gray-300 disabled:cursor-not-allowed text-white p-2 font-medium rounded shadow-2xl outline-none mt-2 h-[40px] flex items-center justify-center gap-3">Login</button>
                </div>
                <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
            </form>
            <div class="max-w-[350px] w-full self-center mt-8 select-none flex flex-col items-center border-t pt-8 gap-2">
                <div>
                    New Student? <a href="<?= BASE_URL ?>/auth/activate-account" class="text-blue-600 hover:underline decoration-dashed underline-offset-8">Activate Account</a>
                </div>
                <small class="text-gray-500 text-center italic">Use your Student ID No. and Name to activate your scholarship portal account.</small>
            </div>
        </div>
    </div>

    <div class="hidden lg:flex lg:w-1/2 items-center justify-center h-full">
        <div class="hero-right h-full w-full flex items-end justify-center" style="background-image: url('<?= BASE_URL ?>/assets/images/jpg-csu-andrews-campus.jpg');">
            <div class="bg-white/90 p-8 font-bold text-3xl text-center text-primary w-full flex flex-col items-center gap-4 shadow-lg">
                <span>Cagayan State University - Andrews Campus</span>
                <span>Scholarship Portal</span>
            </div>
        </div>
    </div>
</div>