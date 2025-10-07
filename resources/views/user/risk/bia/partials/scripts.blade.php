<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
	// $(function() {
	// 	var buttonpressed;
	// 	$('[name=button_action]').click(function() {
	//     	buttonpressed = $(this).val();
	//  	})
	// 	$('#BiaForm').submit(function(e) {
	// 		 e.preventDefault();
	// 	    var ajaxUrl = '{{ route("user.bia.update")}}';
	// 	    var formdata = new FormData(this);
	// 	    formdata.append("action", buttonpressed);
	//     	ajaxFormRequest(ajaxUrl,'POST',formdata);
	// 	})
	// });

	$(function() {
		var buttonpressed;

		// Capture button value on click
		$('[name=button_action]').click(function() {
			buttonpressed = $(this).val();
		});
		// Handle "Baseline" button click with SweetAlert confirmation
		$('#baselineButton').click(function(e) {
			e.preventDefault(); // Prevent default form submission

			// Validate the form
			const form = $('#BiaForm')[0]; // Get the form element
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
					$('#BiaForm').submit();
				}
			});
		});

		// Submit the form via AJAX
		$('#BiaForm').submit(function(e) {
			e.preventDefault();
			var ajaxUrl = '{{ route("user.bia.update")}}';
			var formdata = new FormData(this);
			formdata.append("action", buttonpressed);
			ajaxFormRequest(ajaxUrl, 'POST', formdata);
		});
	});

	$(document).on('change', '[name=past_year]', function() {
		var year = $(this).find(":selected").val();
		window.location.href = base_url + '/user/business-impact-assessment/?year=' + year
	})
</script>