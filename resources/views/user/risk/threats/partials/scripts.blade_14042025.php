<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
	@if(!empty($threat_details['threat']['threat_rows']))
	$(document).on('click', '#addAssetClass', function() {
		var clone = $("#ThreatProfileTable tr:last").prev('tr').clone().find('textarea').val('').end().find('.selectBox').val('N/A').end().insertBefore("#ThreatProfileTable tr:last");
	});
	@else
	$(document).on('click', '#addAssetClass', function() {
		var clone = $("#ThreatProfileTable tr:last").clone().find('textarea').val('').end().find('.selectBox').val('N/A').end().insertAfter("#ThreatProfileTable tr:last");
	});
	@endif

	// $(function() {
	// 	var buttonpressed;
	// 	$('[name=button_action]').click(function() {
	// 		buttonpressed = $(this).val();
	// 	})
	// 	$('#UpdateThreatForm').submit(function(e) {
	// 		e.preventDefault();
	// 		var ajaxUrl = '{{ route("user.threat.profile.update")}}';
	// 		var formdata = new FormData(this);
	// 		formdata.append("action", buttonpressed);
	// 		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	// 	})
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
			const form = $('#UpdateThreatForm')[0]; // Get the form element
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
					$('#UpdateThreatForm').submit();
				}
			});
		});

		// Submit the form via AJAX
		$('#UpdateThreatForm').submit(function(e) {
			e.preventDefault();
			let isValid = true; // Track overall validation
			let errorMessages = {}; // Store error messages

			// Loop through each selected rating
			// $('select[name^="ratings"]').each(function() {
			// 	let columnId = $(this).attr('name').match(/\d+/)[0]; // Extract column ID
			// 	let ratingValue = $(this).val();
			// 	let optionsSelected = $(`select[name="options[${columnId}][]"]`).map(function() {
			// 		return $(this).val();
			// 	}).get();

			// 	// If a rating is selected but no option is "Yes", show an error
			// 	if (ratingValue !== "" && !optionsSelected.includes("Yes")) {
			// 		isValid = false;
			// 		errorMessages[columnId] = "At least one option must be 'Yes' for the selected rating.";

			// 		// Show error message (adjust UI as needed)
			// 		$(`select[name="options[${columnId}][]"]`).addClass('is-invalid')
			// 			.after(`<span class="text-danger error-options-${columnId}">${errorMessages[columnId]}</span>`);
			// 	} else {
			// 		$(`select[name="options[${columnId}][]"]`).removeClass('is-invalid');
			// 		$(`.error-options-${columnId}`).remove(); // Remove previous errors
			// 	}
			// });

			// if (isValid) {
			// 	this.submit(); // Submit the form if valid
			// }
			var ajaxUrl = '{{ route("user.threat.profile.update") }}';
			var formdata = new FormData(this);
			formdata.append("action", buttonpressed);
			ajaxFormRequest(ajaxUrl, 'POST', formdata);
		});
	});

	$(document).on('change', '[name=past_year]', function() {
		var year = $(this).find(":selected").val();
		window.location.href = base_url + '/user/threat/profiles/?year=' + year
	})
</script>