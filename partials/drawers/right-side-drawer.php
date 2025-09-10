<?php $width = $width ?? "w-96" ?>
<div id="<?= $drawerId ?? "drawer" ?>Overlay"
    class="fixed inset-0 bg-black bg-opacity-20 backdrop-blur-[5px] hidden z-[10000px]" data-id="<?= $drawerId ?? "drawer" ?>"></div>
<div id="<?= $drawerId ?? "drawer" ?>Panel"
    class="fixed top-0 right-0 h-full bg-white shadow-xl transform translate-x-full transition-transform duration-300 z-[100000px] <?= $width ?>">
    <div class="flex justify-between items-center border-b p-4">
        <h2 id="<?= $drawerId ?? "drawer" ?>Title" class="text-lg font-semibold">Details</h2>
    </div>
    <div class="p-4 overflow-y-auto" style="max-height: calc(100vh - 130px);">