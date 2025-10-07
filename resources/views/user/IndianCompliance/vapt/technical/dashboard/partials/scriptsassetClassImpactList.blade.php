<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "bSort": false,
            ajax: "{{ url('user/indian-compliance/technical/asset/class/impact/report/show') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'assessment_id',
                    name: 'assessment_id'
                },
                {
                    data: 'asset_class',
                    name: 'asset_class'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data, type, row) {
                        if (data) {
                            let date = new Date(data);
                            let formattedDate = date.toISOString().split('T')[0]; // Format YYYY-MM-DD
                            return formattedDate;
                        }
                        return "";
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                },

            ]
        });
    });
</script>