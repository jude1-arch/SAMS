<div class="h-auto">
    <p class="mt-6 mb-6 font-bold">Statistics this semester</p>
    <div class="grid gap-6 md:justify-items-center md:grid-cols-3 lg:grid-cols-4 pb-4">
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10"><i class="fi fi-tr-clip-file pt-2 text-2xl text-primary"></i></div>
            <h3 class="mb-2 text-lg font-semibold">Total Applications</h3>
            <p class="text-base text-slate-500">Applications received this semester</p>
            <p class="text-5xl absolute top-6 right-6"><?= number_format($dashboardStats['total_applications']) ?></p>
        </div>
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10"><i class="fi fi-tr-memo-circle-check pt-2 text-2xl text-primary"></i></div>
            <h3 class="mb-2 text-lg font-semibold">Approved Scholars</h3>
            <p class="text-base text-slate-500">Currently benefiting from scholarships</p>
            <p class="text-5xl absolute top-6 right-6"><?= number_format($dashboardStats['approved_scholars']) ?></p>
        </div>
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full lg:col-span-1 md:col-span-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10"><i class="fi fi-tr-pending pt-2 text-2xl text-primary"></i></div>
            <h3 class="mb-2 text-lg font-semibold">Pending Applications</h3>
            <p class="text-base text-slate-500">Waiting for review</p>
            <p class="text-5xl absolute top-6 right-6"><?= number_format($dashboardStats['pending_applications']) ?></p>
        </div>
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full lg:col-span-1 md:col-span-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10"><i class="fi fi-tr-user-forbidden-alt pt-2 text-2xl text-primary"></i></div>
            <h3 class="mb-2 text-lg font-semibold">Rejected Applications</h3>
            <p class="text-base text-slate-500">Did not meet requirements</p>
            <p class="text-5xl absolute top-6 right-6"><?= number_format($dashboardStats['rejected_applications']) ?></p>
        </div>
    </div>
    <div class="mt-6 py-10 border-t flex flex-wrap">
        <div class="p-3 w-1/2 h-full">
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg h-full">
                <h3 class="mb-2 text-lg font-semibold">Applications Trend</h3>
                <div class="w-full h-full">
                    <canvas id="applications-trend"></canvas>
                </div>
            </div>
        </div>
        <div class="p-3 w-1/4 flex">
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg">
                <h3 class="mb-2 text-lg font-semibold">Application Status Distribution</h3>
                <div class="w-full">
                    <canvas id="application-status-distribution"></canvas>
                </div>
            </div>
        </div>
        <div class="p-3 w-1/4 flex">
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg">
                <h3 class="mb-2 text-lg font-semibold">Scholarship Type Distribution</h3>
                <div class="w-full">
                    <canvas id="scholarship-type-distribution"></canvas>
                </div>
            </div>
        </div>
        <div class="p-3 w-full flex">
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
                <h3 class="mb-2 text-lg font-semibold">Scholar Year Level Per Department Distribution</h3>
                <div class="">
                    Filter by Department:
                    <select id="department-filter" class="border border-gray-300 rounded-md p-2" multiple>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?= htmlspecialchars($department->code) ?>"><?= htmlspecialchars($department->code) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="w-full h-[350px]">
                    <canvas id="scholar-yearlevel-department-distribution"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>