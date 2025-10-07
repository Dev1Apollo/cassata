<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            ajax: "{{ url('user/indian-compliance/technical') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'Report_ID',
                    name: 'Report_ID'
                },
                {
                    data: 'Report_Title',
                    name: 'Report_Title'
                },
                {
                    data: 'Date',
                    name: 'Date'
                },
                {
                    data: 'type_of_report',
                    name: 'type_of_report',
                },
                {
                    data: 'Status',
                    name: 'Status',
                },
                {
                    data: 'actions',
                    name: 'actions',
                },
            ]
        });
    });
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
            let ajaxUrl = "{{ route('user.indian_compliance.technical.detailStore')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
    $("#addNewAuditControl").on("click", function() {
        alert("hi");
    });
    $(document).on('click', '#addNewAuditControl', function() {
        alert("Ji");
        var clone = $('#ObservationTable .observation-row:last').clone();
        clone.find('input').val(''); // Clear inputs
        clone.find('.select2').select2();
        clone.find('select').val('').trigger('change'); // Clear selects (if you are using Select2)
        $('#ObservationTable').append(clone);
    });
</script>