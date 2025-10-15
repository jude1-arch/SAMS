<div class="w-full mx-auto bg-white shadow-md rounded-lg p-6">
    <form id="summary-report-filter-form" method="GET" class="flex gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium mb-1">Academic Period</label>
            <select id="academic_period" name="academic_period" class="border rounded p-2 w-48" required>
                <option value="">-- Select Year --</option>
                <?php foreach ($academicPeriods as $ap): ?>
                    <option value="<?= $ap->id ?>">
                        <?= $ap->schoolYear . ' - ' . $ap->semester ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Filter
            </button>
        </div>
    </form>
    <div class="items-end hidden mb-4" id="export-button-container">
        <form id="export-excel-form" method="GET">
            <p class="text-xl font-bold">Signatories</p>
            <div class="grid grid-cols-2 max-w-[768px] gap-4 mb-4">
                <div class="flex flex-col gap-2">
                    <div class="flex flex-col gap-2">
                        <label>Prepared By</label>
                        <input type="text" name="prepared_by" class="border rounded p-2">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label>Position</label>
                        <input type="text" name="prepared_by_position" class="border rounded p-2">
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="flex flex-col gap-2">
                        <label>Noted By</label>
                        <input type="text" name="noted_by" class="border rounded p-2">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label>Position</label>
                        <input type="text" name="noted_by_position" class="border rounded p-2">
                    </div>
                </div>
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Export as Excel File (.xlsx)
            </button>
        </form>
    </div>
    <table id="summary-report-table" class="min-w-full border border-gray-300 divide-y divide-gray-200 display hidden">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Strategic Functions</th>
                <?php if (session('user,role') !== 'campus_admin'): ?>
                    <?php foreach ($campuses as $campus): ?>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600"><?= $campus ?></th>
                    <?php endforeach; ?>
                <?php else: ?>
                    <th id="ay" class="px-4 py-2 text-left text-sm font-semibold text-gray-600"></th>
                <?php endif ?>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Percentage</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
        </tbody>
    </table>
</div>