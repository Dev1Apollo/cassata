<script type="text/javascript">
$(function() {
    var table = $('#Datatable').DataTable({
        processing: true,
        serverSide: true,
        "aaSorting": [
            [1, 'desc']
        ],
        ajax: "{{ url('user/package_masters') }}",
        columns: [
            // {
            //     data: 'DT_RowIndex',
            //     name: 'DT_RowIndex',
            //     orderable: false,
            //     searchable: false,
            //     sortable: false
            // },
            {
                data: 'package_name',
                name: 'package_name'
            },
            {
                data: 'countryName',
                name: 'countryName'
            },
            {
                data: 'currency_type',
                name: 'currency_type'
            },
            {
                data: 'moduleName',
                name: 'moduleName'
            },
            {
                data: 'price',
                name: 'price'
            },
            {
                data: 'tax',
                name: 'tax',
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

$("#PackageMasterForm").submit(function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});

$('#country_name').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var currencyType = selectedOption.data('currency_type');
    $('#currency_type').val(currencyType || '');
});

$('#module').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var moduleName = selectedOption.data('module_name');
    $('#module_name').val(moduleName || '');
});

$(document).ready(function() {
    // Function to set module_name
    function setModuleName() {
        var selectedOption = $('#module').find('option:selected');
        var moduleName = selectedOption.data('module_name');
        $('#module_name').val(moduleName || '');
    }

    // Set on page load
    setModuleName();

    // Also set on change
    $('#module').on('change', setModuleName);
});
</script>