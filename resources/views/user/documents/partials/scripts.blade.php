<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
$(function() {
    var table = $('#Datatable').DataTable({
        processing: true,
        serverSide: true,
        "aaSorting": [
            [1, 'desc']
        ],
        ajax: "{{ url('user/documents') }}",
        columns: [
            // {
            // 	data: 'DT_RowIndex',
            // 	name: 'DT_RowIndex',
            // 	orderable: false,
            // 	searchable: false,
            // 	sortable: false
            // },
            {
                data: 'document_id',
                name: 'document_id'
            },
            {
                data: 'upload_date',
                name: 'upload_date',
                render: function(data, type, row) {
                    if (!data) return '';
                    const date = new Date(data);
                    const day = String(date.getDate()).padStart(2, '0');
                    const month = String(date.getMonth() + 1).padStart(2,
                        '0'); // Months are zero-based
                    const year = date.getFullYear();
                    return `${day}-${month}-${year}`;
                }
            },
            {
                data: 'document_name',
                name: 'document_name'
            },
            {
                data: 'version',
                name: 'version'
            },
            {
                data: 'current_status',
                name: 'current_status'
            },
            {
                data: 'effective_on',
                name: 'effective_on',
                orderable: false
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

var user = "<?php echo auth()->user()->id; ?>";
$(document).ready(function() {
    $(document).on('change', '[name=owner]', function() {
        var owner = $(this).val();
        var ownerDepartment = $(this).find(':selected').data('owner_department');
        var hod = $(this).find(':selected').data('hod');
        if (ownerDepartment === '') {
            $('#OwnerDept').html('<span style="color:red;">Owner Department not found</span>');
        } else {
            $('#OwnerDept').html(ownerDepartment);
        }
        if (hod === '') {
            $('#HOD').html('<span style="color:red;">No HOD found</span>');
        } else {
            $('#HOD').html(hod);
        }
        if (owner != user) {
            $('#ReviewerDiv').hide();
        } else {
            $('#ReviewerDiv').show();
        }
    });

    $(document).on('change', '[name=previous_version]', function() {
        var previousVersion = $(this).val();
        if (previousVersion == "Yes") {
            $('#PreviousVersionTable').parent().show();
        } else {
            $('#PreviousVersionTable').parent().hide();
        }
    })

    $(document).on('click', '#addNewPreviousVersion', function() {
        var clone = $("#PreviousVersionTable tr:last").clone().find('input').val('').end().insertAfter(
            "#PreviousVersionTable tr:last");
    })

    $(document).on('click', '.removeVersionRow', function() {
        var rowCount = $('#PreviousVersionTable tr').length - 1;
        if (rowCount == 1) {
            alert(
                'You can not clear this version right now because one version must be present in this document'
            );
        } else {
            $(this).closest('tr').remove();
        }
    });
})


document.addEventListener("DOMContentLoaded", function() {
    let options = {
        selector: '#tinymce-mytextarea',
        height: 300,
        plugins: 'image code | lists',
        toolbar: 'undo redo | link image | code | numlist bullist',
        file_picker_types: 'image',
        automatic_uploads: true,
        file_picker_types: 'image',
        branding: false,
        statusbar: false,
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
})

$("#DocumentForm").submit(function(e) {
    e.preventDefault();
    if ($('[name=document_description]').length) {
        tinyMCE.triggerSave();
        var content = $("textarea[name=document_description]").val();
        var formdata = new FormData(this);
        formdata.append("document_description", content);
    } else {
        var formdata = new FormData(this);
    }
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$(document).ready(function() {
    // Initialize Select2 with proper settings
    $('#applicable_departments, #applicable_groups, #applicable_users').select2({
        placeholder: 'Please Select', // Placeholder text
        allowClear: true, // Allow clearing the selection
        width: '100%', // Ensure full width
        theme: 'classic', // Optional theme
        closeOnSelect: false // Keeps dropdown open after selection
    });
    $('.select2-selection__rendered .select2-search__field').css('width', '100%');
    // Ensure preselected values are properly set
    $('#applicable_departments, #applicable_groups, #applicable_users').each(function() {
        if ($(this).find("option[selected]").length > 0) {
            $(this).trigger('change'); // Refresh Select2 to recognize selected values
        }
    });
});

$(document).on('click', '.archive-document', function(e) {
    e.preventDefault();
    let url = $(this).attr('href');

    Swal.fire({
        title: 'Are you sure?',
        text: "This document will be archived!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, archive it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
});

$(document).on('click', '.retire-document', function(e) {
    e.preventDefault();
    let url = $(this).attr('href');

    Swal.fire({
        title: 'Are you sure?',
        text: "This document will be retire!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, restored it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
});
</script>
<script>
// $(document).ready(function() {
$('#file').on('change', function(event) {
    var fileInput = $('input[name="file"]');
    var file = fileInput[0].files[0];
    var errorMessage = $('#error-message');
    errorMessage.empty(); // Clear any previous error messages

    var creationType = $('select[name="creation_type"]').val(); // Assuming creation_type is a select dropdown

    // Check if creation_type is 'upload' and make the file input required
    if (creationType === 'upload' && (!file || file.size === 0)) {
        errorMessage.text('Please attach the document');
        event.preventDefault(); // Prevent form submission
        $('#file').val('');
        return;
    }

    // Check file type and size if the file is selected
    if (file) {
        var allowedTypes = ['application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/pdf',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
        ];
        var maxSize = 2 * 1024 * 1024; // 2MB in bytes

        if (!allowedTypes.includes(file.type)) {
            errorMessage.text('Document must be one of the following types: doc, docx, pdf, pptx.');
            event.preventDefault(); // Prevent form submission
            $('#file').val('');
            return;
        }

        if (file.size > maxSize) {
            errorMessage.text('Document must not be greater than 2 MB.');
            event.preventDefault(); // Prevent form submission
            $('#file').val('');
            return;
        }
    }

    // If no errors, allow the form to be submitted
});
// });

/*$(document).ready(function() {
    // Initialize select2
    $('#applicable_users').select2({
        placeholder: "Select users",
        allowClear: true
    });

    // Select all functionality
    $('.select-all').click(function() {
        $('#applicable_users option').prop('selected', true);
        $('#applicable_users').trigger('change');
        updateSelectedLabel();
    });

    // Deselect all functionality
    $('.deselect-all').click(function() {
        $('#applicable_users option').prop('selected', false);
        $('#applicable_users').trigger('change');
        updateSelectedLabel();
    });

    // Update label when selection changes
    $('#applicable_users').on('change', function() {
        updateSelectedLabel();
    });

    // Function to update the display label
    function updateSelectedLabel() {
        var selectedOptions = $('#applicable_users').select2('data');
        var totalOptions = $('#applicable_users option').length;

        if (selectedOptions.length === totalOptions) {
            // If all are selected, show "All Users"
            $('#applicable_users').next('.select2-container')
                .find('.select2-selection__rendered')
                .attr('title', 'All Users')
                .text('All Users');
        } else {
            // Otherwise show normal selection
            $('#applicable_users').select2({
                templateSelection: function(data) {
                    if (data.selected) {
                        return data.text;
                    }
                    return data.text;
                }
            });
        }
    }

    // Initialize label on page load
    updateSelectedLabel();
});*/


$(document).ready(function() {
    // Initialize select2 with custom display
    $('#applicable_users').select2({
        placeholder: "Select users",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#applicable_users').parent(),
        templateSelection: function(data, container) {
            // When all options are selected
            if ($('#applicable_users option:selected').length === $('#applicable_users option')
                .length) {
                // Create a custom "All Users" pill
                var $all = $('<li class="select2-selection__choice" title="All Users">' +
                    '<span class="select2-selection__choice__remove" role="presentation">×</span>' +
                    'All Users</li>');
                return $all;
            }
            // Default display for individual selections
            return data.text;
        },
        escapeMarkup: function(markup) {
            return markup; // Don't escape HTML in our template
        }
    });

    // Select all functionality
    $('.select-all').click(function() {
        $('#applicable_users option').prop('selected', true);
        $('#applicable_users').trigger('change');
    });

    // Deselect all functionality
    $('.deselect-all').click(function() {
        $('#applicable_users option').prop('selected', false);
        $('#applicable_users').trigger('change');
    });

    // Handle the display when selection changes
    $('#applicable_users').on('change', function() {
        var select2Container = $(this).next('.select2-container');
        var selectionContainer = select2Container.find('.select2-selection--multiple');

        // Clear any existing "All Users" pill
        selectionContainer.find('.select2-selection__choice[title="All Users"]').remove();

        if ($(this).val() && $(this).val().length === $(this).find('option').length) {
            // Add the "All Users" pill
            selectionContainer.find('.select2-selection__rendered')
                .prepend('<li class="select2-selection__choice" title="All Users">' +
                    '<span class="select2-selection__choice__remove" role="presentation">×</span>' +
                    'All Users</li>');

            // Hide all other pills (since "All Users" implies all are selected)
            selectionContainer.find('.select2-selection__choice:not([title="All Users"])').hide();
        } else {
            // Show all individual pills
            selectionContainer.find('.select2-selection__choice').show();
        }
    });

    // Initialize display if all are selected on page load
    if ($('#applicable_users option:selected').length === $('#applicable_users option').length) {
        $('#applicable_users').trigger('change');
    }
});
</script>