<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
	var year = <?php echo $year ?? '' ?>;
	$(function() {
		var table = $('#Datatable').DataTable({
			processing: true,
			serverSide: true,
			"aaSorting": [
				[1, 'desc']
			],
			//ajax: "{{ url('user/privacy-services/compliance/dsar') }}",
			ajax: {
				url: "{{ url('/user/privacy-services/compliance/dsar') }}",
				type: "GET",
				data: function(d) {
					d.year = year; // Ensure the correct year is sent
				}
			},
			columns: [
				// {
				// 	data: 'DT_RowIndex',
				// 	name: 'DT_RowIndex',
				// 	orderable: false,
				// 	searchable: false,
				// 	sortable: false
				// },
				{
					data: 'reference_no',
					name: 'reference_no'
				},
				{
					data: 'created_at',
					name: 'created_at'
				},
				{
					data: 'date_received',
					name: 'date_received'
				},

				{
					data: 'department_name',
					name: 'departments.name'
				},
				{
					data: 'assigned_user_name',
					name: 'users.name'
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

	// $("#DsarForm").submit(function(e){
	//     e.preventDefault();
	//     var formdata = new FormData(this);
	//     ajaxFormRequest(ajaxUrl,'POST',formdata);
	// });
	$(function() {
		var buttonpressed;

		// Capture button value on click
		$('[name=button_action]').click(function() {
			buttonpressed = $(this).val();
		});
		$('#baselineButton').click(function(e) {
			e.preventDefault(); // Prevent default form submission

			// Validate the form
			const form = $('#DsarForm')[0]; // Get the form element
			if (!form.checkValidity()) {
				// If the form is invalid, trigger the browser's validation UI
				form.reportValidity();
				return;
			}

			// If the form is valid, proceed with SweetAlert confirmation
			Swal.fire({
				title: 'Are you sure?',
				text: 'Finalized for the year, not editable and visible to all users.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes, finalize it!'
			}).then((result) => {
				if (result.isConfirmed) {
					buttonpressed = 'Baseline';
					$('#DsarForm').submit();
				}
			});
		});

		// Submit the form via AJAX
		$('#DsarForm').submit(function(e) {
			e.preventDefault();
			var formdata = new FormData(this);
			formdata.append("action", buttonpressed);
			ajaxFormRequest(ajaxUrl, 'POST', formdata);
		});
	});
</script>