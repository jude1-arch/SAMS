<footer class="footer py-4 text-white" style="background-color:brown;">
    <style>
        /* Logo size */
        .footer .logo-img {
            max-height: 50px;
            /* Mobile default */
            width: auto;
        }

        @media (min-width: 768px) {
            .footer .logo-img {
                max-height: 80px;
                /* Desktop */
            }
        }

        /* Align columns at the top in desktop */
        @media (min-width: 768px) {
            .footer .top-section {
                align-items: flex-start !important;
            }
        }
    </style>
    <div class="container">
        <div class="row top-section align-items-center mb-4 text-center text-md-start">
            <div class="col-lg-8 col-md-7 col-12 d-flex flex-column flex-md-row align-items-center align-items-md-start mb-3 mb-md-0">
                <!-- Logo -->
                <img src="assets/image/logo.png" alt="CSU Logo" class="logo-img me-md-3 mb-3 mb-md-0">
                <!-- Title and Subtitle -->
                <div>
                    <h1 class="mb-0">Cagayan State University</h1>
                    <h4 class="opacity-50 mb-0">Scholarship Management System</h4>
                </div>
            </div>
            <div class=" col-md-4 col-12 mb-3 mb-md-0">
                <p>Cagayan State University - Andrews Campus</p>
                <p>Caritan Sur, Tuguegarao City, Cagayan 3500</p>
                <p>Contact Us: 0912-234 5678</p>
                <p>Email: csu.andrews.scholarships@gmail.com</p>
            </div>
        </div>


        <hr>

        <div class="row p-3">
            <div class="col-12 d-flex justify-content-end text-end">
                <div>
                    <p class="lead fs-5 text-center">Follow us:</p>
                    <div class="text-center">
                        <img class="me-3" src="assets/image/facebook.png" alt="Facebook" style="width: 30px;">
                        <img class="me-3" src="assets/image/instagram.png" alt="Instagram" style="width: 30px;">
                        <img class="me-3" src="assets/image/twitter.png" alt="Twitter" style="width: 30px;">
                    </div>
                </div>
            </div>
        </div>


        <hr>

        <div class="row text-center">
            <div class="col-12">
                <p>&copy; <?= date("Y") ?> CSU - Andrews. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script>
    const baseUrl = "<?= BASE_URL ?>"
</script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    window.addEventListener('DOMContentLoaded', event => {
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
                document.body.classList.toggle('sb-sidenav-toggled');
            }
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sb-sidenav-toggled');
                localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
            });
        }

    });
</script>
<script>
    const apiErrorHandler = (err) => {
        let indexOfInputToFocus = -1
        const {
            error
        } = err
        if (err.code === 422) {
            const {
                field_errors
            } = err;
            Swal.fire({
                icon: "error",
                text: error,
                allowOutsideClick: false,
                topLayer: true,
                allowEscapeKey: false,
                showConfirmButton: true,
            }).then(({
                isConfirmed
            }) => {
                if (isConfirmed) {
                    const arr = Object.entries(field_errors);
                    arr.forEach((e, idx) => {
                        const errElement = document.getElementById(e[0]);
                        const parent = errElement.closest("div");
                        errElement.innerText = e[1];
                        if (e[1] !== null) {
                            const input = parent
                                .querySelector("input") ?? parent
                                .querySelector("select") ?? parent
                                .querySelector("textarea") ?? parent
                                .querySelector("div > input")
                            input.classList.add("border", "border-danger")
                            if (indexOfInputToFocus === -1) {
                                indexOfInputToFocus = idx
                                input.focus();
                            }
                        }
                    });
                }
            });
        } else if (err.code === 500 || err.code == 409) {
            Swal.fire({
                icon: "error",
                text: error,
                allowOutsideClick: false,
                topLayer: true,
                allowEscapeKey: false,
                showConfirmButton: true,
            })
        }
    }
    let errDisplays = document.querySelectorAll("small[id*='-err']")
    const removeErrBorder = (input, element) => {
        input.classList.remove("border", "border-danger");
        element.textContent = ""
    }
    const resetErrDisplayOnSubmit = () => {
        errDisplays = document.querySelectorAll("small[id*='-err']")
        errDisplays.forEach(element => {
            const parent = element.closest("div");
            const input = parent
                .querySelector("input") ?? parent
                .querySelector("select") ?? parent
                .querySelector("textarea") ?? parent
                .querySelector("div > input")
            input.addEventListener("input", e => {
                removeErrBorder(input, element)
            })
            input.addEventListener("change", e => {
                removeErrBorder(input, element)
            })
            removeErrBorder(input, element)
        })
    }
    resetErrDisplayOnSubmit()
</script>