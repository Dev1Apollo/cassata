<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#vaptForm')[0]; // Get the form element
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
                    $('#vaptForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#vaptForm').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.technical.biaStore')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
    $(document).on('click', '#addNewAuditControl', function() {
        var clone = $('#ObservationTable .observation-row:last').clone();
        clone.find('input').val(''); // Clear inputs
        clone.find('.select2').select2();
        clone.find('select').val('').trigger('change'); // Clear selects (if you are using Select2)
        $('#ObservationTable').append(clone);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('.ratingColorSelect');

        selects.forEach(select => {
            const applyColor = () => {
                const selectedOption = select.options[select.selectedIndex];
                const color = selectedOption.getAttribute('data-color') || '#ffffff';
                select.style.backgroundColor = color;

                // Optional: Adjust text color for better contrast
                const hexToLuminance = hex => {
                    const c = color.replace('#', '');
                    const r = parseInt(c.substring(0, 2), 16) / 255;
                    const g = parseInt(c.substring(2, 4), 16) / 255;
                    const b = parseInt(c.substring(4, 6), 16) / 255;
                    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
                };

                const luminance = hexToLuminance(color);
                select.style.color = luminance < 0.5 ? '#ffffff' : '#000000';
            };

            applyColor(); // On page load
            select.addEventListener('change', applyColor); // On user selection
        });
    });
</script>