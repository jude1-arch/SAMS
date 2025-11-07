<?php
$scholarshipsCount = count($scholarships);
$campus = session('user,campus');
if ($scholarshipsCount === 0) {
    $label = "Currently, there are no scholarships available under your campus. Stay tuned for updates!";
} else {
    $label = "Good news! " . $scholarshipsCount . ($scholarshipsCount > 1 ? " scholarships" : " scholarships") . ' available for ' . $campus . ' campus';
}

?>
<div class="-z-50 mx-auto pt-5">
    <div class="px-6 pb-16 mx-auto max-w-7xl" style="min-height: calc(100vh - 435px);">
        <div class="mb-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="mb-2 text-2xl font-bold sm:text-3xl">Explore Scholarships</h1>
                    <p class="text-sm text-muted-foreground sm:text-base">Discover and apply for scholarships that matches your eligibility</p>
                </div>
            </div>
        </div>
        <?php if ($scholarshipsCount > 0): ?>
            <div class="mb-6 space-y-4">
                <div class="items-center justify-center gap-6 flex flex-wrap">
                    <div class="flex items-center gap-2 flex-wrap"><span class="text-sm font-medium text-muted-foreground">Funding:</span>
                        <div class="flex gap-1 flex-wrap" id="filter-funding">
                            <button data-val="all" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-white hover:bg-primary/90 shadow-sm active:scale-[0.98] hover:shadow-md rounded-md h-8 px-3 pointer-events-none hover:text-white">
                                All</button>
                            <button data-val="inhouse" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                Inhouse</button>
                            <button data-val="local-government" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                Local-Government</button>
                            <button data-val="local-private" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                Local-Private</button>
                            <button data-val="international" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                International</button>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap"><span class="text-sm font-medium text-muted-foreground">Category:</span>
                        <div class="flex gap-1 flex-wrap" id="filter-category">
                            <button data-val="all" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-white hover:bg-primary/90 shadow-sm active:scale-[0.98] hover:shadow-md rounded-md h-8 px-3 pointer-events-none hover:text-white">
                                All</button>
                            <button data-val="academic" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                Academic</button>
                            <button data-val="non-academic" class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-white text-foreground hover:bg-primary hover:text-white hover:border-primary focus:bg-primary focus:text-white focus:border-primary active:bg-primary active:text-white active:border-primary shadow-sm border border-gray-200 rounded-md h-8 px-3">
                                Non-Academic</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>
        <div class="flex flex-col gap-2 mb-2 <?= ($scholarshipsCount > 0) ? "items-start" : "items-center" ?> justify-center">
            <?php if ($scholarshipsCount > 0): ?>
                <p class="text-sm text-primary"><?= $label ?></p>
            <?php else: ?>
                <img src="<?= BASE_URL ?>/assets/images/gif-no-data.gif" class="mt-16" alt="No data" width="100">
                <p class="text-sm text-primary"><?= $label ?></p>
            <?php endif ?>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <?php foreach ($scholarships as $key => $scholar): ?>
                <?php
                $futureDate = new DateTime($scholar->deadline);
                $today = new DateTime("today");

                $interval = $today->diff($futureDate);
                $isThreeDaysOrLessAway = $interval->days <= 3;
                $isDeadline = $interval->invert;
                $isDeadlineToday = $interval->days === 0;
                $badgeColor = "bg-green-600 hover:bg-green-200 text-white";
                $message = "Open";
                if ($isDeadline) {
                    $badgeColor = "bg-gray-400 hover:bg-gray-200";
                    $message = "Closed";
                } else if ($isDeadlineToday) {
                    $badgeColor = "bg-primary hover:bg-primary/50 text-white";
                    $message = "Deadline today";
                } else if ($isThreeDaysOrLessAway) {
                    $badgeColor = "bg-amber-500 hover:bg-amber/80 text-neutral-800";
                    $message = $interval->days . ($interval->days < 2 ? " day" : " days") . " before the deadline";
                }
                ?>
                <a data-funding="<?= str_replace(' ', '-', strtolower($scholar->offer_type)) ?>" data-category="<?= str_replace(' ', '-', strtolower($scholar->type)) ?>" href="<?= BASE_URL ?>/scholarships/<?= $scholar->id ?>" class="block h-full <?= $isDeadline ? "grayscale" : "" ?>">
                    <div class="rounded-lg border text-card-foreground shadow-sm group relative flex h-full flex-col overflow-hidden border-border/50 bg-card transition-all duration-300 cursor-pointer hover:scale-[1.02] hover:border-primary/30 hover:shadow-lg">
                        <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-muted to-muted/50">
                            <img src="<?= BASE_URL . $scholar->display_image_path ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/jpg-csu-andrews-infront-campus.jpg';" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105 <?= $isDeadline ? "opacity-50" : "" ?>">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                            <div class="absolute left-2 top-2">
                                <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent shadow-md <?= $badgeColor ?>">
                                    <?= $message ?>
                                </div>
                            </div>
                            <div class="absolute right-2 top-2">
                                <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent shadow-md <?= $scholar->type == 'Academic' ? "bg-pink-500 text-white" : "bg-sky-500 text-white" ?>">
                                    <?= $scholar->type ?>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col space-y-3 p-4 <?= $isDeadline ? "opacity-40" : "" ?>">
                            <div class="flex items-start gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start gap-1.5">
                                        <h3 class="line-clamp-1 flex-1 text-base font-semibold leading-tight transition-colors group-hover:text-primary"><?= $scholar->name ?></h3>
                                    </div>
                                    <p class="mt-0.5 text-xs text-muted-foreground">by <?= $scholar->sponsor ?></p>
                                </div>
                            </div>
                            <p class="line-clamp-2 min-h-[2.5rem] text-sm leading-relaxed text-muted-foreground">
                                <?= $scholar->description ?>
                            </p>
                            <div class="mt-auto flex items-center justify-between border-t border-border/50 pt-2">
                                <span class="text-xs text-muted-foreground transition-colors group-hover:text-primary">
                                    View details
                                </span>
                                <div class="flex items-center gap-1 text-xs text-muted-foreground">
                                    <span><?= $scholar->offer_type ?></span>
                                    <i class="fi fi-rr-government-flag pt-1 text-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach ?>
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