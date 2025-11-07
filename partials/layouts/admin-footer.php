<script src="<?= BASE_URL ?>/assets/vendor/chartjs/chart.umd.js" type="module"></script>
<script src="<?= BASE_URL ?>/assets/vendor/gridjs/gridjs.umd.js" type="module"></script>
<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>

<script src="<?= BASE_URL ?>/assets/vendor/datatables/datatables.min.js"></script>
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
    integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const baseUrl = "<?= BASE_URL ?>"
</script>
<script type="module">
    import {
        resetErrDisplay
    } from "<?= BASE_URL ?>/assets/js/utils/form.js"
    resetErrDisplay()
    const sidebarState = localStorage.getItem("sidebarState");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("mainContent");
    const mainFooter = document.getElementById("mainFooter");
    const toggleSidevbar = (state) => {
        if (state === "collapsed") {
            sidebar.style.left = "-250px";
            mainContent.style.left = "0";
            mainContent.style.maxWidth = "100%";
            mainFooter.style.left = "0";
            mainFooter.style.maxWidth = "100%";
        } else {
            sidebar.style.left = "0";
            mainContent.style.left = "250px";
            mainContent.style.maxWidth = "calc(100% - 250px)";
            mainFooter.style.left = "250px";
            mainFooter.style.maxWidth = "calc(100% - 250px)";
        }
    }
    if (sidebarState) {
        toggleSidevbar(sidebarState);
    }
    sidebarToggle.addEventListener("click", () => {
        const currentState = localStorage.getItem("sidebarState");
        if (currentState === "collapsed") {
            localStorage.setItem("sidebarState", "expanded");
            toggleSidevbar("expanded");
        } else {
            localStorage.setItem("sidebarState", "collapsed");
            toggleSidevbar("collapsed");
        }
    });

    const dropdownButton = document.getElementById("userMenuButton");
    const dropdownMenu = document.getElementById("userDropdown");

    function closeMenu() {
        dropdownMenu.classList.add("hidden");
        dropdownButton.setAttribute("aria-expanded", "false");
    }

    dropdownButton.addEventListener("click", (e) => {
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

    const notifBtn = document.getElementById("notifBtn");
    const notifDropdown = document.getElementById("notifDropdown");

    notifBtn.addEventListener("click", () => {
        notifDropdown.classList.toggle("hidden");
    });
    document.addEventListener("click", (e) => {
        if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
            const within = e.target.closest("#notifBtn");
            if (!within) notifDropdown.classList.add("hidden");
        }
    });

    const notifBell = document.getElementById("notifBell")
    const shakeBell = () => {
        notifBell.classList.add("bell-shake");
        setTimeout(() => notifBell.classList.remove("bell-shake"), 600);
    }
    if (parseInt(notifBell.dataset.count) > 0) {
        setInterval(shakeBell, 2000)
    }

    const tabButtons = document.querySelectorAll(".tab-btn");
    tabButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const targetTab = button.getAttribute("data-target");
            const allTabs = document.querySelectorAll(".tab-content");
            tabButtons.forEach((btn) => {
                btn.dataset.state = "inactive";
            });
            button.dataset.state = "active";
            allTabs.forEach((tab) => {
                tab.classList.add("hidden");
                document.getElementById(targetTab).classList.remove("shown-tw-tab");
            });
            document.getElementById(targetTab).classList.remove("hidden");
            button.dispatchEvent(new Event("shown-tw-tab"));
        });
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
<?php if (session('user') && getCurrentPath($_SERVER) !== '/admin/dashboard'): ?>
    <script type="module">
        import {
            clearForm
        } from '<?= BASE_URL ?>/assets/js/utils/form.js'
        window.openDrawer = function(drawerId, title) {
            document.querySelector(`#${drawerId}Title`).innerText = title;
            document.querySelector(`#${drawerId}Overlay`).classList.remove('hidden');
            document.querySelector(`#${drawerId}Panel`).classList.remove('translate-x-full');
        }

        window.closeDrawer = function(drawerId) {
            document.querySelector(`#${drawerId}Overlay`).classList.add('hidden');
            document.querySelector(`#${drawerId}Panel`).classList.add('translate-x-full');
            clearForm(document.querySelector(`#${drawerId}Panel form`))
        }
        document.querySelectorAll('[id$="Overlay"]').forEach(el => {
            el.addEventListener('click', () => {
                closeDrawer(el.dataset.id)
            });
        })
    </script>
<?php endif ?>
<?php if (isset($js) && count($js) > 0):
    foreach ($js as $file): ?>
        <script src="<?= $file ?>" type="module"></script>
<?php endforeach;
endif; ?>
</body>

</html>