<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#ChangeRequestTaskForm')[0]; // Get the form element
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
                    $('#ChangeRequestTaskForm').submit();
                }
            });
        });
        $("#ChangeRequestTaskForm").submit(function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });

    });
    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/process-management/cm/change-request/Task/{{ $cr_id  }}/{{ $bia_id }}?year=' + year
    });

    $(function() {
        var year = <?php echo $year ?? '' ?>;
        var strUrl = '/user/process-management/cm/change-request/Task/' + <?= $cr_id ?> + "/" + <?= $bia_id ?>;

        let dtOverrideGlobals = {
            processing: true,
            serverSide: true,
            "scrollX": true,
            "dom": 'lrtip',
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: {
                url: strUrl,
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
                    data: 'task_id',
                    name: 'task_id'
                },
                {
                    data: 'description',
                    name: 'description'
                },
                // {
                //     data: 'impact_class',
                //     name: 'impact_class'
                // },
                {
                    data: 'owner',
                    name: 'owner'
                },
                {
                    data: 'due_date',
                    name: 'due_date',
                    render: function(data, type, row) {
                        if (!data) return '';
                        const date = new Date(data);
                        const day = String(date.getDate()).padStart(2, '0');
                        const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
                        const year = date.getFullYear();
                        return `${day}-${month}-${year}`;
                    }
                },
                {
                    data: 'status',
                    name: 'status'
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
</script>
<script>
    $(document).ready(function() {
        let dependenciesData = @json(collect($tasks ?? [])->pluck('task_id', 'id'));

        $(document).on("change", "select[name^='dependencies']", function() {
            handleVulnerabilitySelection(this, dependenciesData);
        });

        function handleVulnerabilitySelection(selectElement, dependenciesData) {
            let selectedValues = $(selectElement).val() || [];
            let taskBlock = $(selectElement).closest('.task-block');
            let taskIndex = taskBlock.data('task-index');
            let container = taskBlock.find('#dependency-container');

            // Remove deselected
            container.find(".vuln-row").each(function() {
                let vulnInput = $(this).find("input[name='Dependency[]']");
                let vulnName = vulnInput.val();
                let vulnID = Object.keys(dependenciesData).find(key => dependenciesData[key] === vulnName);

                if (vulnID && !selectedValues.includes(vulnID)) {
                    $(this).remove();
                }
            });

            // Add newly selected
            selectedValues.forEach(value => {
                let dependencyName = dependenciesData[value] || "";

                if (container.find(`input[value='${dependencyName}']`).length === 0) {
                    let newRow = `
                <div class="row g-3 mt-1 vuln-row">
                    <div class="col-md">
                        <div class="form-label required">Dependencies</div>
                        <input name="Dependency[]" value="${dependencyName}" readonly class="form-control" />
                    </div>
                    <div class="col-md">
                        <div class="form-label required">Type</div>
                        <select class="form-select" name="type[${taskIndex}][]" required>
                            <option value="">Select Type</option>
                            <option value="Finish-to-start">Finish-to-start</option>
                            <option value="Start-to-start">Start-to-start</option>
                            <option value="Finish-to-finish">Finish-to-finish</option>
                            <option value="Start-to-finish">Start-to-finish</option>
                        </select>
                    </div>
                </div>`;
                    container.append(newRow);
                }
            });
        }
    });

    $(document).ready(function() {
        let taskIndex = 1;
        let lastTaskId = "{{ $ReferenceId ?? 'EDGE_TASK_6_2025_0001' }}";

        function generateNextTaskId() {
            const parts = lastTaskId.split('_');
            let num = parseInt(parts[4], 10) + 1;
            parts[4] = num.toString().padStart(4, '0');
            lastTaskId = parts.join('_');
            return lastTaskId;
        }

        $('#add-task-block').on('click', function() {
            const taskId = generateNextTaskId();
            const users = @json($users);
            const tasks = @json($tasks);

            let ownerOptions = users.map(user => `<option value="${user.id}">${user.name}</option>`).join('');
            let depOptions = tasks.map(task => `<option value="${task.id}">${task.task_id ?? ""}</option>`).join('');
            // <button type="button" class="btn btn-danger btn-sm remove-task-block">Remove Task</button>
            let newBlock = `
                
                <div class="mt-4 p-3 task-block" data-task-index="${taskIndex}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="task-heading">Task ${taskIndex + 1}</h5>
                        
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="form-label">Task ID</div>
                            <input type="text" name="task_id[]" class="form-control" readonly value="${taskId}">
                        </div>
                        <div class="col-md-3">
                            <div class="form-label required">Description</div>
                            <textarea name="description[]" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-3">
                            <div class="form-label required">Owner</div>
                            <select name="owner[]" class="form-select" required>
                                <option value="">Select Owner</option>
                                ${ownerOptions}
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="form-label">Due Date</div>
                            <input type="date" name="due_date[]" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <div class="form-label">Dependencies</div>
                            <select class="form-select select2" name="dependencies[${taskIndex}][]" multiple>
                                ${depOptions}
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="form-label required">Status</div>
                            <select name="status[]" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="Open">Open</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>
                        @if(!empty($data['id']))
                        <div class="col-md-3">
                            <div class="form-label required">{{ __('Notes') }}</div>
                            <textarea name="notes[]" required @if(isset($data['is_final']) && $data['is_final']==1) readonly disabled @endif class="form-control" rows="3" placeholder="{{ __('Enter Notes') }}">{{(isset($data['notes'])) ? $data['notes'] : '' }}</textarea>
                        </div>
                        @endif
                    </div>
                    <div id="dependency-container">
                        
                    </div>
                </div>
            `;

            $('#dynamic-task-blocks').append(newBlock);
            taskIndex++;

            // Optional: Initialize Select2
            $('.select2').select2();
        });
    });
    // $(document).on('click', '.remove-task-block', function() {
    //     $(this).closest('.task-block').remove();
    //     reindexTaskBlocks();
    // });

    // function reindexTaskBlocks() {
    //     taskIndex = 0;
    //     let taskIdPrefix = "EDGE_TASK_6_2025_";

    //     $('#dynamic-task-blocks .task-block').each(function() {
    //         $(this).attr('data-task-index', taskIndex);

    //         // Update Task ID
    //         const newTaskId = taskIdPrefix + String(taskIndex + 1).padStart(4, '0');
    //         $(this).find("input[name='task_id[]']").val(newTaskId);

    //         // Update heading
    //         $(this).find(".task-heading").text(`Task ${taskIndex + 1}`);

    //         // Update dependencies select name
    //         $(this).find("select[name^='dependencies']").attr('name', `dependencies[${taskIndex}][]`);

    //         // Update type[] select names
    //         $(this).find("select[name^='type']").each(function() {
    //             $(this).attr('name', `type[${taskIndex}][]`);
    //         });

    //         taskIndex++;
    //     });

    //     // Set next Task ID prefix
    //     lastTaskId = taskIdPrefix + String(taskIndex).padStart(4, '0');
    // }
</script>
