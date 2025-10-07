<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            ajax: "{{ url('user/indian-compliance/technical/vapt/bia/list',1) }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'vulnerability_name',
                    name: 'vulnerability_name'
                },
                {
                    data: 'asset_affected',
                    name: 'asset_affected'
                },
                {
                    data: 'business_function_impacted',
                    name: 'business_function_impacted'
                },
                {
                    data: 'operational_impact',
                    name: 'operational_impact',
                },

                {
                    data: 'financial_impact',
                    name: 'financial_impact',
                },
                {
                    data: 'reputational_impact',
                    name: 'reputational_impact',
                },
                {
                    data: 'regulatory_compliance_impact',
                    name: 'regulatory_compliance_impact',
                },
                {
                    data: 'recovery_time_objective',
                    name: 'recovery_time_objective',
                },
                {
                    data: 'recovery_point_objective',
                    name: 'recovery_point_objective',
                },

                {
                    data: 'risk_level',
                    name: 'risk_level',
                },
                {
                    data: 'mitigation_priority',
                    name: 'mitigation_priority',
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
</script>