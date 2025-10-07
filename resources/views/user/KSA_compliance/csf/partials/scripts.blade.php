<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    // $("#DmfForm").submit(function(e) {
    //     let ajaxUrl = "{{ route('user.ksa_compliance.store')  }}";
    //     e.preventDefault();
    //     var formdata = new FormData(this);
    //     ajaxFormRequest(ajaxUrl, 'POST', formdata);
    // });
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#DmfForm')[0]; // Get the form element
            if (!form.checkValidity()) {
                // If the form is invalid, trigger the browser's validation UI
                form.reportValidity();
                return;
            }

            // If the form is valid, proceed with SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Finalized for the year, not editable and visible to all users.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, finalize it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    buttonpressed = 'Baseline';
                    $('#DmfForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#DmfForm').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.ksa_compliance.csf.store')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });


    $(document).on('click', '.ownerNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });
    $(document).on('click', '.SpecificationNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('click', '.noteInfo', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/ksa-compliance/csf/?year=' + year
    })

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