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
				url: "{{ url('/user/privacy-services/risk-assessment/pbd') }}",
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
				// 	data: 'DT_RowIndex',
				// 	name: 'DT_RowIndex',
				// 	orderable: false,
				// 	searchable: false,
				// 	sortable: false
				// },
				{
					data: 'pbd_assessment_id',
					name: 'pbd_assessment_id'
				},
				{
					data: 'created_at',
					name: 'created_at'
				},

				{
					data: 'initiated_by',
					name: 'initiated_by'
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
			],
			autoWidth: false,
			orderCellsTop: true,
		};
		let table = $('#Datatable').DataTable(dtOverrideGlobals);

	});
	/*$(function() {
		var table = $('#Datatable').DataTable({
			processing: true,
			serverSide: true,
			"aaSorting": [
				[1, 'desc']
			],
			ajax: "{{ url('user/privacy-services/risk-assessment/pbd') }}",
			columns: [{
					data: 'DT_RowIndex',
					name: 'DT_RowIndex',
					orderable: false,
					searchable: false,
					sortable: false
				},
				{
					data: 'created_at',
					name: 'created_at'
				},
				{
					data: 'pbd_assessment_id',
					name: 'pbd_assessment_id'
				},
				{
					data: 'initiated_by',
					name: 'initiated_by'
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
	});*/

	$("#PbdForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	});

	$(document).on('change', '.finalCheck', function() {
		var finalCheck = $(this).find(':selected').val();
		var initialCheck = $(this).find(':selected').data('initial_check');
		if (initialCheck === "Yes" && finalCheck === "Yes") {
			$(this).parent().parent().parent().children().find('.finalStatus').show();
			$(this).parent().parent().parent().children().find('.finalStatus').text('Status : Pass');
		} else {
			$(this).parent().parent().parent().children().find('.finalStatus').show();
			$(this).parent().parent().parent().children().find('.finalStatus').text('Status : Fail');
		}
	})

	$(document).on('click', '.ownerNotesSummary', function() {
		var modalId = $(this).data('modal_id');
		var myModal = new bootstrap.Modal(document.getElementById(modalId))
		myModal.show();
	})

	$(document).on('click', '.reviewerNotesSummary', function() {
		var modalId = $(this).data('modal_id');
		var myModal = new bootstrap.Modal(document.getElementById(modalId))
		myModal.show();
	})

	$(document).on('click', '.noteInfo', function() {
		var modalId = $(this).data('modal_id');
		var myModal = new bootstrap.Modal(document.getElementById(modalId))
		myModal.show();
	})
</script>