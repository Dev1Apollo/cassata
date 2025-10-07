<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('user.am.index') }}", // Make sure route is correct
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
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
                {
                    data: 'make',
                    name: 'make'
                },
                {
                    data: 'model',
                    name: 'model'
                },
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
            order: [
                [1, 'desc']
            ],
        });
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
</script>