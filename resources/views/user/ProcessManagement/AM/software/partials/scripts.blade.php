<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('user.software.index') }}", // Make sure route is correct
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'software_name',
                    name: 'software_name'
                },
                // {
                //     data: 'description',
                //     name: 'description'
                // },
                // {
                //     data: 'website',
                //     name: 'website'
                // },
                {
                    data: 'quantity',
                    name: 'quantity'
                },
                {
                    data: 'vendor',
                    name: 'vendor'
                },
                {
                    data: 'purchase_date',
                    name: 'purchase_date'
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

    $("#SoftwareForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>