<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        toggleEmergencyFields();
        togglePermanentSolution();

        $('#change_type').on('change', function() {
            toggleEmergencyFields();
        });

        $('#emergency_change_type').on('change', function() {
            togglePermanentSolution();
        });

        function toggleEmergencyFields() {
            const type = $('#change_type').val();

            if (type === 'Emergency') {
                $('#div_implemented_date, #div_approved_by, #div_isRCA, #div_emergency_change_type').show();

                $('#implemented_date').attr('required', true);
                $('#approved_by').attr('required', true);
                $('#isRCA').attr('required', true);
                $('#emergency_change_type').attr('required', true);

                togglePermanentSolution(); // Also check for permanent_solution
            } else {
                $('#div_implemented_date, #div_approved_by, #div_isRCA, #div_emergency_change_type, #div_permanent_solution').hide();

                $('#implemented_date').removeAttr('required');
                $('#approved_by').removeAttr('required');
                $('#isRCA').removeAttr('required');
                $('#emergency_change_type').removeAttr('required');
                $('#permanent_solution').removeAttr('required');
            }
        }

        function togglePermanentSolution() {
            const emergencyType = $('#emergency_change_type').val();
            if ($('#change_type').val() === 'Emergency' && emergencyType === 'Temporary') {
                $('#div_permanent_solution').show();
                $('#permanent_solution').attr('required', true);
            } else {
                $('#div_permanent_solution').hide();
                $('#permanent_solution').removeAttr('required');
            }
        }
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
            const form = $('#ChangeRequestForm')[0]; // Get the form element
            if (!form.checkValidity()) {
                // If the form is invalid, trigger the browser's validation UI
                form.reportValidity();
                return;
            }

            // If the form is valid, proceed with SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Finalized for the approver, not editable and visible to all users.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, finalize it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    buttonpressed = 'Baseline';
                    $('#ChangeRequestForm').submit();
                }
            });
        });
        $("#ChangeRequestForm").submit(function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });

    });
    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/process-management/cm/change-request/?year=' + year
    });

    $(function() {
        var year = <?php echo $year ?? '' ?>;
        let dtOverrideGlobals = {
            processing: true,
            serverSide: true,
            "scrollX": true,
            "dom": 'lrtip',
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: {
                url: "{{ url('/user/process-management/cm/change-request') }}",
                type: "GET",
                data: function(d) {
                    d.year = year; // Ensure the correct year is sent
                }
            },
            "columnDefs": [{
                "className": "dt-center",
                "targets": "_all"
            }],
            columns: [
                // {
                //     data: 'DT_RowIndex',
                //     name: 'DT_RowIndex',
                //     orderable: false,
                //     searchable: false
                // },
                {
                    data: 'change_request_ID',
                    name: 'change_request_ID'
                },
                {
                    data: 'change_title',
                    name: 'change_title'
                },
                {
                    data: 'current_status',
                    name: 'current_status'
                },
                {
                    data: 'change_requester_user',
                    name: 'change_requester_user'
                },
                {
                    data: 'date',
                    name: 'date',
                    render: function(data, type, row) {
                        if (!data) return '';
                        let date = new Date(data);
                        let day = ('0' + date.getDate()).slice(-2);
                        let month = ('0' + (date.getMonth() + 1)).slice(-2);
                        let year = date.getFullYear();
                        return `${day}-${month}-${year}`; // e.g., 28-04-2025
                    }
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ],
            autoWidth: false,
            orderCellsTop: true,
        };
        let table = $('#Datatable').DataTable(dtOverrideGlobals);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const prioritySelect = document.getElementById('priority');

        // Function to update background color
        function updatePriorityColor() {
            const selectedOption = prioritySelect.options[prioritySelect.selectedIndex];
            if (selectedOption.value) {
                prioritySelect.style.backgroundColor = selectedOption.getAttribute('data-color');
                prioritySelect.style.color = '#ffffff'; // White text for better contrast
            } else {
                prioritySelect.style.backgroundColor = '';
                prioritySelect.style.color = '';
            }
        }

        // Initial update (for pre-selected values)
        updatePriorityColor();

        // Update on change
        prioritySelect.addEventListener('change', updatePriorityColor);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const changeTypeSelect = document.getElementById('change_type');

        function updateChangeTypeColor() {
            const selectedOption = changeTypeSelect.options[changeTypeSelect.selectedIndex];
            if (selectedOption.value) {
                changeTypeSelect.style.backgroundColor = selectedOption.getAttribute('data-color');
                changeTypeSelect.style.color = '#ffffff'; // White text for better contrast
            } else {
                changeTypeSelect.style.backgroundColor = '';
                changeTypeSelect.style.color = '';
            }
        }

        // Initial update
        updateChangeTypeColor();

        // Update on change
        changeTypeSelect.addEventListener('change', updateChangeTypeColor);
    });
</script>