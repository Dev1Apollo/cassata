<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    var year = <?php echo $year ?? '' ?>;
    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/risk/tprm/vendor/list/?year=' + year
    });
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });

        // Handle "Baseline" button click with SweetAlert confirmation
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#VendorQuestionnaireForm')[0]; // Get the form element
            if (!form.checkValidity()) {
                // If the form is invalid, trigger the browser's validation UI
                form.reportValidity();
                return;
            }

            // If the form is valid, proceed with SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Finalized for the year, not editable to all users.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, finalize it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    buttonpressed = 'Baseline';
                    $('#VendorQuestionnaireForm').submit();
                }
            });
        });

        $("#VendorQuestionnaireForm").submit(function(e) {
            // const remarks = document.querySelector('textarea[name="remarks"]').value.trim();
            // if (remarks.length < 30) {
            //     e.preventDefault();
            //     alert('Remarks must be at least 30 characters long.');
            // }
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
</script>