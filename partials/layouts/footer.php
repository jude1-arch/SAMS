<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const baseUrl = "<?= BASE_URL ?>"
</script>
<script type="module">
    import {
        resetErrDisplay
    } from "<?= BASE_URL ?>/assets/js/utils/form.js"
    resetErrDisplay()
    const dropdownButton = document.getElementById("userMenuButton");
    const dropdownMenu = document.getElementById("userDropdown");

    function closeMenu() {
        dropdownMenu.classList.add("hidden");
        dropdownButton.setAttribute("aria-expanded", "false");
    }

    dropdownButton?.addEventListener("click", (e) => {
        e.stopPropagation();
        const isOpen = dropdownButton.getAttribute("aria-expanded") === "true";
        dropdownButton.setAttribute("aria-expanded", String(!isOpen));
        dropdownMenu.classList.toggle("hidden");
    });

    document.addEventListener("click", (e) => {
        if (!dropdownMenu.classList.contains("hidden")) {
            const within = e.target.closest("#userMenu");
            if (!within) closeMenu();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMenu();
    });

    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#A52A2A',
                    secondary: '#FFD700',
                }
            }
        }
    }
</script>
<?php if (isset($js) && count($js) > 0):
    foreach ($js as $file): ?>
        <script src="<?= $file ?>" type="module"></script>
<?php endforeach;
endif; ?>
<?php if (session('auth-logged-out')): ?>
    <script type="module">
        import {
            showAlert
        } from "<?= BASE_URL ?>/assets/js/utils/alert.js"
        showAlert({
            text: "<?= session('auth-logged-out') ?>"
        })
    </script>
<?php
    unset($_SESSION['auth-logged-out']);
endif ?>
</body>

</html>