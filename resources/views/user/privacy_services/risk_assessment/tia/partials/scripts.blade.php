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
                url: "{{ url('/user/privacy-services/risk-assessment/tia') }}",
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
                    data: 'reference_number',
                    name: 'reference_number'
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
            autoWidth: false,
            orderCellsTop: true,
        };
        let table = $('#Datatable').DataTable(dtOverrideGlobals);

    });

    // $(function() {
    //     var table = $('#Datatable').DataTable({
    //         processing: true,
    //         serverSide: true,
    //         ajax: "{{ route('user.risk_assessment.tia') }}", // Make sure route is correct
    //         columns: [{
    //                 data: 'DT_RowIndex',
    //                 name: 'DT_RowIndex',
    //                 orderable: false,
    //                 searchable: false
    //             },
    //             {
    //                 data: 'created_at',
    //                 name: 'created_at'
    //             },
    //             {
    //                 data: 'reference_number',
    //                 name: 'reference_number'
    //             },
    //             {
    //                 data: 'date',
    //                 name: 'date'
    //             },
    //             // {
    //             //     data: 'created_name',
    //             //     name: 'created_name'
    //             // },
    //             {
    //                 data: 'department_name',
    //                 name: 'department_name'
    //             },
    //             {
    //                 data: 'assigned_user_name',
    //                 name: 'assigned_user_name'
    //             },
    //             {
    //                 data: 'status',
    //                 name: 'status'
    //             },

    //             {
    //                 data: 'actions',
    //                 name: 'actions',
    //                 orderable: false,
    //                 searchable: false
    //             }
    //         ],
    //         order: [
    //             [1, 'desc']
    //         ],
    //     });
    // });

    $("#TiaForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>