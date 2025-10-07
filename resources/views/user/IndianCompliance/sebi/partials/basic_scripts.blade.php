<script>
    function validateDateRange() {
        const fromInput = document.querySelector('input[name="reporting_from"]');
        const toInput = document.querySelector('input[name="reporting_to"]');
        const errorElement = document.getElementById('dateError');

        // Reset error message
        errorElement.style.display = 'none';

        // Only validate if both dates are selected
        if (fromInput.value && toInput.value) {
            const fromDate = new Date(fromInput.value);
            const toDate = new Date(toInput.value);

            // Calculate difference in milliseconds
            const diffInMs = toDate - fromDate;
            const diffInDays = diffInMs / (1000 * 60 * 60 * 24);

            if (diffInDays < 0) {
                errorElement.textContent = 'End date cannot be before start date.';
                errorElement.style.display = 'block';
                toInput.value = '';
                return false;
            }

            const diffInYears = diffInDays / 365;
            if (diffInYears > 1) {
                errorElement.textContent = 'The date range cannot exceed 1 year.';
                errorElement.style.display = 'block';
                toInput.value = '';
                return false;
            }
        }
        return true;
    }

    // Enhanced form submission handler
    $(function() {
        var buttonpressed;

        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });

        $('#baselineButton').click(function(e) {
            e.preventDefault();

            // First validate dates
            if (!validateDateRange()) {
                return;
            }

            // Then check form validity
            const form = $('#SebiBasicForm')[0];
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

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
                    $('#SebiBasicForm').submit();
                }
            });
        });

        // Form submission with date validation
        $('#SebiBasicForm').submit(function(e) {
            e.preventDefault();

            // Validate dates first
            if (!validateDateRange()) {
                return;
            }

            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.basic_store') }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
</script>