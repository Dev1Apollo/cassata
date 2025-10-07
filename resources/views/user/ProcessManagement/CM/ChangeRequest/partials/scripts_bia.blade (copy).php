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
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                // {
                //     data: 'change_bia_id',
                //     name: 'change_bia_id'
                // },
                {
                    data: 'department',
                    name: 'department'
                },
                // {
                //     data: 'impact_class',
                //     name: 'impact_class'
                // },
                {
                    data: 'risk_total',
                    name: 'risk_total'
                },
                {
                    data: 'risk_level',
                    name: 'risk_level'
                },
                // {
                //     data: 'compliance',
                //     name: 'compliance'
                // },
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
    // $(document).ready(function() {
    //     // Add new row
    //     $('#addNewAuditControl').on('click', function() {
    //         var $lastRow = $('#ObservationTable .observation-row:last');
    //         var $newRow = $lastRow.clone();

    //         // Reset input/select/checkbox/textarea values
    //         $newRow.find('select').val('');
    //         $newRow.find('textarea').val('');
    //         $newRow.find('input[type="checkbox"]').prop('checked', false);

    //         // Add remove button if not present
    //         $newRow.find('.remove-btn-cell').html(
    //             `<button type="button" class="btn btn-sm remove-row" style="border: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#854771" id="Broom--Streamline-Phosphor" height="16" width="16">
    //                     <desc>Broom Streamline Icon: https://streamlinehq.com</desc>
    //                     <path d="M15.24315625 14.777c-1.57874375 -0.769775 -2.48428125 -2.4199 -2.48428125 -4.5346875v-1.20925c0.00121875 -0.459125 -0.27900625 -0.87210625 -0.7061 -1.0406l-1.74319375 -0.69c-0.28546875 -0.1141875 -0.42543125 -0.43723125 -0.31350625 -0.72359375l1.49196875 -3.70893125c0.4269375 -1.02641875 -0.08461875 -2.2020375 -1.126675 -2.58925 -1.0008875 -0.366725 -2.11188125 0.129525 -2.506675 1.119675 -0.00028125 0.00279375 -0.00028125 0.00560625 0 0.0084l-1.47098125 3.724325c-0.11390625 0.2868875 -0.43853125 0.42744375 -0.7256875 0.31420625L3.8791375 4.72300625c-0.41954375 -0.17000625 -0.90026875 -0.0687125 -1.21555 0.256125 -1.47376875 1.5150625 -2.22115625 3.28555 -2.22115625 5.26248125 -0.003875 2.02305625 0.77850625 3.96845625 2.18196875 5.42553125 0.10626875 0.11109375 0.25355 0.1736 0.40728125 0.17285h11.96654375c0.43096875 -0.0004125 0.69986875 -0.46720625 0.48403125 -0.840225 -0.05576875 -0.09638125 -0.13901875 -0.17394375 -0.2391 -0.22276875ZM3.4613625 5.76290625l1.77818125 0.7207875c0.8634375 0.34543125 1.84320625 -0.07653125 2.18546875 -0.941225l1.469575 -3.70893125c0.17915 -0.427575 0.6627125 -0.6487125 1.07979375 -0.48985625 0.44853125 0.16641875 0.66761875 0.67336875 0.48145625 1.114075l-1.49756875 3.70823125c-0.3413875 0.861275 0.07913125 1.83633125 0.93983125 2.17916875l1.7411 0.68790625v1.27853125L2.6656875 6.722325c0.23856875 -0.34100625 0.50468125 -0.6618875 0.795675 -0.95941875Zm3.359025 8.9574125c-0.83351875 -0.7995375 -1.42399375 -1.81844375 -1.70330625 -2.93915 -0.1141125 -0.41558125 -0.63531875 -0.5517875 -0.9381625 -0.245175 -0.13626875 0.1379625 -0.1914375 0.33661875 -0.145825 0.52509375 0.24418125 0.964125 0.68125625 1.86875 1.28483125 2.65923125H3.2724125c-1.10415 -1.23014375 -1.71345625 -2.8257125 -1.71030625 -4.47870625 -0.00684375 -0.875825 0.177775 -1.7425625 0.54094375 -2.53956875l9.64321875 3.8572875c0.2099375 1.2596375 0.73898125 2.342925 1.53185625 3.1602875Z" stroke-width="0.0625"></path>
    //                 </svg></button>`
    //         );

    //         $('#ObservationTable tbody').append($newRow);
    //         calculateRiskLevel($newRow); // initialize with blank risk level

    //     });

    //     // Remove row
    //     $(document).on('click', '.remove-row', function() {
    //         if ($('#ObservationTable .observation-row').length > 1) {
    //             $(this).closest('tr').remove();
    //         } else {
    //             alert('At least one row must remain.');
    //         }
    //     });
    // });

    $(document).ready(function() {
        // Initialize Select2 on page load
        $('.select2').each(function() {
            $(this).select2({
                placeholder: "Select Stakeholders",
                allowClear: true
            });
        });

        // Add new row
        $('#addNewAuditControl').on('click', function() {
            // $('.select2').select2({
            //     placeholder: "Select Stakeholders",
            //     allowClear: true
            // });
            var $lastRow = $('#ObservationTable .observation-row:last');
            var $newRow = $lastRow.clone(true); // Clone with events
            $newRow.find('[id]').each(function() {
                var originalId = $(this).attr('id');
                $(this).attr('id', originalId + '_' + Date.now());
            });
            // Reset all form elements
            $newRow.find('select').val('').trigger('change');
            $newRow.find('textarea').val('');
            $newRow.find('input[type="checkbox"]').prop('checked', false);

            //$newRow.find('.select2').next('.select2-container').remove();
            // Reinitialize Select2 on the cloned element
            // $newRow.find('.select2').select2({
            //     placeholder: "Select Stakeholders",
            //     allowClear: true
            // });
            // Completely destroy any existing Select2 instances
            $newRow.find('.select2-container').remove();
            $newRow.find('.select2').removeClass('select2-hidden-accessible');
            $newRow.find('select').removeAttr('data-select2-id');
            $newRow.find('select').removeAttr('aria-hidden');
            $newRow.find('select').removeAttr('tabindex');

            // Insert the new row
            $newRow.insertAfter($lastRow);
            $newRow.find('.select2').each(function() {
                $(this).select2({
                    placeholder: "Select Stakeholders",
                    allowClear: true
                });
            });
            // $newRow.find('.select2').select2({
            //     placeholder: "Select Stakeholders",
            //     allowClear: true
            // });
            // Recalculate risk for the new row
            //calculateRiskLevel($newRow);
            if (typeof calculateRiskLevel === 'function') {
                calculateRiskLevel($newRow);
            }
        });

        // Remove row
        $(document).on('click', '.remove-row', function() {
            if ($('#ObservationTable .observation-row').length > 1) {
                $(this).closest('.observation-row').remove();
            } else {
                alert('At least one row must remain.');
            }
        });

        function initializeSelect2(context) {
            var $context = context || $('body');
            $context.find('.select2').select2({
                placeholder: "Select Stakeholders",
                allowClear: true,
                dropdownParent: $context.closest('.observation-row') // Important for modal dialogs
            });
        }
    });

    // $(document).ready(function() {
    //     function initSelect2(context) {
    //         context.find('.select2').select2({
    //             width: '100%' // Maintain consistent UI
    //         });
    //     }

    //     initSelect2($(document));
    //     // Add new row
    //     $('#addNewAuditControl').on('click', function() {
    //         var $lastRow = $('#ObservationTable .observation-row').last();
    //         var $newRow = $lastRow.clone();

    //         $newRow.find('.select2').select2('destroy');
    //         // Reset all inputs, selects, checkboxes, etc.
    //         $newRow.find('select').val('');
    //         $newRow.find('textarea').val('');
    //         // $newRow.find('input[type="checkbox"]').prop('checked', false);
    //         $newRow.find('input[type="checkbox"]').prop('checked', false);
    //         $newRow.find('.risk-output').text('-');

    //         $newRow.find('span.select2').remove();
    //         // Optional: add remove button to each cloned row
    //         // if ($newRow.find('.remove-row').length === 0) {
    //         //     $newRow.append(
    //         //         `<button type="button" class="btn btn-sm btn-danger remove-row mt-2">Remove</button>`
    //         //     );
    //         // }
    //         if ($newRow.find('.remove-row').length === 0) {
    //             $newRow.find('.row.g-3.mt-1').last().append(`
    //                 <div class="col-md-3 d-flex align-items-end">
    //                     <button type="button" class="btn btn-sm btn-danger remove-row w-30">Remove</button>
    //                 </div>
    //             `);
    //         }

    //         //$('#ObservationTable').append($newRow);
    //         $newRow.insertBefore('#addNewAuditControl');
    //         initSelect2($newRow);
    //         // Reinitialize Select2
    //         //$('.select2').select2(); // Run this on page load
    //         calculateRiskLevel($newRow); // initialize risk
    //     });

    //     // Remove row
    //     $(document).on('click', '.remove-row', function() {
    //         if ($('#ObservationTable .observation-row').length > 1) {
    //             $(this).closest('.observation-row').remove();
    //         } else {
    //             alert('At least one row must remain.');
    //         }
    //     });
    // });
</script>
<script>
    function calculateRiskLevel(row, triggeredByChange = false) {
        let totalScore = 0;
        let riskLevels = row.find('select.risk-level');

        riskLevels.each(function() {
            let val = parseInt($(this).val());
            if (!isNaN(val)) {
                totalScore += val;
            }
        });

        let riskText = '-';
        let riskColor = 'black';

        if (totalScore >= 22) {
            riskText = 'HIGH';
            riskColor = '#FF0000';
        } else if (totalScore >= 15) {
            riskText = 'MEDIUM';
            riskColor = '#FFC000';
        } else if (totalScore > 0) {
            riskText = 'LOW';
            riskColor = '#008000';
        }

        let riskCell = row.find('.risk-output');

        if (triggeredByChange && totalScore > 0) {
            riskCell.html(`<span style="background-color:${riskColor}; color:white; padding:4px 8px; border-radius:4px;">${riskText}</span>`);
        } else {
            riskCell.html(`<span style="color:black;">-</span>`);
        }
    }
    $('#ObservationTable').on('change', 'select.risk-level', function() {
        let row = $(this).closest('.observation-row');
        calculateRiskLevel(row, true);
    });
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