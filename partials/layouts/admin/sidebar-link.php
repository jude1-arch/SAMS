<a
    class="ps-5 nav-link w-full<?= $currentPath === "$path" ? " $activeSidebarLinkClass" : "" ?>"
    href="<?= BASE_URL . $path ?>">
    <?= $icon ?? "" ?>
    <?= $label ?>
</a>