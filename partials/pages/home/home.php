<div id="home-backdrop" class="home-hero-bg h-[384px]" style="background-image: url('<?= BASE_URL ?>/assets/images/jpg-hero-image.jpg');"></div>
<div class="-z-50 mx-auto">
    <div class="px-6 pb-16">
        <?php
        partials("pages/home/components/header");
        partials("pages/home/components/key-features");
        partials("pages/home/components/get-started");
        partials("pages/home/components/call-to-action");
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