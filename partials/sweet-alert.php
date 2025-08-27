<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: '<?= $alertIcon ?>',
            title: '<?= $alertTitle ?>',
            text: '<?= $alertText ?>',
            timer: 3000,
            showConfirmButton: <?= isset($showConfirmButton) ? $showConfirmButton : "false" ?>
        });
    })
</script>