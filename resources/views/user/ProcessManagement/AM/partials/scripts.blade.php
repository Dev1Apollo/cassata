<script type="text/javascript">
$(function() {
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
            url: "{{ url('user/process-management/am') }}",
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
            //     searchable: false
            // },
            {
                data: 'asset_id',
                name: 'asset_id'
            },
            {
                data: 'asset_class',
                name: 'asset_class'
            },
            {
                data: 'asset_category',
                name: 'asset_category'
            },
            {
                data: 'asset_name',
                name: 'asset_name'
            },
            // {
            //     data: 'make',
            //     name: 'make'
            // },
            // {
            //     data: 'model',
            //     name: 'model'
            // },
            {
                data: 'quantity',
                name: 'quantity'
            },
            {
                data: 'criticality',
                name: 'criticality'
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
        autoWidth: false,
        orderCellsTop: true,
    };
    let table = $('#Datatable').DataTable(dtOverrideGlobals);

});

$("#assetManagementForm").submit(function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$("#assetManagementImportForm").submit(function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

document.getElementById('excelFile').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const allowedExtensions = ['xlsx', 'xls'];
        const fileExtension = file.name.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
            alert('Only Excel files (.xlsx, .xls) are allowed.');
            event.target.value = ''; // Clear the file input
        }
    }
});

$(document).ready(function() {
    // Initialize Select2 with proper settings
    $('#document_id').select2({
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
</script>
<script>
// Get today's date in YYYY-MM-DD format
const today = new Date().toISOString().split('T')[0];
// Set max attribute to today
document.getElementById('purchase_date').setAttribute('max', today);
</script>
<script>
// document.getElementById("purchase_date").addEventListener("input", function() {
//     // alert("Hi");
//     let inputDate = this.value; // Get the entered date
//     let year = new Date(inputDate).getFullYear(); // Extract the year

//     if (year > 9999) { // Prevent years longer than 4 digits
//         alert("Please enter a valid date with a 4-digit year.");
//         this.value = ""; // Clear the incorrect value
//     }
// });

document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('.ratingColorSelect');

    selects.forEach(select => {
        const applyColor = () => {
            const selectedOption = select.options[select.selectedIndex];
            const color = selectedOption.getAttribute('data-color') || '#ffffff';
            select.style.backgroundColor = color;

            // Optional: adjust text color for readability
            const hexToLuminance = hex => {
                const c = hex.replace('#', '');
                const r = parseInt(c.substring(0, 2), 16) / 255;
                const g = parseInt(c.substring(2, 4), 16) / 255;
                const b = parseInt(c.substring(4, 6), 16) / 255;
                return 0.2126 * r + 0.7152 * g + 0.0722 * b;
            };

            const luminance = hexToLuminance(color);
            select.style.color = luminance < 0.5 ? '#ffffff' : '#000000';
        };

        // Apply color on page load
        applyColor();

        // Apply color on change
        select.addEventListener('change', applyColor);
    });
});
</script>
<input type="hidden" id="all_categories" value="{{ json_encode($AssetManagements['asset_categories'] ?? []) }}">
<script>
$(document).ready(function() {
    var allCategories = JSON.parse($('#all_categories').val());

    $('#asset_class').change(function() {
        var originalCategory = '{{ $assets["asset_category"] ?? "" }}';
        var originalClassId = '{{ $selectedClassId ?? "" }}';

        var classId = $(this).find(':selected').data('id');
        var classValue = $(this).val();

        var options = '<option value="">Select Asset Category</option>';

        if (classId) {
            $.each(allCategories, function(key, category) {
                if (category.asset_class_id == classId) {
                    var selected = (originalCategory === category.value) ? 'selected' : '';
                    options += '<option value="' + category.value + '" ' + selected + '>' +
                        category.value +
                        '</option>';
                }
            });
            options += '<option value="Other"' +
                (originalCategory === 'Other' && classId == originalClassId ? 'selected' : '') +
                '>Other</option>';
        }

        $('#asset_category').html(options);
    });

    // Trigger change if there's a preselected value
    @if(!empty($assets['asset_class']))
    $('#asset_class').trigger('change');
    @endif
});


$(document).ready(function() {
    // Handle Asset Class change
    $('#asset_class').change(function() {
        var selectedValue = $(this).val();
        var selectedId = $(this).find(':selected').data('id');

        // Show/hide new asset class input
        if (selectedValue === 'Other') {
            $('#new_asset_class_container').show();
            $('#new_asset_class').prop('required', true);
        } else {
            $('#new_asset_class_container').hide();
            $('#new_asset_class').prop('required', false);
        }

        // If you want to load categories based on class (optional)
        if (selectedId && selectedId !== 'Other') {
            // AJAX call or filter categories based on class ID
            // You can implement this similar to previous examples
        }
    });

    // Handle Asset Category change
    $('#asset_category').change(function() {
        var selectedValue = $(this).val();

        // Show/hide new asset category input
        if (selectedValue === 'Other') {
            $('#new_asset_category_container').show();
            $('#new_asset_category').prop('required', true);
        } else {
            $('#new_asset_category_container').hide();
            $('#new_asset_category').prop('required', false);
        }
    });

    // Trigger change events if editing existing record with "Other" values
    @if(!empty($assets['asset_class']) && $assets['asset_class'] === 'Other')
    $('#asset_class').val('Other').trigger('change');
    $('#new_asset_class').val('{{ $assets["new_asset_class"] ?? "" }}');
    @endif

    @if(!empty($assets['asset_category']) && $assets['asset_category'] === 'Other')
    $('#asset_category').val('Other').trigger('change');
    $('#new_asset_category').val('{{ $assets["new_asset_category"] ?? "" }}');
    @endif
});
</script>