<script type="text/javascript">
var year = <?php echo $year ?? '' ?>;
$(function() {
    var table = $('#Datatable').DataTable({
        processing: true,
        serverSide: true,
        //ajax: "{{ route('user.privacy_services.compliance.ropa') }}", // Make sure route is correct
        ajax: {
            url: "{{ url('/user/privacy-services/compliance/ropa') }}",
            type: "GET",
            data: function(d) {
                d.year = year; // Ensure the correct year is sent
            }
        },
        columns: [
            // {
            //     data: 'DT_RowIndex',
            //     name: 'DT_RowIndex',
            //     orderable: false,
            //     searchable: false
            // },

            {
                data: 'record_id',
                name: 'record_id'
            },
            {
                data: 'created_at',
                name: 'created_at'
            },

            {
                data: 'date',
                name: 'date'
            },
            // {
            //     data: 'created_name',
            //     name: 'created_name'
            // },
            {
                data: 'department_name',
                name: 'department_name'
            },
            {
                data: 'assigned_user_name',
                name: 'assigned_user_name'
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
            }
        ],
        order: [
            [1, 'desc']
        ],
    });
});

$("#ropaForm").submit(function(e) {
    e.preventDefault();
    ///var buttonpressed;
    // $('[name=button_action]').click(function() {
    //     buttonpressed = $(this).val();
    // });
    var buttonpressed = $(e.originalEvent.submitter).val();

    var formdata = new FormData(this);
    formdata.append("action", buttonpressed);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$(document).ready(function() {
    // Initialize Select2 for both dropdowns
    $('#personal_data_categories').select2({
        placeholder: "Select one or more categories",
        allowClear: true
    });

    $('#personal_data_sub_categories').select2({
        placeholder: "Select one or more sub-categories",
        allowClear: true
    });

    // Handle category selection change
    $('#personal_data_categories').on('change', function() {
        // Get all selected category IDs
        var selectedCategories = $(this).select2('data');
        var categoryIds = selectedCategories.map(function(item) {
            return $(item.element).data('id'); // Get the data-id attribute
        });

        // Clear existing sub-categories
        $('#personal_data_sub_categories').empty().append(
            $('<option>', {
                value: '',
                text: 'Please Select'
            })
        ).trigger('change');

        // If no categories selected, return
        if (categoryIds.length === 0) {
            return;
        }

        // Fetch sub-categories for all selected categories
        $.ajax({
            //url: '/user/privacy-services/compliance/get-subCategories/', // Update this route to match your Laravel route
            url: '{{ route("user.privacy_services.compliance.getSubCategories") }}',
            type: 'POST',
            data: {
                category_ids: categoryIds,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Add new options
                $.each(response, function(index, subCategory) {
                    $('#personal_data_sub_categories').append(
                        $('<option>', {
                            value: subCategory.id,
                            text: subCategory.name
                        })
                    );
                });
            },
            error: function(xhr) {
                console.error('Error fetching sub-categories');
            }
        });
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const processingSelect = document.getElementById('lawful_ground_processing');
    const customContainer = document.getElementById('custom_lawful_ground_container');
    const customInput = document.getElementById('custom_lawful_ground');

    processingSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const isOtherOption = selectedOption.getAttribute('data-is-other') === 'true';

        // Toggle custom input visibility
        customContainer.style.display = isOtherOption ? 'block' : 'none';
        customInput.required = isOtherOption;

        // Reset custom input if not "Other"
        if (!isOtherOption) {
            customInput.value = '';
        }
    });

    // Initialize for edit mode
    @if(isset($ropaDetails['lawful_ground_processing']) && $ropaDetails['lawful_ground_processing'] === 'Other')
    customContainer.style.display = 'block';
    customInput.required = true;
    customInput.value = "{{ $ropaDetails['custom_lawful_ground'] ?? '' }}";
    @endif
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get elements with more specific IDs
    const purposeSelect = document.getElementById('purpose_of_processing_select');
    const otherContainer = document.getElementById('other_purpose_container');
    const otherInput = document.getElementById('other_purpose_input');

    // Check if elements exist
    if (!purposeSelect || !otherContainer || !otherInput) {
        console.error('Required elements not found!');
        return;
    }

    // Initialize based on current value
    if (purposeSelect.value === 'Other') {
        otherContainer.style.display = 'block';
    }

    // Add event listener
    purposeSelect.addEventListener('change', function() {
        if (this.value === 'Other') {
            otherContainer.style.display = 'block';
            otherInput.required = true;
        } else {
            otherContainer.style.display = 'none';
            otherInput.required = false;
            otherInput.value = '';
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const departmentSelect = document.getElementById('department_id');
    const processSelect = document.getElementById('process_id');

    departmentSelect.addEventListener('change', function() {
        const departmentId = this.value;

        // Clear existing options
        processSelect.innerHTML = '<option value="">Select Process</option>';

        if (!departmentId) return;

        // Fetch processes for selected department
        fetch(`/user/privacy-services/compliance/get-processes/${departmentId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(process => {
                    const option = document.createElement('option');
                    option.value = process.id;
                    option.textContent = process.process_name;

                    // Check if this process should be selected (for edit scenarios)
                    if (process.id == "{{ $ropaDetails['process_id'] ?? '' }}") {
                        option.selected = true;
                    }

                    processSelect.appendChild(option);
                });

                // Trigger change event if using Select2
                if ($(processSelect).hasClass('select2')) {
                    $(processSelect).trigger('change');
                }
            })
            .catch(error => console.error('Error:', error));
    });

    // Trigger change event if department is pre-selected (for edit scenarios)
    if (departmentSelect.value) {
        departmentSelect.dispatchEvent(new Event('change'));
    }
});
</script>