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
            url: "{{ url('user/process-management/im/record-incident') }}",
            type: "GET",
            data: function(d) {
                d.year = year; // Ensure the correct year is sent
            }
        },
        "columnDefs": [{
            "className": "dt-center",
            "targets": "_all"
        }],
        columns: [{
                data: 'incident_id',
                name: 'incident_id'
            },
            {
                data: 'ticket_number',
                name: 'ticket_number'
            },
            {
                data: 'assigned_to_user',
                name: 'assignedToUser.name'
            },
            {
                data: 'reported_datetime',
                name: 'reported_datetime'
            },
            {
                data: 'personal_data_involved',
                name: 'personal_data_involved'
            },
            {
                data: 'breach_status',
                name: 'breach_status'
            },
            {
                data: 'resolution_datetime',
                name: 'resolution_datetime'
            },
            {
                data: 'resolved_by_user',
                name: 'resolvedByUser.name'
            },
            {
                data: 'closure_datetime',
                name: 'closure_datetime'
            },
            {
                data: 'closed_by_user',
                name: 'closedByUser.name'
            },
            // {
            //     data: 'document_count',
            //     name: 'document_count',
            //     render: function(data) {
            //         return data > 0 ? data : 'None';
            //     }
            // },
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

$("#incidentForm").submit(function(e) {
    e.preventDefault();
    var ajaxUrl = '{{ route("user.process_management.im.store") }}';

    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});


$("#HighLevelProcessForm").submit(function(e) {
    e.preventDefault();
    var ajaxUrl = '{{ route("user.process_management.im.highlevelprocessStore") }}';

    var formdata = new FormData(this);
    ajaxFormRequest(ajaxUrl, 'POST', formdata);
});


$('#data_involved').change(function() {
    if ($(this).val() === 'Yes') {
        $('#personal_data_involved').prop('disabled', false).prop('required', true);
    } else {
        $('#personal_data_involved').prop('disabled', true).prop('required', false).val('');
    }
});

// Enable/disable productivity impact details
$('#productivity_impact').change(function() {
    if ($(this).val() === 'Yes') {
        $('#productivity_impact_details').prop('disabled', false).prop('required', true);
    } else {
        $('#productivity_impact_details').prop('disabled', true).prop('required', false).val('');
    }
});
</script>