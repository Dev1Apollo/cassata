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