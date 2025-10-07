<script type="text/javascript">
$(function() {
    var table = $('#Datatable').DataTable({
        processing: true,
        serverSide: true,
        "aaSorting": [
            [1, 'desc']
        ],
        ajax: "{{ url('user/users') }}",
        columns: [
            // {
            //     data: 'DT_RowIndex',
            //     name: 'DT_RowIndex',
            //     orderable: false,
            //     searchable: false,
            //     sortable: false
            // },
            {
                data: 'emp_id',
                name: 'emp_id'
            },
            // {
            //     data: 'created_at',
            //     name: 'created_at'
            // },

            {
                data: 'name',
                name: 'name'
            },

            {
                data: 'username',
                name: 'username'
            },
            {
                data: 'email',
                name: 'email'
            },
            {
                data: 'department_name',
                name: 'departments.name'
            },
            {
                data: 'group_name',
                name: 'groups.name'
            },
            {
                data: 'user_roles',
                name: 'user_roles',
                orderable: false
            },
            {
                data: 'status',
                name: 'status',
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

$("#UserForm").submit(function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#ImportUserForm").submit(function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#UserProfileUpdateForm").submit(function(e) {
    var ajaxUrl = "{{ route('user.updateprofile') }}";
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#UserPasswordUpdateForm").submit(function(e) {
    var ajaxUrl = "{{ route('user.changePassword') }}";
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#UserChangePasswordUpdateForm").submit(function(e) {
    var ajaxUrl = "{{ route('user.userUpdatePassword') }}";
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#UserUpdateProfilePhotoForm").submit(function(e) {
    var ajaxUrl = "{{ route('user.userUpdateProfilePhoto') }}";
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});


$('#profilePhoto').on('change', function() {
    // Get the selected file
    var file = this.files[0];
    if (!file) return;

    // Validate file type and size
    var allowedExtensions = ['jpeg', 'jpg', 'png', 'gif'];
    var fileExtension = file.name.split('.').pop().toLowerCase();
    var maxSize = 2 * 1024 * 1024; // 2 MB

    if (!allowedExtensions.includes(fileExtension)) {
        $('#uploadStatus').css('color', 'red').text('Only image files (jpeg, jpg, png, gif) are allowed.');
        return;
    }

    if (file.size > maxSize) {
        $('#uploadStatus').css('color', 'red').text('File size must not exceed 2 MB.');
        return;
    }

    // Create a FormData object
    var formData = new FormData();
    formData.append('file', file);
    formData.append('_token', $('input[name="_token"]').val()); // Add CSRF token

    // Clear previous status
    $('#uploadStatus').text('');

    // Send the file via AJAX
    $.ajax({
        url: '{{ route("user.updateProfilePhoto") }}', // Update this with your route URL
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $('#uploadStatus').css('color', 'blue').text('Uploading...');
        },
        success: function(response) {
            $('#uploadStatus').css('color', 'green').text('Profile photo uploaded successfully!');
            window.location.href = "";
        },
        error: function(xhr, status, error) {
            $('#uploadStatus').css('color', 'red').text(
                'Failed to upload profile photo. Please try again.');
        }
    });
});

$(document).ready(function() {
    // Initialize Select2 with proper settings
    $('#roles').select2({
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