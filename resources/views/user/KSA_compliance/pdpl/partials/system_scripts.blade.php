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
            const form = $('#SystemEvaluationForm')[0]; // Get the form element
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
                    $('#SystemEvaluationForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#SystemEvaluationForm').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.ksa_compliance.pdpl.system_evaluation_store')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
</script>