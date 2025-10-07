<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: "{{ url('user/charters/archive-list/list') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'upload_date',
                    name: 'upload_date'
                },
                {
                    data: 'charter_name',
                    name: 'charter_name'
                },
                {
                    data: 'version',
                    name: 'version'
                },
                {
                    data: 'current_status',
                    name: 'current_status'
                },
                {
                    data: 'effective_on',
                    name: 'effective_on',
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

    $(document).on('click', '.unarchive-charter', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');

        Swal.fire({
            title: 'Are you sure?',
            text: "This charter will be restored from archive!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restored it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
</script>