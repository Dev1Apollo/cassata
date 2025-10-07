<script type="text/javascript">
var year = <?php echo $year ?? '' ?>;
$(function() {
    var table = $('#Datatable').DataTable({
        processing: true,
        serverSide: true,
        "aaSorting": [
            [1, 'desc']
        ],
        //ajax: "{{ url('user/risk/questionnaires') }}",
        ajax: {
            url: "{{ url('user/risk/questionnaires') }}",
            type: "GET",
            data: function(d) {
                d.year = year; // Ensure the correct year is sent
            }
        },
        columns: [{
                data: 'qid',
                name: 'qid',
            },
            {
                data: 'vendor_category_name',
                name: 'vendor_category_name'
            },
            {
                data: 'version',
                name: 'version'
            },
            {
                data: 'geolocation',
                name: 'geolocation'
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
            },
        ]
    });
});
$(document).on('change', '[name=past_year]', function() {
    var year = $(this).find(":selected").val();
    window.location.href = base_url + '/user/risk/questionnaires/?year=' + year
});
$("#UserForm").submit(function(e) {
    e.preventDefault();

    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});
</script>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('.type-select');
    const otherTypeContainer = document.querySelector('.other-type-container');

    function toggleOtherTypeField() {
        if (typeSelect.value === 'Other') {
            otherTypeContainer.style.display = 'block';
        } else {
            otherTypeContainer.style.display = 'none';
        }
    }

    // Trigger on load (in case 'Other' is preselected)
    toggleOtherTypeField();

    // Listen for changes
    typeSelect.addEventListener('change', toggleOtherTypeField);
});


$(document).ready(function() {
    // Handle type 'Other'
    $(document).on('change', '.type-select', function() {
        const selected = $(this).val();
        const otherInput = $(this).closest('.question-block').find('.other-type-container');
        if (selected === 'Other') {
            otherInput.show();
        } else {
            otherInput.hide().find('input').val('');
        }
    });

    // Add More Button
    $('#addNewAnswerOption').click(function() {
        const $original = $('.question-block').last();
        const $clone = $original.clone();

        // Clear inputs
        $clone.find('input, select').not('[type=button]').val('');
        $clone.find('.other-type-container').hide();

        // Remove any existing remove buttons from the clone
        $clone.find('.remove-question-container').remove();

        // Get last QID value
        const lastQIDValue = $original.find('input[name="QID[]"]').val();
        const match = lastQIDValue.match(/^(.*_)(\d{2})$/);

        let newQID = "EDGE_QUS_2025_01"; // default fallback
        if (match) {
            const prefix = match[1];
            const number = parseInt(match[2]);
            const nextNumber = String(number + 1).padStart(2, '0');
            newQID = prefix + nextNumber;
        }

        $clone.find('input[name="QID[]"]').val(newQID);

        // Add remove button only if this isn't the first question block
        if ($('.question-block').length > 0) {
            const removeBtn = $('<button>')
                .addClass('btn btn-sm btn-danger remove-question')
                .text('Remove')
                .click(function() {
                    $(this).closest('.question-block').remove();
                    updateQuestionNumbers();
                });

            $clone.append(
                $('<div>').addClass('text-end mt-2 remove-question-container').append(removeBtn)
            );
        }

        // Append the cloned block
        $('.questions-container').append($clone);
    });

    // Function to update question numbers
    function updateQuestionNumbers() {
        $('.question-block').each(function(index) {
            const currentQID = $(this).find('input[name="QID[]"]').val();
            const match = currentQID.match(/^(.*_)(\d{2})$/);

            if (match) {
                const prefix = match[1];
                const newNumber = String(index + 1).padStart(2, '0');
                $(this).find('input[name="QID[]"]').val(prefix + newNumber);
            }
        });
    }

    // Initialize - add remove button to existing blocks (except first one) on page load
    $('.question-block:not(:first)').each(function() {
        const removeBtn = $('<button>')
            .addClass('btn btn-sm btn-danger remove-question')
            .text('Remove')
            .click(function() {
                $(this).closest('.question-block').remove();
                updateQuestionNumbers();
            });

        $(this).append(
            $('<div>').addClass('text-end mt-2 remove-question-container').append(removeBtn)
        );
    });
});

$(document).ready(function() {
    // Function to handle the change event
    function handleMandatoryChange() {
        var isMandatory = $(this).val();
        var evidenceRequired = $(this).closest('.row').find('.evidence-required');

        if (isMandatory === 'No') {
            evidenceRequired.prop('disabled', true);
            evidenceRequired.val(''); // Clear the value
        } else {
            evidenceRequired.prop('disabled', false);
        }
    }

    // Apply to existing elements
    $('.is-mandatory').each(handleMandatoryChange);

    // Handle change events
    $(document).on('change', '.is-mandatory', handleMandatoryChange);

    // If this is part of a dynamic form that gets cloned/added, you'll need additional code
    // to handle newly added elements
});
</script>