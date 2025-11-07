<div class="h-[1px] w-full bg-gray-200 mb-4"></div>
<form id="apply-scholarship-form" action="<?= BASE_URL ?>/applications/<?= $scholarshipDetail->id ?>" method="post" enctype="multipart/form-data">
    <div class="step">
        <div class="flex flex-wrap">
            <div class="w-max mb-4 p-4 rounded-md bg-primary/10 text-primary">Ensure that all your profile details are accurate and current.</div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>
        <h3 class="text-xl text-neutral-600 my-4">Personal Information</h3>
        <div class="flex flex-wrap -mx-2 space-y-6 mb-4">
            <div class="mb-2 w-full px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">ID Number</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full max-w-48 rounded py-1 px-2 flex items-center"><?= $studentProfile->id_number ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">First Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->first_name ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Middle Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->middle_name ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Last Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->last_name ?></div>
            </div>
            <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Suffix</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->suffix ?></div>
            </div>
            <div class="mb-2 w-32 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Sex</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->sex ?></div>
            </div>
            <div class="mb-2 w-64 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Birthdate</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= date('F j, Y', strtotime($studentProfile->birthdate)) ?></div>
            </div>
            <div class="mb-2 w-32 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Age</label>
                <?php
                $today = new DateTime();
                $dob = new DateTime($studentProfile->birthdate);

                $age = $today->diff($dob)->y;
                ?>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $age ?></div>
            </div>
            <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                <label for="contact-number" class="text-neutral-700 font-bold">Contact Number</label>
                <input class="border px-2 py-1 min-h-[38px] h-max rounded-md focus-visible:ring-4 w-full" type="text" id="contact-number" name="contact-number" value="<?= $studentProfile->contact_number ?>">
                <span id="contact-number-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-1/5 px-2">
                <label for="marital-status" class="text-neutral-700 font-bold">Marital Status</label>
                <select name="marital-status" id="marital-status" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->civil_status_id ?>">
                    <?php foreach ($civilStatuses as $cs): ?>
                        <option value="<?= $cs->id ?>" <?= $cs->id == $studentProfile->civil_status_id ? "selected" : "" ?>><?= $cs->name ?></option>
                    <?php endforeach ?>
                </select>
                <span id="marital-status-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-64 px-2">
                <label for="religion" class="text-neutral-700 font-bold">Religion</label>
                <select name="religion" id="religion" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->religion_id ?>">
                    <?php foreach ($religions as $r): ?>
                        <option value="<?= $r->id ?>" <?= $r->id == $studentProfile->religion_id ? "selected" : "" ?>><?= $r->name ?></option>
                    <?php endforeach ?>
                </select>
                <span id="religion-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-32 px-2">
                <label for="sibling-order" class="text-neutral-700 font-bold">Sibling Order</label>
                <select name="sibling-order" id="sibling-order" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->sibling_order_id ?>">
                    <?php foreach ($siblingOrders as $so): ?>
                        <option value="<?= $so->id ?>" <?= $so->id == $studentProfile->sibling_order_id ? "selected" : "" ?>><?= $so->name ?></option>
                    <?php endforeach ?>
                </select>
                <span id="sibling-order-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-2/12 px-2">
                <label for="indigenous-affiliation" class="text-neutral-700 font-bold">Indigenous Affiliation</label>
                <select name="indigenous-affiliation" id="indigenous-affiliation" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->indigenous_affiliation_id ?>">
                    <?php foreach ($indigenousAffilations as $ia): ?>
                        <option value="<?= $ia->id ?>" <?= $ia->id == $studentProfile->indigenous_affiliation_id ? "selected" : "" ?>><?= $ia->name ?></option>
                    <?php endforeach ?>
                </select>
                <span id="indigenous-affiliation-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-1/4 px-2">
                <label for="monthly-income-of-parents" class="text-neutral-700 font-bold">Monthly Income of Parents</label>
                <select name="monthly-income-of-parents" id="monthly-income-of-parents" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->parents_monthly_income_id ?>">
                    <?php foreach ($parentMonthlyIncomes as $pmi): ?>
                        <option value="<?= $pmi->id ?>" <?= $pmi->id == $studentProfile->parents_monthly_income_id ? "selected" : "" ?>><?= $pmi->range ?></option>
                    <?php endforeach ?>
                </select>
                <span id="monthly-income-of-parents-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 flex flex-col gap-1 w-1/4 px-2">
                <label for="citizenship" class="text-neutral-700 font-bold">Citizenship</label>
                <select name="citizenship" id="citizenship" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->citizenship ?>">
                    <?php foreach (["Filipino", "Dual Citizenship", "Foreigner"] as $c): ?>
                        <option value="<?= $c ?>" <?= $c == $studentProfile->citizenship ? "selected" : "" ?>><?= $c ?></option>
                    <?php endforeach ?>
                </select>
                <span id="citizenship-err" class="text-red-600"></span>
            </div>
            <div class="mb-2 w-full px-2 flex flex-col gap-1">
                <label for="address" class="text-neutral-700 font-bold">Address</label>
                <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="address" id="address" rows="3"><?= $studentProfile->address ?></textarea>
                <span id="address-err" class="text-red-600"></span>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>
        <h3 class="text-xl text-neutral-600 my-4">Academic Information</h3>
        <div class="flex flex-wrap -mx-2 space-y-4 mb-4">
            <div class="w-full">
                <div class="mb-2 flex flex-col gap-1 w-2/12 px-2">
                    <label for="year-level" class="text-neutral-700 font-bold">Year Level</label>
                    <select name="year-level" id="year-level" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="<?= $studentProfile->year_level ?>">
                        <?php foreach (["1st", "2nd", "3rd", "4th"] as $yl): ?>
                            <option value="<?= $yl ?>" <?= $yl == $studentProfile->year_level ? "selected" : "" ?>><?= $yl ?></option>
                        <?php endforeach ?>
                    </select>
                    <span id="year-level-err" class="text-red-600"></span>
                </div>
            </div>
            <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Department</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->department ?></div>
            </div>
            <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Program</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->program ?></div>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200 my-4"></div>
        <div class="flex justify-end items-center">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded nextBtn disabled:bg-gray-500">Next</button>
        </div>
    </div>
    <div class="step hidden">
        <div class="flex flex-wrap">
            <div class="w-max mb-4 p-4 rounded-md bg-primary/10 text-primary">Upload the required documents below. Only JPEG, PNG, or PDF files are allowed, with a maximum size of 5 MB each.</div>
        </div>
        <div class="h-[1px] w-full bg-gray-200 mb-4"></div>
        <?php foreach (explode('|', $scholarshipDetail->requirements) as $key => $req): ?>
            <div class="mb-5 px-2 flex flex-col gap-1">
                <label for="<?= strtolower(str_replace(' ', '-', $req)) ?>" class="text-neutral-700 font-bold"><?= $req ?></label>
                <input class="requirement-field border px-2 py-1 min-h-[38px] h-max rounded-md focus-visible:ring-4 w-full" type="file" id="<?= strtolower(str_replace(' ', '-', $req)) ?>" name="requirements[]" accept=".jpeg,.png,.pdf">
                <span id="requirement-err-<?= $key ?>" class="text-red-600"></span>
                <div id="<?= strtolower(str_replace(' ', '-', $req)) ?>-preview" class="h-[300px] w-full border hidden overflow-auto relative p-4"></div>
            </div>
        <?php endforeach ?>
        <div class="h-[1px] w-full bg-gray-200 mb-4"></div>
        <div class="flex justify-between">
            <button type="button" class="bg-gray-300 px-4 py-2 rounded prevBtn">Back</button>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded nextBtn disabled:bg-gray-500">Next</button>
        </div>
    </div>
    <div class="step hidden">
        <div class="flex flex-wrap">
            <div class="w-max mb-4 p-4 rounded-md bg-primary/10 text-primary">Almost done! Please review your details, then click Submit to finish your application.</div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>
        <h3 class="text-xl text-neutral-600 my-4">Personal Information</h3>
        <div class="flex flex-wrap -mx-2 space-y-6 mb-4">
            <div class="mb-2 w-full px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">ID Number</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full max-w-48 rounded py-1 px-2 flex items-center"><?= $studentProfile->id_number ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">First Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->first_name ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Middle Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->middle_name ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Last Name</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->last_name ?></div>
            </div>
            <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Suffix</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->suffix ?></div>
            </div>
            <div class="mb-2 w-32 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Sex</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->sex ?></div>
            </div>
            <div class="mb-2 w-64 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Birthdate</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= date('F j, Y', strtotime($studentProfile->birthdate)) ?></div>
            </div>
            <div class="mb-2 w-32 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Age</label>
                <?php
                $today = new DateTime();
                $dob = new DateTime($studentProfile->birthdate);

                $age = $today->diff($dob)->y;
                ?>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $age ?></div>
            </div>
            <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Contact Number</label>
                <div data-parent="contact-number" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->contact_number ?></div>
            </div>
            <div class="mb-2 w-1/5 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Civil Status</label>
                <div data-parent="marital-status" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->civil_status ?></div>
            </div>
            <div class="mb-2 w-64 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Religion</label>
                <div data-parent="religion" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->religion ?></div>
            </div>
            <div class="mb-2 w-32 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Sibling Order</label>
                <div data-parent="sibling-order" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->sibling_order ?></div>
            </div>
            <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Indigenous Affiliation</label>
                <div data-parent="indigenous-affiliation" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->indigenous_affiliation ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Monthly Income of Parents</label>
                <div data-parent="monthly-income-of-parents" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->parents_monthly_income ?></div>
            </div>
            <div class="mb-2 w-1/4 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Citizenship</label>
                <div data-parent="citizenship" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->citizenship ?></div>
            </div>
            <div class="mb-2 w-full px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Address</label>
                <div data-parent="address" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->address ?></div>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>
        <h3 class="text-xl text-neutral-600 my-4">Academic Information</h3>
        <div class="flex flex-wrap -mx-2 space-y-4 mb-4">
            <div class="w-full">
                <div class="mb-2 w-2/12 px-2 flex flex-col gap-1">
                    <label class="text-neutral-700 font-bold">Year Level</label>
                    <div data-parent="year-level" class="bg-gray-200 min-h-[38px] h-max w-full max-w-48 rounded py-1 px-2 flex items-center"><?= $studentProfile->year_level ?></div>
                </div>
            </div>
            <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Department</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->department ?></div>
            </div>
            <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
                <label class="text-neutral-700 font-bold">Program</label>
                <div class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"><?= $studentProfile->program ?></div>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>
        <h3 class="text-xl text-neutral-600 my-4">Uploaded Requirements</h3>
        <div class="flex flex-wrap -mx-2 space-y-4 mb-4">
            <?php foreach (explode('|', $scholarshipDetail->requirements) as $key => $req): ?>
                <div class="mb-5 px-2 flex flex-col gap-1 w-full">
                    <label class="text-neutral-700 font-bold"><?= $req ?></label>
                    <div data-parent="requirement-parent-<?= $key ?>" class="bg-gray-200 min-h-[38px] h-max w-full rounded py-1 px-2 flex items-center"></div>
                </div>
            <?php endforeach ?>
        </div>
        <div class="flex justify-between">
            <input type="hidden" name="isRenewal" value="<?= isset($_GET['renew']) && $_GET['renew'] == 1 ? 1 : 0 ?>">
            <?php if ((isset($_GET['renew']) && $_GET['renew'] == 0) || !isset($_GET['renew'])) {
                unset($_SESSION['renewal_application_id']);
            } ?>
            <input type="hidden" name="newRenewalId" value="<?= $_SESSION['renewal_application_id'] ?? '' ?>">
            <button type="button" class="bg-gray-300 px-4 py-2 rounded prevBtn">Back</button>
            <button id="final-apply-button" type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Submit</button>
        </div>
    </div>
</form>