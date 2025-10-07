<script type="text/javascript">
	$(function() {
		var table = $('#Datatable').DataTable({
			processing: true,
			serverSide: true,
			"aaSorting": [
				[1, 'desc']
			],
			ajax: "{{ url('user/groups') }}",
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
					data: 'group_type',
					name: 'group_type'
				},
				{
					data: 'name',
					name: 'name'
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

	$("#GroupForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	});

	$(document).ready(function() {
		// Initialize Select2 with correct placeholder handling
		$('.select2').select2({
			placeholder: 'Please Select', // Proper placeholder text
			allowClear: true, // Allow clearing the selection
			width: '100%', // Ensure full width
			theme: 'classic', // Optional theme
			closeOnSelect: false // Keeps dropdown open after selection
		});
		$('.select2-selection__rendered').css('width', '100%');
		// Fix placeholder visibility by setting default empty value
		$('.select2').each(function() {
			if ($(this).find("option[selected]").length > 0) {
				$(this).trigger('change'); // Refresh Select2 to recognize selected values
			}
		});

		// // Select All button
		// $('.select-all').on('click', function() {
		// 	var allValues = $('.select2 option:not(:disabled)').map(function() {
		// 		return $(this).val();
		// 	}).get();
		// 	$('.select2').val(allValues).trigger('change'); // Select all options
		// });

		// // Deselect All button
		// $('.deselect-all').on('click', function() {
		// 	$('.select2').val(null).trigger('change'); // Clear selection
		// });
	});
</script>