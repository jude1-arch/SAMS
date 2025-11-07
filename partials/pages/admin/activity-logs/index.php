<div class="h-auto relative">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 pb-6 mt-6">
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10">
                <i class="fi fi-tr-task-checklist pt-2 text-2xl text-primary"></i>
            </div>
            <h3 class="mb-2 text-lg font-semibold">Total Logs</h3>
            <p class="text-base text-slate-500">All time activity logs</p>
            <p class="text-3xl absolute top-6 right-6"><?= number_format($activityStats['total']) ?></p>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-green-100">
                <i class="fi fi-tr-calendar-day pt-2 text-2xl text-green-600"></i>
            </div>
            <h3 class="mb-2 text-lg font-semibold">Today</h3>
            <p class="text-base text-slate-500">Activities today</p>
            <p class="text-3xl absolute top-6 right-6"><?= number_format($activityStats['today']) ?></p>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100">
                <i class="fi fi-tr-calendar-week pt-2 text-2xl text-blue-600"></i>
            </div>
            <h3 class="mb-2 text-lg font-semibold">This Week</h3>
            <p class="text-base text-slate-500">Activities this week</p>
            <p class="text-3xl absolute top-6 right-6"><?= number_format($activityStats['week']) ?></p>
        </div>

        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 transition-all duration-300 hover:shadow-lg w-full">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100">
                <i class="fi fi-tr-stats pt-2 text-2xl text-purple-600"></i>
            </div>
            <h3 class="mb-2 text-lg font-semibold">Top Action</h3>
            <p class="text-base text-slate-500">Most frequent action</p>
            <p class="text-lg absolute top-6 right-6 font-semibold">
                <?php
                $topAction = $activityStats['topActions'][0] ?? null;
                echo $topAction ? htmlspecialchars($topAction['action']) : 'N/A';
                ?>
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <div class="flex gap-4 mb-4 items-end flex-wrap">
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-2">Filter by Action:</label>
                <select id="filterByAction" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[200px] bg-white">
                    <option value="">All Actions</option>
                    <?php foreach ($filterOptions['actions'] as $action): ?>
                        <option value="<?= htmlspecialchars($action) ?>">
                            <?= htmlspecialchars($action) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-2">Filter by Resource:</label>
                <select id="filterByResource" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[200px] bg-white">
                    <option value="">All Resources</option>
                    <?php foreach ($filterOptions['resources'] as $resource): ?>
                        <option value="<?= htmlspecialchars($resource) ?>">
                            <?= htmlspecialchars($resource) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-2">Filter by User:</label>
                <select id="filterByUser" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[200px] bg-white">
                    <option value="">All Users</option>
                    <?php foreach ($filterOptions['users'] as $user): ?>
                        <option value="<?= htmlspecialchars($user['id']) ?>">
                            <?= htmlspecialchars($user['username']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-2">Date From:</label>
                <input type="date" id="filterDateFrom" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[150px] bg-white">
            </div>

            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-2">Date To:</label>
                <input type="date" id="filterDateTo" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[150px] bg-white">
            </div>

            <div class="flex flex-col">
                <button id="clearFilters" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition-colors duration-300">
                    <i class="fi fi-rr-refresh mr-2"></i>Clear Filters
                </button>
            </div>
        </div>

        <div class="flex gap-4 mt-4">
            <?php if (in_array(session('user,role'), ['superadmin', 'head_admin'])): ?>
                <button id="cleanupLogs" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors duration-300">
                    <i class="fi fi-rr-trash mr-2"></i>Cleanup Old Logs
                </button>
            <?php endif; ?>

            <button id="refreshTable" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors duration-300">
                <i class="fi fi-rr-refresh mr-2"></i>Refresh
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <table id="tbl-activity-logs"></table>
    </div>
</div>

<div id="activityLogDetailModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center p-4 min-h-screen">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-900">Activity Log Details</h3>
                    <button id="closeDetailModal" class="text-gray-400 hover:text-gray-600 text-2xl">
                        <i class="fi fi-rr-cross-small"></i>
                    </button>
                </div>
            </div>

            <div id="activityLogDetailContent" class="p-6">
            </div>
        </div>
    </div>
</div>

<div id="cleanupModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center p-4 min-h-screen">
        <div class="bg-white rounded-xl max-w-md w-full">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Cleanup Old Activity Logs</h3>
                <p class="text-gray-600 mb-4">This action will permanently delete old activity logs. Please specify how many days to keep:</p>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Days to keep:</label>
                    <input type="number" id="daysToKeep" value="365" min="30" max="3650" class="w-full border p-2 rounded-md">
                    <p class="text-xs text-gray-500 mt-1">Minimum: 30 days, Maximum: 10 years</p>
                </div>

                <div class="flex gap-4">
                    <button id="confirmCleanup" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors duration-300">
                        Confirm Cleanup
                    </button>
                    <button id="cancelCleanup" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/admin/activity-logs/datatable.js"></script>
<script src="<?= BASE_URL ?>/assets/js/admin/activity-logs/main.js"></script>

<div id="activityLogDetailModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center p-4 min-h-screen">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-900">Activity Log Details</h3>
                    <button id="closeDetailModal" class="text-gray-400 hover:text-gray-600 text-2xl">
                        <i class="fi fi-rr-cross-small"></i>
                    </button>
                </div>
            </div>

            <div id="activityLogDetailContent" class="p-6">
            </div>
        </div>
    </div>
</div>

<div id="cleanupModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center p-4 min-h-screen">
        <div class="bg-white rounded-xl max-w-md w-full">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Cleanup Old Activity Logs</h3>
                <p class="text-gray-600 mb-4">This action will permanently delete old activity logs. Please specify how many days to keep:</p>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Days to keep:</label>
                    <input type="number" id="daysToKeep" value="365" min="30" max="3650" class="w-full border p-2 rounded-md">
                    <p class="text-xs text-gray-500 mt-1">Minimum: 30 days, Maximum: 10 years</p>
                </div>

                <div class="flex gap-4">
                    <button id="confirmCleanup" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors duration-300">
                        Confirm Cleanup
                    </button>
                    <button id="cancelCleanup" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/admin/activity-logs/datatable.js"></script>
<script src="<?= BASE_URL ?>/assets/js/admin/activity-logs/main.js"></script>
<div id="cleanupModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Cleanup Old Activity Logs</h3>
            <p class="text-gray-600 mb-4">This action will permanently delete old activity logs. Please specify how many days to keep:</p>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Days to keep:</label>
                <input type="number" id="daysToKeep" value="365" min="30" max="3650" class="w-full border p-2 rounded-md">
                <p class="text-xs text-gray-500 mt-1">Minimum: 30 days, Maximum: 10 years</p>
            </div>

            <div class="flex gap-4">
                <button id="confirmCleanup" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors duration-300">
                    Confirm Cleanup
                </button>
                <button id="cancelCleanup" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition-colors duration-300">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>