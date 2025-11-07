<?php
$futureDate = new DateTime($scholarshipDetail->deadline);
$today = new DateTime("today");

$interval = $today->diff($futureDate);
$isThreeDaysOrLessAway = $interval->days <= 3;
$isDeadline = $interval->invert;
$isDeadlineToday = $interval->days === 0;
$alertColor = "";
$message = "";
if ($isDeadline) {
    $alertColor = "bg-gray-200 text-gray-600";
    $message = "The application period for this scholarship has already ended, and it is now officially closed. We appreciate your interest and encourage you to watch out for upcoming opportunities.";
} else if ($isDeadlineToday) {
    $alertColor = "bg-primary/10 text-primary";
    $message = "Today is the last day to submit your application for this scholarship. If you have already prepared your requirements, please make sure to complete and submit them before the end of the day. Late submissions will no longer be accepted.";
} else if ($isThreeDaysOrLessAway) {
    $alertColor = "bg-amber-200 text-amber-900";
    $message = "There " . ($interval->days < 2 ? "is" : "are") . " only " . $interval->days . ($interval->days < 2 ? " day" : " days") . " remaining before the scholarship application deadline. If you already have your requirements on hand, we encourage you to submit your application as soon as possible to avoid last-minute issues.";
}
?>
<div class="-z-50 mx-auto">
    <div class="mx-auto" style="min-height: calc(100vh - 435px);">
        <div class="hero-section relative h-80 sm:h-72 md:h-80 bg-gradient-radiant">
            <img src="<?= BASE_URL . $scholarshipDetail->display_image_path ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/jpg-csu-andrews-infront-campus.jpg';" class="absolute w-full h-full object-cover object-center opacity-50 <?= $isDeadline ? "grayscale" : "" ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/jpg-csu-andrews-infront-campus.jpg'">
            <?php if (!$isDeadline): ?>
                <div class="relative container mx-auto px-4 h-full flex items-end pb-6 sm:pb-8 max-w-7xl">
                    <div class="ml-auto hidden sm:block sm:pb-2">
                        <a href="<?= BASE_URL ?>/scholarships/<?= $scholarshipDetail->id ?>/apply" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-white hover:bg-red-700 shadow-sm active:scale-[0.98] hover:shadow-md h-11 rounded-md px-8 w-full sm:w-auto">
                            Apply Now
                        </a>
                    </div>
                </div>
            <?php endif ?>
        </div>
        <div class="container mx-auto px-4 py-8 sm:py-12 max-w-7xl">
            <?php if (!$isDeadline): ?>
                <div class="flex flex-wrap">
                    <div class="w-max mb-4 p-4 rounded-md <?= $alertColor ?>"><?= $message ?></div>
                </div>
            <?php endif ?>
            <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="lg:col-span-2 space-y-6 sm:space-y-8 <?= $isDeadline ? "grayscale" : "" ?>">
                    <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                        <div class="flex flex-col space-y-1.5 p-6">
                            <div class="flex items-start justify-between relative">
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-3">
                                        <div class="font-semibold tracking-tight text-2xl max-w-[620px]"><?= $scholarshipDetail->name . ' ' . $scholarshipDetail->name ?></div>
                                    </div>
                                    <div class="text-sm text-green-600 flex gap-2 items-center">
                                        <i class="fi fi-rr-calendar-clock pt-1.5 text-base"></i>
                                        <span class="text-right block">
                                            <?php if (!$isDeadline): ?>
                                                Accepting applications until <?= date('F j, Y', strtotime($scholarshipDetail->deadline)) ?>
                                            <?php else: ?>
                                                No longer accepting applications
                                            <?php endif ?>
                                        </span>
                                    </div>
                                    <div class="text-xs text-neutral-500 flex gap-2 items-center">
                                        <span class="text-right block"><?= $scholarshipDetail->ay ?></span>
                                    </div>
                                </div>
                                <div class="absolute right-0 inline-flex items-center rounded-full border px-2.5 py-0.5 text-base font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent shadow-md <?= $scholarshipDetail->type === 'Academic' ? 'bg-secondary hover:bg-secondary/80' : 'bg-sky-400 hover:bg-sky-200' ?>">
                                    <?= $scholarshipDetail->type ?>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 space-y-4">
                            <div class="text-sm text-left text-neutral-500"><?= $scholarshipDetail->description ?></div>
                            <div class="<?= $isDeadline ? "opacity-40" : "" ?>">
                                <h3 class="font-semibold mb-2">Details</h3>
                                <div class="prose prose-sm max-w-none dark:prose-invert text-muted-foreground prose-headings:text-foreground prose-p:text-muted-foreground prose-strong:text-foreground prose-em:text-foreground prose-blockquote:text-muted-foreground prose-ol:text-muted-foreground prose-ul:text-muted-foreground prose-a:text-primary hover:prose-a:text-primary/80 prose-li:text-muted-foreground prose-code:text-muted-foreground prose-pre:bg-muted/50 prose-pre:text-muted-foreground text-sm">
                                    <p class="text-wrap text-justify"><?= $scholarshipDetail->details ?></p>
                                </div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-loan text-primary/50 text-lg"></i>
                                        <span class="font-medium">Amount</span>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        <span class="text-lg font-semibold">&#8369;<?= number_format(floatval($scholarshipDetail->amount)) ?></span>
                                    </p>
                                </div>
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-government-flag text-primary/50 text-lg"></i>
                                        <span class="font-medium">Offer Type</span>
                                    </div>
                                    <?php
                                    $offerType = "Government Based";
                                    if ($scholarshipDetail->offer_type === 'Private') {
                                        $offerType = "Private Based";
                                    }
                                    ?>
                                    <p class="capitalize text-sm"><?= $offerType ?></p>
                                </div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-1">
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-memo-circle-check text-primary/50 text-lg"></i>
                                        <span class="font-medium">Requirements</span>
                                    </div>
                                    <ul class="list-none pl-6 space-y-1">
                                        <?php foreach (explode("|", $scholarshipDetail->requirements) as $req): ?>
                                            <li class="text-sm flex items-center gap-3"><i class="fi fi-rr-progress-complete pt-1 text-green-600"></i> <?= $req ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="rounded-lg bg-muted/50 p-4">
                                <p class="text-sm text-muted-foreground mb-2">Sponsored By</p>
                                <div class="flex items-center gap-3">
                                    <div>
                                        <p class="font-medium"><?= $scholarshipDetail->sponsor ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t relative">
                                <?php if (!$isDeadline): ?>
                                    <a href="<?= BASE_URL ?>/scholarships/<?= $scholarshipDetail->id ?>/apply" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-white hover:bg-red-700 shadow-sm active:scale-[0.98] hover:shadow-md h-11 rounded-md px-8 w-full">
                                        Apply Now
                                    </a>
                                <?php else: ?>
                                    <div class="max-w-7xl mx-auto mb-4 p-4 rounded-md <?= $alertColor ?>">
                                        <?= $message ?>
                                    </div>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
                <aside>
                    <div class="sticky top-24 space-y-4 sm:space-y-6 order-first lg:order-last">
                        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                            <div class="p-6 pt-6">
                                <h3 class="font-semibold mb-2">Quick Actions</h3>
                                <div class="space-y-3">
                                    <a href="<?= BASE_URL ?>/scholarships" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary hover:bg-primary/90 shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full text-white">
                                        <i class="fi fi-rr-rocket-lunch pt-1 text-sm"></i>
                                        Explore Scholarships
                                    </a>
                                    <a href="<?= BASE_URL ?>/my-applications" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white hover:bg-primary/90 border shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full hover:text-white">
                                        <i class="fi fi-rr-task-checklist pt-1 text-sm"></i>
                                        My Applications
                                    </a>
                                    <a href="<?= BASE_URL ?>/my-profile" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white hover:bg-primary/90 border shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full hover:text-white">
                                        <i class="fi fi-rr-user pt-1 text-sm"></i>
                                        My Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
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