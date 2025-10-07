<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/dist/libs/tinymce/tinymce.min.js') }}"></script>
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
        // setup: function(editor) {
        //     editor.on('init', function(e) {
        //         editor.setContent('<p>Subtitle: </p><p>Details: </p>');
        //     });
        // },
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



// $("#MrrCircularForm").submit(function(e) {
//     e.preventDefault();
//     if ($('.addMorePeriodicReview').length) {
//         tinyMCE.triggerSave();
//     }
//     var formdata = new FormData(this);
//     ajaxFormRequest(ajaxUrl, 'POST', formdata);
// });
$(function() {
    var buttonpressed;

    // Capture button value on click
    $('[name=button_action]').click(function() {
        buttonpressed = $(this).val();
    });
    $('#baselineButton').click(function(e) {
        e.preventDefault(); // Prevent default form submission

        if ($('.addMorePeriodicReview').length) {
            tinyMCE.triggerSave();
        }
        // Validate the form
        const form = $('#MrrCircularForm')[0]; // Get the form element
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
                $('#MrrCircularForm').submit();
            }
        });
    });

    // Submit the form via AJAX
    $('#MrrCircularForm').submit(function(e) {
        e.preventDefault();
        if ($('.addMorePeriodicReview').length) {
            tinyMCE.triggerSave();
        }
        var formdata = new FormData(this);
        formdata.append("action", buttonpressed);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
});

// $(document).on('click', '.addMoreRows', function() {
//     const tableBody = $('#dynamicTable tbody');
//     // const rowCount = tableBody.find('tr').length; // Get the current number of rows
//     const rowCount = tableBody.find('tr:has(td)').length;
//     const newRow = `
//             <tr>
//                 <td>${rowCount + 1}</td>
//                 <td><input name="name[]" placeholder="Enter Name" class="form-control" /></td>
//                         <td>
//                             <label class="form-check form-check-inline">
//                                 <input type="checkbox" class="form-check-input" name="acknowledgement[]" value="" autocomplete="off">
//                             </label>
//                         </td>
//                         <td><input name="date[]" type="date" max="9999-12-31" id="meetingDate" class="form-control date-picker" placeholder="Choose date"
//                                 value="{{ date('Y-m-d') }}"
//                                 min="{{ date('Y-m-d') }}"></td>
//             </tr>
//         `;
//     tableBody.append(newRow);
// });

$(document).on('click', '.addMoreRows', function() {
    const tableBody = $('#dynamicTable tbody');
    const rowCount = tableBody.find('tr').length;

    const newRow = `
        <tr>
            <td>${rowCount + 1}</td>
            <td><input name="name[]" class="form-control" placeholder="Name"></td>
            <td>
                <label class="form-check form-check-inline">
                    <input type="checkbox" name="acknowledgement[]" class="form-check-input">
                </label>
            </td>
            <td><input type="date" name="date[]" class="form-control" value="${new Date().toISOString().split('T')[0]}"></td>
            <td><button class="btn btn-sm btn-danger removeRow">Remove</button></td>
        </tr>
    `;

    tableBody.append(newRow);
});

// Remove row + update serial numbers
$(document).on('click', '.removeRow', function() {
    $(this).closest('tr').remove();
    $('#dynamicTable tbody tr').each(function(index) {
        $(this).find('td:first').text(index + 1);
    });
});
</script>