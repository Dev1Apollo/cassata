<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    var year = <?php echo $year ?? '' ?>;
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            //ajax: "{{ url('user/indian-compliance/technical/finding/list/'.request()->id) }}",
            ajax: {
                url: "{{ url('/user/indian-compliance/technical/finding/list/'.request()->id) }}",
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
                    data: 'finding_ID',
                    name: 'finding_ID'
                },
                {
                    data: 'asset_class',
                    name: 'asset_class'
                },
                {
                    data: 'reported_date',
                    name: 'reported_date'
                },
                {
                    data: 'Status',
                    name: 'Status',
                },
                {
                    data: 'Stage',
                    name: 'Stage',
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
            const form = $('#vaptDetailForm')[0]; // Get the form element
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
                    $('#vaptDetailForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#vaptDetailForm').submit(function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });


    $(document).on('click', '.ownerNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });
    $(document).on('click', '.SpecificationNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('click', '.noteInfo', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/ksa-compliance/csf/?year=' + year
    })

    function openPopup(url) {
        // Fetch content from the URL
        fetch(url)
            .then(response => response.text())
            .then(data => {
                document.getElementById('popupContent').innerHTML = data;
                document.getElementById('popupModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching popup content:', error);
            });
    }

    function closePopup() {
        document.getElementById('popupModal').style.display = 'none';
        document.getElementById('popupContent').innerHTML = '';
    }

    let currentUrl = ''; // Store the current URL for reuse

    function loadPopupContent(url) {
        currentUrl = url; // Save the URL for reloading
        fetchContent(url);
    }

    function reloadPopupContent() {
        if (currentUrl) {
            fetchContent(currentUrl); // Reload content using the saved URL
        }
    }

    function fetchContent(url) {
        // Use AJAX to fetch the content and load it into the modal
        document.getElementById('modalContent').innerHTML = 'Loading...'; // Show a loading message
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById('modalContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('modalContent').innerHTML = '<p>Error loading content.</p>';
                console.error('Error fetching content:', error);
            });
    }

    // $(document).on('click', '#addNewAuditControl', function() {

    //     var clone = $('#ObservationTable .observation-row:last').clone();
    //     // clone.find('.select2').select2();
    //     clone.find('input').val(''); // Clear inputs
    //     clone.find('select').val('').trigger('change'); // Clear selects (if you are using Select2)
    //     var totalFindings = $('#ObservationTable .observation-row').length + 1;
    //     clone.find('.finding-title').text('Finding-' + totalFindings);
    //     if (!clone.find('.remove-finding').length) {
    //         clone.append('<button type="button" style="float: inline-end;" class="btn btn-sm btn-danger remove-finding">Remove</button>');
    //     }
    //     $('#ObservationTable').append(clone);
    // });
    $(document).on('click', '#addNewAuditControl', function() {
        var clone = $('#ObservationTable .observation-row:last').clone();
        clone.find('input').val(''); // Clear inputs
        clone.find('select').val('').trigger('change'); // Clear selects
        clone.find('textarea').val(''); // Clear textareas
        var totalFindings = $('#ObservationTable .observation-row').length + 1;
        clone.find('.finding-title').text('Finding-' + totalFindings);

        // Remove any existing remove button before adding a new one
        clone.find('.remove-finding').remove();
        clone.append('<button type="button" style="float: inline-end;" class="btn btn-sm btn-danger remove-finding">Remove</button>');

        $('#ObservationTable').append(clone);

        // Initialize tooltips for the new row
        $('[data-bs-toggle="popover"]').popover();
    });

    $(document).on('click', '.remove-finding', function() {
        if ($('#ObservationTable .observation-row').length > 1) {
            $(this).closest('.observation-row').remove();
            $('#ObservationTable .observation-row').each(function(index) {
                $(this).find('.finding-title').text('Finding-' + (index + 1));
            });
        } else {
            alert('At least one finding is required.');
        }
    });

    // document.addEventListener("change", function(event) {
    //     if (event.target.matches("[name='severity_level[]']")) {
    //         updateRiskScore(event.target);
    //     }
    //     if (event.target.matches("[name='risk_score[]']")) {
    //         updateSeverityLevel(event.target);
    //     }
    // });
    document.addEventListener("input", function(event) {
        if (event.target.matches("[name='risk_score[]']")) {
            updateSeverityLevel(event.target);
        }
    });

    document.addEventListener("change", function(event) {
        if (event.target.matches("[name='severity_level[]']")) {
            updateRiskScore(event.target);
        }
    });

    function validateRiskScore() {
        let riskScoreInput = document.getElementById("risk_score");
        let value = riskScoreInput.value;

        // Allow only numeric values with one decimal place
        if (!/^\d+(\.\d{0,1})?$/.test(value) || value < 0 || value > 10) {
            riskScoreInput.value = "";
            alert("Enter a valid CVSS score (0.0 to 10.0 with one decimal place).");
        }
    }

    function updateRiskScore(severitySelect) {
        // Find the closest observation-row first, then find the risk score input within it
        let observationRow = severitySelect.closest(".observation-row");
        if (!observationRow) return;

        let riskScoreInput = observationRow.querySelector("[name='risk_score[]']");
        if (!riskScoreInput) return;

        let severity = severitySelect.value;
        let riskScore = "";

        switch (severity) {
            case "Critical":
                riskScore = "9.0";
                break;
            case "High":
                riskScore = "7.0";
                break;
            case "Medium":
                riskScore = "4.0";
                break;
            case "Low":
                riskScore = "0.1";
                break;
            case "Informational":
                riskScore = "0.0";
                break;
        }

        riskScoreInput.value = riskScore;
        validateRiskScore(riskScoreInput);
    }

    function updateSeverityLevel(riskScoreInput) {
        // Find the closest observation-row first
        let observationRow = riskScoreInput.closest(".observation-row");
        if (!observationRow) return;

        let severitySelect = observationRow.querySelector("[name='severity_level[]']");
        if (!severitySelect) return;

        let riskScore = parseFloat(riskScoreInput.value);
        let severity = "";

        if (riskScore >= 9.0) {
            severity = "Critical";
        } else if (riskScore >= 7.0) {
            severity = "High";
        } else if (riskScore >= 4.0) {
            severity = "Medium";
        } else if (riskScore > 0.0) {
            severity = "Low";
        } else {
            severity = "Informational";
        }

        severitySelect.value = severity;
    }
    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('.ratingColorSelect');

        selects.forEach(select => {
            const applyColor = () => {
                const selectedOption = select.options[select.selectedIndex];
                const color = selectedOption.getAttribute('data-color') || '#ffffff';
                select.style.backgroundColor = color;

                // Optional: Adjust text color for contrast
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

            applyColor(); // Apply on load
            select.addEventListener('change', applyColor); // Apply on change
        });
    });
</script>