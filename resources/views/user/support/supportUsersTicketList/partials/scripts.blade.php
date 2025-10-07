<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: "{{ url('user/ticket/user-tikect-list') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'ticket_id',
                    name: 'ticket_id'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'ticket_user.name',
                    name: 'ticket_user.name'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'type',
                    name: 'type'
                },
                {
                    data: 'priority',
                    name: 'priority'
                },
                {
                    data: 'expected_time',
                    name: 'expected_time'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'description',
                    name: 'description'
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
                },
            ]
        });
    });
</script>