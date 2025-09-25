<?php
$activeTab = $_GET['tab'] ?? 'tab1';
?>

<div class="-z-50 mx-auto pt-5">
    <div class="px-6 pb-16 mx-auto max-w-7xl" style="min-height: calc(100vh - 435px);">
        <div class="mb-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between relative">
                <aside class="sticky top-24">
                    <?php if (isset($_GET['renew']) && $_GET['renew'] == 1): ?>
                        <div class="inline-block mb-2 rounded-full bg-yellow-500/20 text-yellow-800 px-3 py-1 text-sm font-medium">Renewing Application for</div>
                    <?php else: ?>
                        <p class="text-sm text-muted-foreground sm:text-base">Applying for</p>
                    <?php endif; ?>
                    <h1 class="mb-2 text-2xl font-bold sm:text-3xl"><?= $scholarshipDetail->name ?></h1>
                    <button class="underline mt-2">View scholarship details</button>
                </aside>
            </div>
        </div>
        <div class="max-w-7xl mx-auto bg-white rounded shadow mb-8 overflow-hidden">
            <div class="flex p-12 pb-4 justify-center items-center">
                <div class="step-pill duration-300 rounded-full font-bold h-[35px] px-4 bg-blue-600 text-white flex items-center justify-center">Profile</div>
                <div class="step-line duration-300 h-[6px] w-1/4 border-b-4 -mt-1 border-neutral-600 border-dotted after:block after:w-0 after:h-[6px] after:bg-blue-400"></div>
                <div class="step-pill duration-300 rounded-full font-bold h-[35px] px-4 bg-transparent border border-neutral-600 text-neutral-600 flex items-center justify-center">Upload</div>
                <div class="step-line duration-300 h-[6px] w-1/4 border-b-4 -mt-1 border-neutral-600 border-dotted after:block after:w-0 after:h-[6px] after:bg-blue-400"></div>
                <div class="step-pill duration-300 rounded-full font-bold h-[35px] px-4 bg-transparent border border-neutral-600 text-neutral-600 flex items-center justify-center">Submit</div>
            </div>
            <div class="p-8 pt-4">
                <?php
                partials("pages/scholarships/components/apply-form", [
                    "scholarshipDetail" => $scholarshipDetail,
                    "studentProfile" => $studentProfile,
                    "civilStatuses" => $civilStatuses,
                    "religions" => $religions,
                    "indigenousAffilations" => $indigenousAffilations,
                    "parentMonthlyIncomes" => $parentMonthlyIncomes,
                    "siblingOrders" => $siblingOrders
                ]);
                ?>
            </div>
        </div>
        <?php
        partials("pages/home/components/footer");
        ?>
    </div>
    <div class="fixed inset-0 -z-10 overflow-hidden bg-gradient-to-b from-gray-50/50 to-white">
        <div class="hidden sm:block">
            <div class="absolute -left-[15%] top-[5%] h-[25rem] w-[25rem] rounded-full bg-primary/10 blur-3xl sm:h-[30rem] sm:w-[30rem] md:h-[35rem] md:w-[35rem] lg:h-[40rem] lg:w-[40rem]"></div>
            <div class="absolute -right-[15%] top-[22%] h-[25rem] w-[25rem] rounded-full bg-primary/10 blur-3xl sm:h-[30rem] sm:w-[30rem] md:h-[35rem] md:w-[35rem] lg:h-[40rem] lg:w-[40rem]"></div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/20 to-white/60"></div>
    </div>