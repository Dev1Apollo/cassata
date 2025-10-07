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
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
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
    const subjectSelect = document.getElementById('category_of_data_subject_select');
    const otherSubjectContainer = document.getElementById('other_subject_container');
    const otherSubjectInput = document.getElementById('other_subject_input');

    if (!subjectSelect || !otherSubjectContainer || !otherSubjectInput) {
        console.error('Required elements not found!');
        return;
    }

    // Initial check
    if (subjectSelect.value === 'Other') {
        otherSubjectContainer.style.display = 'block';
    }

    // Add change event listener
    subjectSelect.addEventListener('change', function() {
        if (this.value === 'Other') {
            otherSubjectContainer.style.display = 'block';
            otherSubjectInput.required = true;
        } else {
            otherSubjectContainer.style.display = 'none';
            otherSubjectInput.required = false;
            otherSubjectInput.value = '';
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
<script>
// document.addEventListener('DOMContentLoaded', function() {
//     const parentSelect = document.getElementById('personal_data_categories');
//     const subSelect = document.getElementById('personal_data_sub_categories');

//     // Store original options for sub-categories (for edit scenarios)
//     const originalSubOptions = subSelect.innerHTML;

//     parentSelect.addEventListener('change', function() {
//         const selectedOption = this.options[this.selectedIndex];
//         const parentId = selectedOption.getAttribute('data-id') || '';

//         // Reset sub-categories dropdown
//         subSelect.innerHTML = originalSubOptions;

//         if (!parentId) return;

//         // Show loading state
//         const loadingOption = document.createElement('option');
//         loadingOption.value = '';
//         loadingOption.textContent = 'Loading sub-categories...';
//         loadingOption.disabled = true;
//         subSelect.innerHTML = '';
//         subSelect.appendChild(loadingOption);

//         // Fetch sub-categories
//         fetch(`/user/privacy-services/compliance/get-subCategories/${parentId}`)
//             .then(response => {
//                 if (!response.ok) throw new Error('Network response was not ok');
//                 return response.json();
//             })
//             .then(data => {
//                 subSelect.innerHTML = '<option value="">Please Select</option>';

//                 data.forEach(category => {
//                     const option = document.createElement('option');
//                     option.value = category.name;
//                     option.textContent = category.name;

//                     // Check if this should be selected (for edit scenarios)
//                     if ("{{ $ropaDetails['personal_data_sub_categories'] ?? '' }}" ===
//                         category.name) {
//                         option.selected = true;
//                     }

//                     subSelect.appendChild(option);
//                 });
//             })
//             .catch(error => {
//                 console.error('Error:', error);
//                 subSelect.innerHTML = '<option value="">Error loading sub-categories</option>';
//             });
//     });

//     // Initialize with parent category if editing
//     @if(isset($ropaDetails['personal_data_categories']))
//     // Trigger change to load sub-categories
//     const event = new Event('change');
//     parentSelect.dispatchEvent(event);

//     // After a delay, set the sub-category value
//     setTimeout(() => {
//         subSelect.value = "{{ $ropaDetails['personal_data_sub_categories'] ?? '' }}";
//     }, 500);
//     @endif
// });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const parentSelect = document.getElementById('personal_data_categories');
    const subSelect = document.getElementById('personal_data_sub_categories');
    const customCategoryContainer = document.getElementById('custom_category_container');
    const customSubcategoryContainer = document.getElementById('custom_subcategory_container');
    const customCategoryInput = document.getElementById('custom_personal_data_category');
    const customSubcategoryInput = document.getElementById('custom_personal_data_subcategory');

    // Handle parent category change
    parentSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const isOtherCategory = selectedOption.textContent.trim() === 'Other';
        const parentId = selectedOption.getAttribute('data-id') || '';

        // Toggle custom category input
        customCategoryContainer.style.display = isOtherCategory ? 'block' : 'none';
        customCategoryInput.required = isOtherCategory;
        // Reset custom category value if not "Other"
        if (!isOtherCategory) {
            customCategoryInput.value = '';
        }

        // Reset sub-category dropdown and hide its custom input
        subSelect.innerHTML = '<option value="">Please Select</option>';
        subSelect.required = !isOtherCategory; // Only require if not "Other"
        customSubcategoryContainer.style.display = 'none';
        customSubcategoryInput.required = false;
        customSubcategoryInput.value = '';

        // If "Other" is selected, show sub-category input immediately
        if (isOtherCategory) {
            subSelect.innerHTML = '<option value="">Please Select</option>' +
                '<option value="Other">Other</option>';
            subSelect.required = false;
        }
        // Load sub-categories if not "Other" and has parent ID
        else if (parentId) {
            loadSubCategories(parentId);
        }
    });

    // Handle sub-category change
    subSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const isOtherSubcategory = selectedOption.textContent === 'Other';

        // Toggle custom sub-category input
        customSubcategoryContainer.style.display = isOtherSubcategory ? 'block' : 'none';
        customSubcategoryInput.required = isOtherSubcategory;

        // Reset custom sub-category value if not "Other"
        if (!isOtherSubcategory) {
            customSubcategoryInput.value = '';
        }
    });

    // Function to load sub-categories
    function loadSubCategories(parentId) {
        // Show loading state
        const loadingOption = document.createElement('option');
        loadingOption.value = '';
        loadingOption.textContent = 'Loading sub-categories...';
        loadingOption.disabled = true;
        subSelect.innerHTML = '';
        subSelect.appendChild(loadingOption);

        fetch(`/user/privacy-services/compliance/get-subCategories/${parentId}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                subSelect.innerHTML = '<option value="">Please Select</option>';

                data.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.name;
                    option.textContent = category.name;
                    subSelect.appendChild(option);
                });

                // Add "Other" option to sub-categories
                const otherOption = document.createElement('option');
                otherOption.value = 'Other';
                otherOption.textContent = 'Other';
                subSelect.appendChild(otherOption);

                // Set selected value if editing
                @if(isset($ropaDetails['personal_data_sub_categories']))
                subSelect.value = "{{ $ropaDetails['personal_data_sub_categories'] }}";
                if (subSelect.value === 'Other') {
                    customSubcategoryContainer.style.display = 'block';
                    customSubcategoryInput.required = true;
                }
                @endif

            })
            .catch(error => {
                console.error('Error:', error);
                subSelect.innerHTML = '<option value="">Error loading sub-categories</option>';
            });
    }

    // Initialize for edit mode
    @if(isset($ropaDetails['personal_data_categories']))
    if ("{{ $ropaDetails['personal_data_categories'] }}" === 'Other') {
        customCategoryContainer.style.display = 'block';
        customCategoryInput.required = true;
        customCategoryInput.value = "{{ $ropaDetails['custom_personal_data_category'] ?? '' }}";
        // Set up sub-category for "Other" parent
        subSelect.innerHTML = '<option value="">Please Select</option>' +
            '<option value="Other" @if(isset($ropaDetails['
        personal_data_sub_categories ']) && $ropaDetails['
        personal_data_sub_categories '] === "Other") selected @endif>Other</option>';
        subSelect.required = false;

        @if(isset($ropaDetails['personal_data_sub_categories']) && $ropaDetails[
            'personal_data_sub_categories'] === "Other")
        customSubcategoryContainer.style.display = 'block';
        customSubcategoryInput.required = true;
        customSubcategoryInput.value = "{{ $ropaDetails['custom_personal_data_subcategory'] ?? '' }}";
        @endif
    } else {
        parentSelect.dispatchEvent(new Event('change'));
    }
    @endif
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