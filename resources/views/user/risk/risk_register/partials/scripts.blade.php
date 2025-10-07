<script type="text/javascript">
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
        url: "{{ url('user/risk/register') }}",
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
        //     searchable: false,
        //     sortable: false
        // },
        {
            data: 'risk_id',
            name: 'risk_register_details.risk_id'
        },
        // {data: 'threat_id', name: 'threat_defination_details.threat_id'},
        {
            data: 'risk_owner_name',
            name: 'users.name'
        },
        // {data: 'risk_description', name: 'risk_register_details.risk_description'},
        // {data: 'risk_categorization', name: 'risk_register_details.risk_categorization'},
        // {data: 'risk_likelihood', name: 'risk_register_details.risk_likelihood'},
        // {data: 'risk_impact', name: 'risk_register_details.risk_impact'},
        {
            data: 'risk_rating',
            name: 'risk_register_details.risk_rating'
        },
        // {data: 'action_required', name: 'risk_register_details.action_required'},
        // {data: 'risk_treatment_plan', name: 'risk_register_details.risk_treatment_plan'},
        {
            data: 'status',
            name: 'risk_register_details.status'
        },
        {
            data: 'actions',
            name: 'actions',
            orderable: false,
            searchable: false
        },
    ],
    autoWidth: false,
    orderCellsTop: true,
};
let table = $('#Datatable').DataTable(dtOverrideGlobals);

let visibleColumnsIndexes = null;
$(document).on('#Datatable thead input', '.search', function() {
    let strict = $(this).attr('strict') || false
    let value = strict && this.value ? "^" + this.value + "$" : this.value
    let index = $(this).parent().index()
    if (visibleColumnsIndexes !== null) {
        index = visibleColumnsIndexes[index]
    }

    table
        .column(index)
        .search(value, strict)
        .draw()
});
table.on('column-visibility.dt', function(e, settings, column, state) {
    visibleColumnsIndexes = []
    table.columns(":visible").every(function(colIdx) {
        visibleColumnsIndexes.push(colIdx);
    });
});

$(document).on("change", '.threatSource', function() {
    var threatSource = $(this).find(':selected').val();
    if (threatSource === "") {
        $(this).closest('tr').children('td:eq(0)').find('.threatType').html('');
        $(this).closest('tr').children('td:eq(0)').find('.assetClass').html('');
        $(this).closest('tr').children('td:eq(0)').find('.riskId').html('');
        $(this).closest('tr').children('td:eq(0)').find('.hiddenRiskid').val('');
    } else {

        var threatType = $(this).find(':selected').data('threat_type');
        var assetClass = $(this).find(':selected').data('asset_class');
        $(this).closest('tr').children('td:eq(0)').find('.threatType').html('<b>Threat : ' + threatType +
            '</b>');
        $(this).closest('tr').children('td:eq(0)').find('.assetClass').html('<b>Asset : ' + assetClass +
            '</b>');
        var startRiskId = 0;
        var currentRow = $(this).closest("tr").index();
        var currentTableRow = $(this).closest("tr").index();
        @if(isset($startRiskId))
        var startRiskId = "<?php echo $startRiskId; ?>";
        startRiskId = parseInt(startRiskId);
        currentRow = parseInt(currentRow);
        currentRow = startRiskId + currentRow;
        @endif
        var threatId = $(this).find(':selected').data('threat_id');
        var riskid = "R" + currentRow + "-" + threatId;
        $(this).closest('tr').children('td:eq(0)').find('.riskId').html('<b>Risk Id : ' + riskid + '</b>');
        $(this).closest('tr').children('td:eq(0)').find('.hiddenRiskid').val(riskid);
        var indexRow = currentTableRow - 1
        $(this).closest('tr').children('td:eq(3)').find('.additionalControl').attr('name',
            'additional_controls[' + indexRow + '][]');
    }
});

$(document).on("change", '.likelihoodRating, .impactRating', function() {
    // Get selected values
    var likelihoodRating = $(this).closest('tr').find('.likelihoodRating').val();
    var impactRating = $(this).closest('tr').find('.impactRating').val();

    // Only proceed if both are selected
    // Get the colors from selected options
    var likelihoodColor = $(this).closest('tr').find('.likelihoodRating option:selected').data('color');
    var impactColor = $(this).closest('tr').find('.impactRating option:selected').data('color');

    // Apply colors to the select elements
    $(this).closest('tr').find('.likelihoodRating').css('background-color', likelihoodColor);
    $(this).closest('tr').find('.impactRating').css('background-color', impactColor);

    if (likelihoodRating && impactRating) {
        // Calculate risk value and determine rating
        var riskValue = parseFloat(likelihoodRating) * parseFloat(impactRating);
        var riskRating, riskColor;

        if (riskValue > 20) {
            riskRating = 'Critical';
            riskColor = '#FF0000';
        } else if (riskValue >= 16) {
            riskRating = 'High';
            riskColor = '#ED7D31';
        } else if (riskValue >= 6) {
            riskRating = 'Medium';
            riskColor = '#FFC000';
        } else {
            riskRating = 'Low';
            riskColor = '#008000';
        }

        // Update risk rating display
        $(this).closest('tr').find('.riskRating').html(
            '<b>Risk Rating<span class="form-control" style="background-color:' + riskColor +
            ';color: white;">' +
            riskRating + '</span></b>'
        );
    }
});

$(document).ready(function() {
    $('.likelihoodRating, .impactRating').each(function() {
        var selectedOption = $(this).find('option:selected');
        if (selectedOption.length && selectedOption.val() !== "") {
            var color = selectedOption.data('color');
            $(this).css('background-color', color);
        }
    });

    // Also initialize risk ratings if they exist
    $('.riskRating').each(function() {
        var ratingText = $(this).text().trim();
        if (ratingText.includes('Critical')) {
            $(this).html(
                '<b>Risk Rating<span class="form-control" style="background-color:#FF0000;color: white;">Critical</span></b>'
            );
        } else if (ratingText.includes('High')) {
            $(this).html(
                '<b>Risk Rating<span class="form-control" style="background-color:#ED7D31;color: white;">High</span></b>'
            );
        } else if (ratingText.includes('Medium')) {
            $(this).html(
                '<b>Risk Rating<span class="form-control" style="background-color:#FFC000;color: white;">Medium</span></b>'
            );
        } else if (ratingText.includes('Low')) {
            $(this).html(
                '<b>Risk Rating<span class="form-control" style="background-color:#008000;color: white;">Low</span></b>'
            );
        }
    });

    // Initialize control type visibility on page load
    $('.controlType').each(function() {
        var controlType = $(this).val();
        var additionalControls = $(this).closest('tr').find('.additionalControls');
        var additionalControl = $(this).closest('tr').find('.additionalControl');
        var additionalControlOwner = $(this).closest('tr').find('.additionalControlOwner');
        
        if (controlType === 'Applicable') {
            additionalControls.show();
            additionalControl.prop('required', true);
            additionalControlOwner.prop('required', true);
        } else {
            additionalControls.hide();
            additionalControl.prop('required', false);
            additionalControlOwner.prop('required', false);
        }
    });
});


$(document).on("change", '.controlType', function() {
    var controlType = $(this).val();
    var additionalControls = $(this).closest('tr').find('.additionalControls');
    var additionalControl = $(this).closest('tr').find('.additionalControl');
    var additionalControlOwner = $(this).closest('tr').find('.additionalControlOwner');
    
    if (controlType === 'Applicable') {
        additionalControls.show();
        additionalControl.prop('required', true);
        additionalControlOwner.prop('required', true);
    } else {
        additionalControls.hide();
        additionalControl.prop('required', false);
        additionalControlOwner.prop('required', false);
        additionalControl.val(null); // Clear selection
        additionalControlOwner.val(''); // Clear selection
    }
});

$(document).on('click', '#addNewRiskRegister', function() {
    var clone = $("#RiskRegisterTable tr:last").clone()
        .find('textarea').val('').end()
        .find('.selectBox').val('').css('background-color', '').end()
        .find('.controlType').val('Not Applicable').end()
        .find('.additionalControls').hide().end()
        .find('p').html('').end()
        .find("input[type=date]").val("").end()
        .find('.additionalControl').prop('required', false).end()
        .find('.additionalControlOwner').prop('required', false).end()
        .insertAfter("#RiskRegisterTable tr:last");
});

$(function() {
    var buttonpressed;
    $('[name=button_action]').click(function() {
        buttonpressed = $(this).val();
    })
    $('#CreateRiskRegister').submit(function(e) {
        e.preventDefault();
        var ajaxUrl = '{{ route("user.risk.register.store")}}';
        var formdata = new FormData(this);
        formdata.append("action", buttonpressed);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    })

    $('#EditRiskRegister').submit(function(e) {
        e.preventDefault();
        var ajaxUrl = '{{ route("user.risk.register.update")}}';
        var formdata = new FormData(this);
        formdata.append("action", buttonpressed);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    })
});

$(document).on('change', '[name=past_year]', function() {
    var year = $(this).find(":selected").val();
    window.location.href = base_url + '/user/risk/register/?year=' + year
});

document.addEventListener('DOMContentLoaded', function() {
    function setupProtectedTextarea(textareaId) {
        const textarea = document.getElementById(textareaId);
        if (!textarea) return;

        const oldText = textarea.value;
        const oldTextLength = oldText.length;

        textarea.addEventListener('keydown', function(e) {
            const cursorPos = textarea.selectionStart;
            const selectionEnd = textarea.selectionEnd;

            // Allow all key combinations (Ctrl+C, Ctrl+V, etc.)
            if (e.ctrlKey || e.metaKey) {
                return;
            }

            // Handle backspace and delete
            if (e.key === 'Backspace') {
                if (cursorPos <= oldTextLength) {
                    e.preventDefault();
                }
                // Allow if deleting only new text
                return;
            } else if (e.key === 'Delete') {
                if (selectionEnd <= oldTextLength) {
                    e.preventDefault();
                }
                // Allow if deleting only new text
                return;
            }

            // Prevent typing over old text
            if (cursorPos < oldTextLength && e.key.length === 1) {
                e.preventDefault();
            }
        });

        textarea.addEventListener('click', function() {
            // Move cursor to end of old text if clicked anywhere in old text
            if (textarea.selectionStart < oldTextLength) {
                textarea.selectionStart = oldTextLength;
                textarea.selectionEnd = oldTextLength;
            }
        });

        textarea.addEventListener('input', function() {
            // Ensure we're not modifying old text
            if (textarea.value.substring(0, oldTextLength) !== oldText) {
                textarea.value = oldText + textarea.value.substring(oldTextLength);
            }
        });

        // Set cursor to end of existing text initially
        textarea.selectionStart = oldTextLength;
        textarea.selectionEnd = oldTextLength;
    }

    // Initialize both textareas
    setupProtectedTextarea('riskTreatmentPlan');
    setupProtectedTextarea('notesTextarea');
});

$(document).on('click', '.delete-row', function() {
    // Don't allow deletion if there's only one row left
    if ($('#RiskRegisterTable tr').length <= 2) {
        alert('You cannot delete the last row.');
        return;
    }
    
    // Remove the row
    $(this).closest('tr').remove();
    
    // Update the additional control names for all remaining rows
    $('#RiskRegisterTable tr:not(:first)').each(function(index) {
        $(this).find('.additionalControl').attr('name', 'additional_controls[' + index + '][]');
    });
});
</script>