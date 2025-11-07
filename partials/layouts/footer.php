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
        if (dropdownMenu) {
            if (!dropdownMenu.classList.contains("hidden")) {
                const within = e.target.closest("#userMenu");
                if (!within) closeMenu();
            }
        }
    });

    document.addEventListener("keydown", (e) => {
        if (dropdownMenu) {
            if (e.key === "Escape") closeMenu();
        }
    });

    const notifBtn = document.getElementById("notifBtn");
    const notifDropdown = document.getElementById("notifDropdown");

    notifBtn?.addEventListener("click", () => {
        notifDropdown?.classList.toggle("hidden");
    });
    document.addEventListener("click", (e) => {
        if (!notifBtn?.contains(e.target) && !notifDropdown?.contains(e.target)) {
            const within = e.target.closest("#notifBtn");
            if (!within) notifDropdown?.classList.add("hidden");
        }
    });

    const notifBell = document.getElementById("notifBell")
    const shakeBell = () => {
        notifBell?.classList.add("bell-shake");
        setTimeout(() => notifBell?.classList.remove("bell-shake"), 600);
    }
    if (parseInt(notifBell?.dataset.count) > 0) {
        setInterval(shakeBell, 2000)
    }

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