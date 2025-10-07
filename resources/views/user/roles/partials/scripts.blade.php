<script type="text/javascript">
	$(function() {
		var table = $('#Datatable').DataTable({
			processing: true,
			serverSide: true,
			"aaSorting": [
				[1, 'desc']
			],
			ajax: "{{ url('user/roles') }}",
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
					data: 'nice_name',
					name: 'nice_name'
				},
				{
					data: 'roles_permissions',
					name: 'roles_permissions',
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

	$("#RoleForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	});

	$(document).ready(function() {
		// Initialize Select2 with proper settings
		$('.select2').select2({
			placeholder: 'Please Select', // Placeholder text
			allowClear: true, // Allow clearing the selection
			width: '100%', // Ensure full width
			theme: 'classic', // Optional theme
			closeOnSelect: false // Keeps dropdown open after selection
		});
		$('.select2-search__field').css('width', '100%');
		// Ensure preselected values are properly set
		$('.select2').each(function() {
			if ($(this).find("option[selected]").length > 0) {
				$(this).trigger('change'); // Refresh Select2 to recognize selected values
			}
		});
	});
</script>