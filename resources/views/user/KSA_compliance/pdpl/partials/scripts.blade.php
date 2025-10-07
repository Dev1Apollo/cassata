<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmExit(event) {
        event.preventDefault(); // Prevent default link behavior

        Swal.fire({
            title: "Are you sure?",
            text: "You are moving out of Cassata!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed",
            cancelButtonText: "No, stay here"
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(event.target.href, "_blank"); // Open link in new tab
            }
        });

        return false; // Prevent default action
    }
</script>