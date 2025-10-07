<script>
    $(function() {
        var year = <?php echo $year ?? date('Y'); ?>;
        
        // Initialize DataTable
        let dtOverrideGlobals = {
            processing: true,
            serverSide: true,
            scrollX: true,
            dom: 'lrtip',
            ajax: {
                url: "{{ url('/user/process-management/cm') }}",
                type: "GET",
                data: function(d) {
                    d.year = year;
                }
            },
            columns: [
                // {
                //     data: 'id',
                //     name: 'id'
                // },
                {
                    data: 'change_request_ID',
                    name: 'change_request_ID'
                },
                {
                    data: 'change_requester_user',
                    name: 'change_requester_user'
                },
                {
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'change_title',
                    name: 'change_title'
                },
                {
                    data: 'description',
                    name: 'description'
                },
                {
                    data: 'change_category',
                    name: 'change_category'
                },
                {
                    data: 'change_type',
                    name: 'change_type'
                },
                {
                    data: 'priority',
                    name: 'priority'
                },
                {
                    data: 'planned_date_time',
                    name: 'planned_date_time'
                },
                {
                    data: 'implemented_date',
                    name: 'implemented_date'
                },
                {
                    data: 'change_implementer',
                    name: 'change_implementer'
                },                
                {
                    data: 'test_cases_status',
                    name: 'test_cases_status',
                    render: function (data, type, row) {
                        let options = ['All Passed','Partially Passed','Not Tested'];
                        let html = '<select class="form-select form-select-sm test-status" data-id="'+row.id+'">';
                        html += `<option value="">Please Select</option>`;
                        options.forEach(function(opt){
                            html += `<option value="${opt}" ${data === opt ? 'selected' : ''}>${opt}</option>`;
                        });
                        html += '</select>';
                        return html;
                    }
                },

                // Change Status Dropdown
                {
                    data: 'change_status',
                    name: 'change_status',
                    render: function (data, type, row) {
                        let options = ['All Planning','Implementing','Confirming','Completed','Cancelled'];
                        let html = '<select class="form-select form-select-sm change-status" data-id="'+row.id+'">';
                        html += `<option value="">Please Select</option>`;
                        options.forEach(function(opt){
                            html += `<option value="${opt}" ${data === opt ? 'selected' : ''}>${opt}</option>`;
                        });
                        html += '</select>';
                        return html;
                    }
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [[0, 'desc']],
            autoWidth: false,
            pageLength: 10,
            language: {
                search: "",
                searchPlaceholder: "Search changes...",
                lengthMenu: "_MENU_"
            }
        };
        
        let table = $('#Datatable').DataTable(dtOverrideGlobals);
        
        // Year filter change
        $('#yearFilter').change(function() {
            year = $(this).val();
            table.ajax.reload();
        });
        
        // Form validation for standard change
        $('#standardChangeForm').on('submit', function(e) {
            let isValid = true;
            $(this).find('input[required], select[required], textarea[required]').each(function() {
                if (!$(this).val()) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
        
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    });

    const updateStatusRoute = "{{ route('user.process_management.cm.changeRequestUpdateStatus', ':id') }}";
    $(document).on('click', '.update-status', function (e) {
        e.preventDefault();

        let id = $(this).data('id');
        let test_cases_status = $('.test-status[data-id="' + id + '"]').val();
        let change_status = $('.change-status[data-id="' + id + '"]').val();

        let url = updateStatusRoute.replace(':id', id);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                test_cases_status: test_cases_status,
                change_status: change_status
            },
            success: function (response) {
                if (response.success) {
                    alert(response.message || "Status updated successfully!");
                    $('#yourDataTableId').DataTable().ajax.reload(null, false); // reload without page refresh
                } else {
                    alert("Something went wrong.");
                }
            },
            error: function (xhr) {
                let errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : "Update failed.";
                alert(errorMsg);
            }
        });
    });

    $(document).on('click', '.show-rfc-details', function (e) {
        e.preventDefault();
        let id = $(this).data('id');

        let url = "{{ route('user.process_management.cm.changeTrackerShow', ':id') }}";
        url = url.replace(':id', id);

        $('#rfcDetailsContent').html("Loading...");

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                if (response.success) {
                    let data = response.data;
                    let html = `
                        <p><strong>Change Request ID:</strong> ${data.change_request_ID}</p>
                        <p><strong>Title:</strong> ${data.change_title}</p>
                        <p><strong>Description:</strong> ${data.description}</p>
                        <p><strong>Requester:</strong> ${data.requester}</p>
                        <p><strong>Approver:</strong> ${data.approver}</p>
                        <p><strong>Request Date:</strong> ${data.date}</p>
                        <p><strong>Planned Date:</strong> ${data.planned_date_time}</p>
                        <p><strong>Implementation Date:</strong> ${data.implemented_date}</p>
                        <p><strong>Category:</strong> ${data.category}</p>
                        <p><strong>Type:</strong> ${data.type}</p>
                        <p><strong>Priority:</strong> ${data.priority}</p>
                        <p><strong>Status:</strong> ${data.status}</p>
                        <p><strong>Test Cases Status:</strong> ${data.test_cases_status}</p>
                    `;
                    $('#rfcDetailsContent').html(html);
                } else {
                    $('#rfcDetailsContent').html('<p class="text-danger">Could not load details.</p>');
                }
            },
            error: function () {
                $('#rfcDetailsContent').html('<p class="text-danger">Error fetching details.</p>');
            }
        });

        $('#rfcDetailsModal').modal('show');
    });
</script>

<style>
    .bg-purple {
        background-color: #854771 !important;
        color: white;
    }
    .status-badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .status-approved {
        background-color: #d4edda;
        color: #155724;
    }
    .status-assessment {
        background-color: #fff3cd;
        color: #856404;
    }
    .status-closed {
        background-color: #d1ecf1;
        color: #0c5460;
    }
    .status-default {
        background-color: #e2e3e5;
        color: #383d41;
    }
    .action-buttons .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>