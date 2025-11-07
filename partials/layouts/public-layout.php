<?php
partials("layouts/head", ['title' => $title ?? null]);
?>
<main>
    <?php include $viewFile ?>
</main>

<?php
partials("layouts/footer", $jsFiles);
?>