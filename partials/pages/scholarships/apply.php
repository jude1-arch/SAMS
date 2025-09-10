<?php
$activeTab = $_GET['tab'] ?? 'tab1';
?>

<div class="-z-50 mx-auto pt-5">
    <div class="px-6 pb-16 mx-auto max-w-7xl" style="min-height: calc(100vh - 435px);">
        <div class="mb-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between relative">
                <aside class="sticky top-24">
                    <p class="text-sm text-muted-foreground sm:text-base">Applying for</p>
                    <h1 class="mb-2 text-2xl font-bold sm:text-3xl"><?= $scholarshipDetail->name ?></h1>
                    <button class="underline mt-2">View scholarship details</button>
                </aside>
            </div>
        </div>
        <div class="max-w-7xl mx-auto bg-white rounded shadow mb-8 p-8">
            <div class="flex mb-6">
                <div class="flex-1">
                    <h2 class="text-xl font-semibold mb-2 step-bar-title text-neutral-600">Profile</h2>
                    <div class="flex-1 h-2 mx-1 rounded bg-primary/10 step-bar"></div>
                </div>
                <div class="flex-1">
                    <h2 class="text-xl font-semibold mb-2 step-bar-title text-neutral-600">Upload Requirements</h2>
                    <div class="flex-1 h-2 mx-1 rounded bg-primary/10 step-bar"></div>
                </div>
                <div class="flex-1">
                    <h2 class="text-xl font-semibold mb-2 step-bar-title text-neutral-600">Final Review & Submit</h2>
                </div>
            </div>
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