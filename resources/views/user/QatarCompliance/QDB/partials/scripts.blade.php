<script>
$(document).ready(function() {
    // When status dropdown changes
    $(document).on('change', 'select[name="status[]"]', function() {
        var row = $(this).closest('tr');
        var statusSelected = $(this).val() !== '';

        // Always require these if status is selected
        row.find('select[name="document_id[]"]').prop('required', statusSelected);
        row.find('textarea[name="remarks[]"]').prop('required', statusSelected);
    });

    // Initialize required fields
    $('select[name="status[]"]').each(function() {
        var row = $(this).closest('tr');
        var statusSelected = $(this).val() !== '';
        var submissionExists = row.find('input[name="SubmissionId[]"]').val() !== '';

        // For existing submissions, only require if status is changed from original
        var originalStatus = $(this).find('option[selected]').val();
        var statusChanged = originalStatus !== $(this).val();

        if (submissionExists) {
            row.find('textarea[name="remarks[]"]').prop('required', statusSelected && statusChanged);
        } else {
            row.find('textarea[name="remarks[]"]').prop('required', statusSelected);
        }

        row.find('select[name="document_id[]"]').prop('required', statusSelected);
    });

    // Form submission validation
    $('#FsrForm').on('submit', function(e) {
        e.preventDefault();
        var valid = true;

        $('select[name="status[]"]').each(function() {
            if ($(this).val() !== '') {
                var row = $(this).closest('tr');
                var remarks = row.find('textarea[name="remarks[]"]').val();
                var documentId = row.find('select[name="document_id[]"]').val();
                var submissionExists = row.find('input[name="SubmissionId[]"]').val() !== '';
                var originalStatus = $(this).find('option[selected]').val();
                var statusChanged = originalStatus !== $(this).val();

                // Document always required
                if (documentId === '') {
                    valid = false;
                    alert('Please select evidence for row with section: ' +
                        row.find('td:nth-child(2)').text());
                    return false;
                }

                // Remarks required if:
                // - New submission OR
                // - Existing submission with changed status
                if ((!submissionExists || statusChanged) && remarks.length < 30) {
                    valid = false;
                    alert('Remarks must be at least 30 characters for row with section: ' +
                        row.find('td:nth-child(2)').text());
                    return false;
                }
            }
        });

        if (valid) {
            var formdata = new FormData(this);
            var ajaxUrl =
                "{{ route('user.qatar_compliance.qdb.FundamentalSecurityRequirementStore') }}";

            ajaxFormRequest(ajaxUrl, 'POST', formdata, function(response) {
                if (response.success) {
                    window.location.reload();
                } else {
                    alert(response.message || 'Submission failed.');
                }
            }, function(xhr, status, error) {
                alert('Error: ' + error);
            });
        }
    });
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
</script>