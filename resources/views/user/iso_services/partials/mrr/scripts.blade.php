<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
function tinyMce() {
    let options = {
        selector: '.tinymce-mytextarea',
        height: 300,
        plugins: 'image code | lists',
        toolbar: 'undo redo | link image | code | numlist bullist',
        save_enablewhendirty: true,
        file_picker_types: 'image',
        automatic_uploads: true,
        file_picker_types: 'image',
        branding: false,
        statusbar: false,
        setup: function(editor) {
            editor.on('init', function(e) {
                editor.setContent('<p>Subtitle: </p><p>Details: </p>');
            });
        },
        file_picker_callback: (cb, value, meta) => {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    const id = 'blobid' + (new Date()).getTime();
                    const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                    const base64 = reader.result.split(',')[1];
                    const blobInfo = blobCache.create(id, file, base64);
                    blobCache.add(blobInfo);
                    cb(blobInfo.blobUri(), {
                        title: file.name
                    });
                });
                reader.readAsDataURL(file);
            });
            input.click();
        }
    }
    if (localStorage.getItem("tablerTheme") === 'dark') {
        options.skin = 'oxide-dark';
        options.content_css = 'dark';
    }
    tinyMCE.init(options);

}

document.addEventListener("DOMContentLoaded", function() {
    tinyMce();
});


if (typeof dataTableUrl !== 'undefined') {
    let dtOverrideGlobals = {
        processing: true,
        serverSide: true,
        "scrollX": true,
        "dom": 'lrtip',
        "aaSorting": [
            [2, 'desc']
        ],
        ajax: dataTableUrl,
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
                data: 'iso_mrr_id',
                name: 'iso_mrr_id'
            },
            {
                data: 'mrr_type',
                name: 'iso_mrrs.mrr_type'
            },
            {
                data: 'mrr_date',
                name: 'iso_mrrs.mrr_date',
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
                data: 'mode_of_meeting',
                name: 'iso_mrrs.mode_of_meeting'
            },
            /*{data: 'internal_audit', name: 'iso_mrrs.internal_audit'},
            {data: 'compliance', name: 'iso_mrrs.compliance'},*/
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
}

// $(document).on('click', '.addMorePeriodicReview', function() {
//     $('#PeriodicReviewSpan').append(
//         '<br><textarea rows="5" name="periodic_review[]" class="form-control tinymce-mytextarea"></textarea>'
//         );
//     tinyMce();
// })

// $("#MrrForm").submit(function(e) {
//     e.preventDefault();
//     if ($('.addMorePeriodicReview').length) {
//         tinyMCE.triggerSave();
//     }
//     var formdata = new FormData(this);
//     ajaxFormRequest(ajaxUrl, 'POST', formdata);
// });
// $(function() {
//     var buttonpressed;

//     // Capture button value on click
//     $('[name=button_action]').click(function() {
//         buttonpressed = $(this).val();
//     });
//     $('#baselineButton').click(function(e) {
//         e.preventDefault(); // Prevent default form submission

//         if ($('.addMorePeriodicReview').length) {
//             tinyMCE.triggerSave();
//         }
//         // Validate the form
//         const form = $('#MrrForm')[0]; // Get the form element
//         if (!form.checkValidity()) {
//             // If the form is invalid, trigger the browser's validation UI
//             form.reportValidity();
//             return;
//         }

//         // If the form is valid, proceed with SweetAlert confirmation
//         Swal.fire({
//             title: 'Are you sure?',
//             text: 'Finalized for the year, not editable and visible to all users.',
//             icon: 'warning',
//             showCancelButton: true,
//             confirmButtonColor: '#3085d6',
//             cancelButtonColor: '#d33',
//             confirmButtonText: 'Yes, finalize it!'
//         }).then((result) => {
//             if (result.isConfirmed) {
//                 buttonpressed = 'Baseline';
//                 $('#MrrForm').submit();
//             }
//         });
//     });

//     // Submit the form via AJAX
//     $('#MrrForm').submit(function(e) {
//         e.preventDefault();
//         if ($('.addMorePeriodicReview').length) {
//             tinyMCE.triggerSave();
//         }
//         var formdata = new FormData(this);
//         formdata.append("action", buttonpressed);
//         ajaxFormRequest(ajaxUrl, 'POST', formdata);
//     });
// });

$(document).on('click', '.addMorePeriodicReview', function() {
    // Create a container div for the new textarea and remove button
    var newReview = $('<div class="periodic-review-item mb-3"></div>');

    // Add the textarea
    newReview.append(
        '<textarea rows="5" name="periodic_review[]" class="form-control tinymce-mytextarea mb-2"></textarea>'
    );

    // Add the remove button
    newReview.append(
        '<button type="button" class="btn btn-sm btn-danger removePeriodicReview">Remove</button>');

    // Add the new review to the container
    $('#PeriodicReviewSpan').append(newReview);

    // Initialize TinyMCE for the new textarea
    tinyMce();
});

// Add event handler for remove buttons
$(document).on('click', '.removePeriodicReview', function() {
    // Remove the entire review item (textarea + button)
    $(this).closest('.periodic-review-item').remove();
});

// Modify your form submission to handle TinyMCE content
$("#MrrForm").submit(function(e) {
    e.preventDefault();
    if ($('.addMorePeriodicReview').length) {
        tinyMCE.triggerSave();
    }
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$(function() {
    var buttonpressed;

    $('[name=button_action]').click(function() {
        buttonpressed = $(this).val();
    });

    $('#baselineButton').click(function(e) {
        e.preventDefault();

        if ($('.addMorePeriodicReview').length) {
            tinyMCE.triggerSave();
        }

        const form = $('#MrrForm')[0];
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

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
                $('#MrrForm').submit();
            }
        });
    });

    $('#MrrForm').submit(function(e) {
        e.preventDefault();
        if ($('.addMorePeriodicReview').length) {
            tinyMCE.triggerSave();
        }
        var formdata = new FormData(this);
        formdata.append("action", buttonpressed);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
});

$(document).ready(function() {
    // Initialize Select2 with proper settings
    $('#cc, #to').select2({
        placeholder: 'Please Select', // Placeholder text
        allowClear: true, // Allow clearing the selection
        width: '100%', // Ensure full width
        theme: 'classic', // Optional theme
        closeOnSelect: false // Keeps dropdown open after selection
    });
    $('.select2-search__field').css('width', '100%');
    // Ensure preselected values are properly set
    $('.select2').each(function() {
        if ($(this).find("option[selected]").length > 0) {
            $(this).trigger('change'); // Refresh Select2 to recognize selected values
        }
    });
});
</script>