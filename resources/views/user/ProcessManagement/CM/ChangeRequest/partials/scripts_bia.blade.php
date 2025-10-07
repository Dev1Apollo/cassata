<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // $(document).ready(function() {
    //     toggleEmergencyFields();
    //     togglePermanentSolution();

    //     $('#change_type').on('change', function() {
    //         toggleEmergencyFields();
    //     });

    //     $('#emergency_change_type').on('change', function() {
    //         togglePermanentSolution();
    //     });

    //     function toggleEmergencyFields() {
    //         const type = $('#change_type').val();

    //         if (type === 'Emergency') {
    //             $('#div_implemented_date, #div_approved_by, #div_isRCA, #div_emergency_change_type').show();

    //             $('#implemented_date').attr('required', true);
    //             $('#approved_by').attr('required', true);
    //             $('#isRCA').attr('required', true);
    //             $('#emergency_change_type').attr('required', true);

    //             togglePermanentSolution(); // Also check for permanent_solution
    //         } else {
    //             $('#div_implemented_date, #div_approved_by, #div_isRCA, #div_emergency_change_type, #div_permanent_solution').hide();

    //             $('#implemented_date').removeAttr('required');
    //             $('#approved_by').removeAttr('required');
    //             $('#isRCA').removeAttr('required');
    //             $('#emergency_change_type').removeAttr('required');
    //             $('#permanent_solution').removeAttr('required');
    //         }
    //     }

    //     function togglePermanentSolution() {
    //         const emergencyType = $('#emergency_change_type').val();
    //         if ($('#change_type').val() === 'Emergency' && emergencyType === 'Temporary') {
    //             $('#div_permanent_solution').show();
    //             $('#permanent_solution').attr('required', true);
    //         } else {
    //             $('#div_permanent_solution').hide();
    //             $('#permanent_solution').removeAttr('required');
    //         }
    //     }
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
            const form = $('#ChangeRequestBIAForm')[0]; // Get the form element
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
                    $('#ChangeRequestBIAForm').submit();
                }
            });
        });
        $("#ChangeRequestBIAForm").submit(function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });

    });
    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/process-management/cm/change-request/BIA/{{ $id  }}/?year=' + year
    });

    $(function() {
        var year = <?php echo $year ?? '' ?>;
        var strUrl = '/user/process-management/cm/change-request/BIA/' + <?= $id ?>;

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
                    data: 'change_bia_id',
                    name: 'change_bia_id'
                },
                {
                    data: 'department',
                    name: 'department'
                },
                {
                    data: 'risk_total',
                    name: 'risk_total'
                },
                {
                    data: 'risk_level',
                    name: 'risk_level',
                    render: function(data, type, row) {
                        // Determine color based on risk level
                        var color = '#000000'; // default black
                        var bgColor = '#FFFFFF'; // default white

                        if (data === 'HIGH') {
                            bgColor = '#FF0000'; // red
                            color = '#FFFFFF'; // white text
                        } else if (data === 'MEDIUM') {
                            bgColor = '#FFC000'; // orange
                            color = '#FFFFFF'; // black text
                        } else if (data === 'LOW') {
                            bgColor = '#008000'; // green
                            color = '#FFFFFF'; // white text
                        }

                        return '<span style="font-weight:bold; color:' + color + '; background-color:' + bgColor +
                            '; padding:4px 8px; border-radius:4px;font-size: 10px !important;">' + data + '</span>';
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
        // Function to generate the next reference ID
        function getNextReferenceId() {
            let lastInput = $('#ObservationTable .reference-input').last();
            let lastId = lastInput.val();

            if (!lastId) {
                console.error('No initial Reference ID found.');
                return null;
            }

            let parts = lastId.split('_');
            let num = parseInt(parts[4], 10);
            let newNum = (num + 1).toString().padStart(4, '0');
            return `${parts[0]}_${parts[1]}_${parts[2]}_${parts[3]}_${newNum}`;
        }

        $('#addNewAuditControl').on('click', function() {
            let newId = getNextReferenceId();
            if (!newId) return;

            // Create new form HTML
            let newForm = `
        <div class="observation-form">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 10%;">ID</th>
                        <th style="width: 20%;">Department</th>
                        <th>Impact Criteria</th>
                        <th>Risk Level</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="observation-row">
                        <td>
                            <span class="reference-text">${newId}</span>
                            <input type="hidden" name="change_bia_id[]" class="form-control reference-input" value="${newId}">
                        </td>
                        <td>
                            <select name="department[]" class="form-select" required>
                                <option value="">Department</option>
                                @foreach($otherDepartments as $department)
                                <option value="{{$department['id']}}">{{$department['name']}}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <table style="width: 100%;">
                                <tr>
                                    <td>
                                        <div class="row g-3">
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Health & Safety') }}</div>
                                                <select name="health_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Financial') }}</div>
                                                <select name="financial_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Regulatory') }}</div>
                                                <select name="regulatory_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="row g-3 mt-1">
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Environmental') }}</div>
                                                <select name="environmental_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Operational') }}</div>
                                                <select name="operational_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md">
                                                <div class="form-label required">{{ __('Reputational') }}</div>
                                                <select name="reputational_risk_level[]" class="form-select risk-level" required>
                                                    <option value="">Risk Level</option>
                                                    @foreach(ratingsMaster('impact_rating') as $rating)
                                                    <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}">{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <div class="row g-3 mt-1">
                <div class="col-md-3">
                    <div class="form-label required">{{ __('Stakeholder(s)') }}</div>
                    <select class="form-select select2" required name="stakeholders_to_be_notified[]" multiple="">
                        @foreach($users as $user)
                        <option value="{{$user['id']}}" @if(!empty($notified_stakeholders) && in_array($user['id'],$notified_stakeholders)) selected @endif>{{$user['name']}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-label required">{{ __('Mitigation Strategy') }}</div>
                    <textarea name="mitigation_plan" class="form-control" placeholder="Enter Mitigation Strategy"></textarea>
                </div>
                <div class="col-md-3">
                    <div class="form-label required">{{ __('Comments') }}</div>
                    <textarea name="comments" class="form-control" placeholder="Enter Comments"></textarea>
                </div>
                <div class="col-md-3">
                    <div class="form-label required">{{ __('Status') }}</div>
                    <select name="current_status" class="form-select" required>
                        <option value="">{{ __('Select Status') }}</option>
                        <option value="Approve">{{ __('Approve') }}</option>
                        <option value="Reject">{{ __('Reject') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="form-label required">{{ __('Compliance') }}</div>
                    <label class="form-check form-switch form-switch-lg">
                        <input name="compliance" class="form-check-input" type="checkbox">
                        <span class="form-check-label form-check-label-on">{{ __('On') }}</span>
                        <span class="form-check-label form-check-label-off">{{ __('Off') }}</span>
                    </label>
                </div>
                <div class="col-md-3 text-center remove-btn-cell">
                    <button type="button" class="btn btn-danger btn-sm remove-observation">Remove</button>
                </div>
            </div>
            <hr />
        </div>`;

            // Append the new form
            $('#ObservationTable').append(newForm);

            // Initialize select2 for the new dropdown
            $('#ObservationTable').find('.select2').last().select2();
        });

        // Remove observation form
        $('#ObservationTable').on('click', '.remove-observation', function() {
            $(this).closest('.observation-form').remove();
        });
    });
</script>
<script>
    function calculateRiskLevel(row, triggeredByChange = false) {
        let totalScore = 0;
        let riskLevels = row.find('select.risk-level');
        let hasSelection = false;

        riskLevels.each(function() {
            let val = parseInt($(this).val());
            if (!isNaN(val)) {
                totalScore += val;
                hasSelection = true;
            }
        });

        let riskText = '';
        let riskColor = '';

        if (totalScore >= 22) {
            riskText = 'HIGH';
            riskColor = '#FF0000'; // Red
        } else if (totalScore >= 15) {
            riskText = 'MEDIUM';
            riskColor = '#FFC000'; // Orange
        } else if (totalScore > 0) {
            riskText = 'LOW';
            riskColor = '#008000'; // Green
        }

        const riskCell = row.find('td').eq(5); // Risk Level is in the 4th column (index 3)

        if (hasSelection) {
            riskCell.html(`<span style="font-weight:bold; color:#fff;font-size: 10px; background-color:${riskColor}; padding:4px 8px; border-radius:4px;">${riskText}</span>`);
        } else {
            riskCell.html(`<span style="color:black; font-size: 10px;">-</span>`);
        }
    }

    // Initialize risk level calculations on page load
    $(document).ready(function() {
        $('.observation-row').each(function() {
            calculateRiskLevel($(this));
        });
    });

    // Update risk level when any risk level selection changes
    $(document).on('change', '.risk-level', function() {
        calculateRiskLevel($(this).closest('.observation-row'), true);
    });

    $(document).ready(function() {
        function applySelectColor(selectElement) {
            const selectedOption = $(selectElement).find('option:selected');
            const bgColor = selectedOption.data('color') || '#fff';
            $(selectElement).css({
                'background-color': bgColor,
                'color': '#000' // Optional: adjust for readability
            });
        }

        // Apply color on page load for pre-selected options
        $('.risk-level').each(function() {
            applySelectColor(this);
        });

        // Update color on change
        $(document).on('change', '.risk-level', function() {
            applySelectColor(this);
        });
    });

    // function calculateRiskLevel(row, triggeredByChange = false) {
    //     let totalScore = 0;
    //     let riskLevels = row.find('select.risk-level');

    //     riskLevels.each(function() {
    //         let val = parseInt($(this).val());
    //         if (!isNaN(val)) {
    //             totalScore += val;
    //         }
    //     });

    //     let riskText = '';
    //     let riskColor = '';

    //     if (totalScore >= 22) {
    //         riskText = 'HIGH';
    //         riskColor = '#FF0000'; // Red
    //     } else if (totalScore >= 15) {
    //         riskText = 'MEDIUM';
    //         riskColor = '#FFC000'; // Orange
    //     } else if (totalScore > 0) {
    //         riskText = 'LOW';
    //         riskColor = '#008000'; // Green
    //     }

    //     const riskCell = row.find('td').eq(7);

    //     // Update only if triggered by change and score > 0
    //     if (triggeredByChange && totalScore > 0) {
    //         riskCell.html(`<span style="font-weight:bold; color:#fff;font-size: 10px; background-color:${riskColor}; padding:4px 8px; border-radius:4px;">${riskText}</span>`);
    //     } else {
    //         // Initialize with blank or black text
    //         riskCell.html(`<span style="color:black; font-size: 10px;">-</span>`);
    //     }
    // }

    // $('.risk-level').on('change', function() {
    //     let form = $(this).closest('.observation-form');
    //     let total = 0;
    //     let count = 0;

    //     form.find('.risk-level').each(function() {
    //         let val = parseInt($(this).val());
    //         if (!isNaN(val)) {
    //             total += val;
    //             count++;
    //         }
    //     });

    //     let avg = count > 0 ? (total / count).toFixed(2) : 0;
    //     form.find('.calculated-risk').text(avg); // show somewhere
    // });


    // $(document).ready(function() {
    //     // Existing add/remove logic...

    //     // Recalculate risk when any dropdown changes
    //     $('#ObservationTable').on('change', 'select', function() {
    //         let row = $(this).closest('tr');
    //         calculateRiskLevel(row, true); // only color when changed
    //     });

    //     // Initialize risk level for the first row
    //     //calculateRiskLevel($('#ObservationTable .observation-row'));
    // });
</script>