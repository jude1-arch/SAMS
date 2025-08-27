<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const baseUrl = "<?= BASE_URL ?>"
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
            removeErrBorder(input, element)
        })
    }
    resetErrDisplayOnSubmit()
</script>