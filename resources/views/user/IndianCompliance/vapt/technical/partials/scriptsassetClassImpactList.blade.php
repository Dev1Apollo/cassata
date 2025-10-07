<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    var year = <?php echo $year ?? '' ?>;
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            //ajax: "{{ url('user/indian-compliance/technical/asset-class-impact/list/'.request()->id) }}",
            ajax: {
                url: "{{ url('user/indian-compliance/technical/asset-class-impact/list/'.request()->id) }}",
                type: "GET",
                data: function(d) {
                    d.year = year; // Ensure the correct year is sent
                }
            },
            columns: [
                // {
                //     data: 'DT_RowIndex',
                //     name: 'DT_RowIndex'
                // },
                {
                    data: 'assessment_id',
                    name: 'assessment_id'
                },
                {
                    data: 'asset_class',
                    name: 'asset_class'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data, type, row) {
                        if (data) {
                            let date = new Date(data);
                            let formattedDate = date.toISOString().split('T')[0]; // Format YYYY-MM-DD
                            return formattedDate;
                        }
                        return "";
                    }
                },
                {
                    data: 'status',
                    name: 'status',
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
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });


    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/ksa-compliance/csf/?year=' + year
    });

    $(document).ready(function() {
        let vulnerabilitiesData = @json(collect($vaptFindingDetails)->pluck('vulnerability_name', 'vulnerability_id'));

        $("select[name='tag_vulnerability_id[]']").on("change", function() {
            handleVulnerabilitySelection(this, vulnerabilitiesData);
        });

        function handleVulnerabilitySelection(selectElement, vulnerabilitiesData) {
            let selectedValues = $(selectElement).val() || [];
            let container = $("#vulnerability-container");

            // Remove rows that are no longer selected
            container.find(".vuln-row").each(function() {
                let vulnInput = $(this).find("input[name='vulnerabilities[]']");
                let vulnName = vulnInput.val();
                let vulnID = Object.keys(vulnerabilitiesData).find(key => vulnerabilitiesData[key] === vulnName);

                if (vulnID && !selectedValues.includes(vulnID)) {
                    $(this).remove();
                }
            });

            // Add new selections
            selectedValues.forEach(value => {
                let vulnerabilityName = vulnerabilitiesData[value] || "";

                if (container.find(`input[value='${vulnerabilityName}']`).length === 0) {
                    let newRow = `
            <div class="row g-3 mt-1 vuln-row">
                <div class="col-md">
                    <div class="form-label required">{{ __('Vulnerabilities') }}</div>
                    <input name="vulnerabilities[]" value="${vulnerabilityName}" readonly class="form-control" />
                </div>
                <div class="col-md">
                    <div class="form-label required">{{ __('Impact Description') }}</div>
                    <textarea name="description[]" rows="3" minlength="30" class="form-control"></textarea>
                    <small class="text-muted">Minimum 30 characters required.</small>
                </div>
                <div class="col-md">
                    <div class="form-label required">{{ __('Impact Level') }}</div>
                    <select class="form-select impact-level" name="impact_level[]" required onchange="updateSelectColor(this)">
                        <option value="">Select</option>
                        @foreach(ratingsMaster('impact_rating') as $rating)
                        <option value="{{$rating['value']}}" data-color="{{$rating['color_code']}}" style="background-color:{{$rating['color_code']}}">
                            {{$rating['value']}} - {{$rating['display_value']}}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md">
                    <div class="form-label required">{{ __('Probability') }}</div>
                    <select class="form-select probability" name="probability[]" required onchange="updateSelectColor(this)">
                        <option value="">Select</option>
                        @foreach(ratingsMaster('impact_rating') as $rating)
                        <option value="{{$rating['value']}}" data-color="{{$rating['color_code']}}" style="background-color:{{$rating['color_code']}}">
                            {{$rating['value']}} - {{$rating['display_value']}}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md">
                    
                    <div class="risk-rating-container">
                        <div class="form-label required">{{ __('Risk Level') }}</div>
                        <span class="form-control risk-rating" style="background-color: #d3d3d3; color: black;">N/A</span>
                    </div>
                </div>
            </div>`;
                    container.append(newRow);
                }
            });
        }
        // <div class="form-label required">{{ __('Risk Level') }}</div>
        // Event delegation for dynamically added elements
        $("#vulnerability-container").on("change", "select[name='impact_level[]'], select[name='probability[]']", function() {
            updateRiskLevel(this);
        });

        function updateRiskLevel(selectElement) {
            let row = $(selectElement).closest(".vuln-row");
            let impactLevel = row.find("select[name='impact_level[]']").val();
            let probability = row.find("select[name='probability[]']").val();
            let riskRatingSpan = row.find(".risk-rating");

            if (impactLevel && probability) {
                let riskScore = impactLevel * probability;
                let riskLevel;
                let bgColor;

                if (riskScore > 20) {
                    riskLevel = "Critical";
                    bgColor = "#FF0000"; // Red
                } else if (riskScore >= 16) {
                    riskLevel = "High";
                    bgColor = "#ED7D31"; // Orange
                } else if (riskScore >= 6) {
                    riskLevel = "Medium";
                    bgColor = "#FFC000"; // Yellow
                } else {
                    riskLevel = "Low";
                    bgColor = "#008000"; // Green
                }

                riskRatingSpan.text(riskLevel).css({
                    "background-color": bgColor,
                    "color": "white"
                });
            }
            // else {
            //     riskRatingSpan.text("N/A").css({
            //         "background-color": "#d3d3d3",
            //         "color": "black"
            //     });
            // }
        }
    });

    function updateSelectColor(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const selectedColor = selectedOption.getAttribute('data-color');
        selectElement.style.backgroundColor = selectedColor || 'white'; // Default to white if no color is set
    }

    // Apply initial background color if an option is already selected
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.impact-select,.probability - select ').forEach(select => {
            updateSelectColor(select);
        });
    });
</script>
