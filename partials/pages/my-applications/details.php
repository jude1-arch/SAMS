<?php
$status = $applicationDetail->status;
$alertColor = "";
$message = "";
$shortMessage = "";
$appliedOn = "Applied on " . date('F j, Y \a\t h:i A', strtotime($applicationDetail->created_at));
if ($status === "Pending") {
    $alertColor = "bg-secondary/10 text-neutral-800";
    $message = "Your scholarship application is currently <b>under review</b>. The campus admin is carefully evaluating your submitted requirements. Please check back regularly for updates, and make sure your contact details are up to date.";
} else if ($status === "Approved") {
    $alertColor = "bg-green-200 text-green-800";
    $message = "Congratulations! Your scholarship application has been approved. You may now proceed with the next steps and look forward to receiving further instructions from your campus administrator.";
    if ($applicationDetail->due_for_renewal === 1) {
        $alertColor = "bg-yellow-500/50 text-neutral-800";
        $message = "Your scholarship has reached its renewal period. To ensure that you can continue receiving the benefits and support provided by this scholarship, please complete and submit your renewal application at the soonest possible time. This will help us verify your eligibility and avoid any interruption in your scholarship coverage.";
    }
} else {
    $alertColor = "bg-primary/10 text-primary";
    $message = "We regret to inform you that your scholarship application has been declined. While this opportunity may not be available, we encourage you to explore other scholarships that may suit your qualifications and goals.";
}
$previousAyIndicator = $applicationDetail->is_past_ay == 1 && $applicationDetail->due_for_renewal == 0 ? 'opacity-50 sepia' : '';
?>
<div class="-z-50 mx-auto">
    <div class="mx-auto" style="min-height: calc(100vh - 435px);">
        <div class="hero-section relative h-80 sm:h-72 md:h-80 bg-gradient-radiant <?= $previousAyIndicator ?>">
            <img src="<?= BASE_URL . $applicationDetail->display_image_path ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/jpg-csu-andrews-infront-campus.jpg';" class="absolute w-full h-full object-cover object-center opacity-50" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/jpg-csu-andrews-infront-campus.jpg'">
        </div>
        <div class="container mx-auto px-4 py-8 sm:py-12 max-w-7xl">
            <div class="flex flex-wrap">
                <div class="w-max mb-4 p-4 rounded-md <?= $alertColor ?>"><?= $message ?></div>
            </div>
            <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">
                <aside class="space-y-6">
                    <aside>
                        <div class="sticky top-24 space-y-4 sm:space-y-6 order-first lg:order-last">
                            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                                <div class="p-6 pt-6">
                                    <h3 class="font-semibold mb-2">Quick Actions</h3>
                                    <div class="space-y-3">
                                        <a href="<?= BASE_URL ?>/my-applications" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary hover:bg-primary/90 border shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full text-white">
                                            <i class="fi fi-rr-task-checklist pt-1 text-sm"></i>
                                            My Applications
                                        </a>
                                        <a href="<?= BASE_URL ?>/scholarships" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white hover:bg-primary/90 border shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full hover:text-white">
                                            <i class="fi fi-rr-rocket-lunch pt-1 text-sm"></i>
                                            Explore Scholarships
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
                    <?php if (!empty($previousApplications)) : ?>
                        <aside>
                            <div class="sticky top-24 space-y-4 sm:space-y-6 order-first lg:order-last">
                                <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                                    <div class="p-6 pt-6">
                                        <h3 class="font-semibold mb-2">Previous Applications of this Scholarship</h3>
                                        <div class="space-y-3">
                                            <?php foreach ($previousApplications as $prevApp) : ?>
                                                <div class="p-3 border rounded-md">
                                                    <div class="flex items-start justify-between">
                                                        <div class="flex flex-col">
                                                            <div class="font-medium"><?= date('F j, Y', strtotime($prevApp->created_at)) ?></div>
                                                            <div class="text-sm text-muted-foreground"><?= $prevApp->ay ?></div>
                                                        </div>
                                                        <div class="text-sm font-semibold px-3 py-1 rounded-full <?= $prevApp->status === 'Approved' ? 'bg-green-100 text-green-800' : ($prevApp->status === 'Pending' ? 'bg-secondary/10 text-neutral-800' : 'bg-primary/10 text-primary') ?>">
                                                            <?= $prevApp->status ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    <?php endif ?>
                </aside>
                <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                    <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                        <div class="flex flex-col space-y-1.5 p-6 <?= $previousAyIndicator ?>">
                            <div class="flex items-start justify-between relative">
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-3">
                                        <div class="font-semibold tracking-tight text-2xl max-w-[620px]"><?= $applicationDetail->name . ' ' . $applicationDetail->name ?></div>
                                    </div>
                                    <div class="text-sm text-green-600 flex gap-2 items-center">
                                        <i class="fi fi-rr-calendar-clock pt-1.5 text-base"></i>
                                        <span class="text-right block"><?= $appliedOn ?></span>
                                    </div>
                                    <div class="text-xs text-neutral-500 flex gap-2 items-center">
                                        <span class="text-right block"><?= $applicationDetail->ay ?></span>
                                    </div>
                                </div>
                                <div class="text-white absolute right-0 inline-flex items-center rounded-full border px-2.5 py-0.5 text-base font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent shadow-md <?= $applicationDetail->is_renewal === 1 ? 'bg-blue-600' : 'bg-green-600' ?>">
                                    <?= $applicationDetail->is_renewal ? 'Renewal' : 'New Application' ?>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0 space-y-4">
                            <div class="text-sm text-left text-neutral-500 <?= $previousAyIndicator ?>"><?= $applicationDetail->description ?></div>
                            <div class="<?= $previousAyIndicator ?>">
                                <h3 class="font-semibold mb-2">Details</h3>
                                <div class="prose prose-sm max-w-none dark:prose-invert text-muted-foreground prose-headings:text-foreground prose-p:text-muted-foreground prose-strong:text-foreground prose-em:text-foreground prose-blockquote:text-muted-foreground prose-ol:text-muted-foreground prose-ul:text-muted-foreground prose-a:text-primary hover:prose-a:text-primary/80 prose-li:text-muted-foreground prose-code:text-muted-foreground prose-pre:bg-muted/50 prose-pre:text-muted-foreground text-sm">
                                    <p class="text-wrap text-justify"><?= $applicationDetail->details ?></p>
                                </div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2 <?= $previousAyIndicator ?>">
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-loan text-primary/50 text-lg"></i>
                                        <span class="font-medium">Amount</span>
                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        <span class="text-lg font-semibold">&#8369;<?= number_format(floatval($applicationDetail->amount)) ?></span>
                                    </p>
                                </div>
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-government-flag text-primary/50 text-lg"></i>
                                        <span class="font-medium">Offer Type</span>
                                    </div>
                                    <?php
                                    $offerType = "Government Based";
                                    if ($applicationDetail->offer_type === 'Private') {
                                        $offerType = "Private Based";
                                    }
                                    ?>
                                    <p class="capitalize text-sm"><?= $offerType ?></p>
                                </div>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-1 <?= $previousAyIndicator ?>">
                                <div class="rounded-lg border p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <i class="fi fi-rr-memo-circle-check text-primary/50 text-lg"></i>
                                        <span class="font-medium">Requirements</span>
                                    </div>
                                    <ul class="list-none pl-6 space-y-1">
                                        <?php foreach (explode("|", $applicationDetail->requirements) as $req): ?>
                                            <li class="text-sm flex items-center gap-3"><i class="fi fi-rr-progress-complete pt-1 text-green-600"></i> <?= $req ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="rounded-lg bg-muted/50 p-4 <?= $previousAyIndicator ?>">
                                <p class="text-sm text-muted-foreground mb-2">Sponsored By</p>
                                <div class="flex items-center gap-3">
                                    <div>
                                        <p class="font-medium"><?= $applicationDetail->sponsor ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-4 border-t">
                                <?php if ($applicationDetail->status === 'Approved' && $applicationDetail->due_for_renewal === 1): ?>
                                    <?php $_SESSION['renewal_application_id'] = $applicationDetail->application_id; ?>
                                    <a href="<?= BASE_URL ?>/scholarships/<?= $applicationDetail->id ?>/apply?renew=1" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-yellow-500 hover:bg-yellow-600 border shadow-sm active:scale-[0.98] hover:shadow-mdh-10 px-4 py-2 w-full text-white">
                                        <i class="fi fi-rr-refresh pt-1 text-sm"></i>
                                        Renew Application
                                    </a>
                                <?php else: ?>
                                    <?php unset($_SESSION['renewal_application_id']); ?>
                                    <div class="max-w-7xl mx-auto mb-4 p-4 rounded-md <?= $alertColor ?>">
                                        <?= ($status === 'Rejected' ? (!empty($applicationDetail->rejection_remarks) ? "Reason: {$applicationDetail->rejection_remarks}" : "Reason: None given") : $status) ?>
                                    </div>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </div>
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