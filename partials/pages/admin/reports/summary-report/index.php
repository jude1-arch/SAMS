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
        <button id="manage-signatories-btn" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mr-2">
            Manage Signatories & Export to Excel
        </button>
        <button id="manage-signatories-pdf-btn" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            Manage Signatories & Export to PDF
        </button>
    </div>
    <div id="summary-report-content" class="overflow-x-auto">
        <table id="summary-report-table" class="min-w-full border border-gray-300 divide-y divide-gray-200 display hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Strategic Functions</th>
                    <?php if (session('user,role') !== 'campus_admin'): ?>
                        <?php foreach ($campuses as $campus): ?>
                            <th class="px-4 py-2 text-center text-sm font-semibold text-gray-600 w-[150px]"><?= $campus ?></th>
                        <?php endforeach; ?>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Total</th>
                    <?php else: ?>
                        <th id="ay" class="px-4 py-2 text-left text-sm font-semibold text-gray-600"></th>
                    <?php endif ?>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Percentage</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 relative">
            </tbody>
        </table>
    </div>
</div>

<div id="signatories-modal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg max-w-xl w-full p-6 animate-fade-in">
        <form id="export-excel-form" method="GET">
            <p class="text-xl font-bold">Signatories (optional) - Excel Export</p>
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
            <div class="flex justify-end gap-4 mt-6">
                <button type="button" id="cancel-signatories-btn" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Export to Excel
                </button>
            </div>
        </form>
    </div>
</div>

<div id="signatories-pdf-modal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg max-w-xl w-full p-6 animate-fade-in">
        <form id="export-pdf-form" method="GET">
            <p class="text-xl font-bold">Signatories (optional) - PDF Export</p>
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
            <div class="flex justify-end gap-4 mt-6">
                <button type="button" id="cancel-signatories-pdf-btn" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Export to PDF
                </button>
            </div>
        </form>
    </div>
</div>