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
	// $(function() {
	// 	var buttonpressed;

	// 	// Capture button value on click
	// 	$('[name=button_action]').click(function() {
	// 		buttonpressed = $(this).val();
	// 	});
	// 	$('#baselineButton').click(function(e) {
	// 		e.preventDefault(); // Prevent default form submission
	// 		// Validate the form
	// 		const form = $('#UpdateThreatForm')[0]; // Get the form element
	// 		if (!form.checkValidity()) {
	// 			// If the form is invalid, trigger the browser's validation UI
	// 			form.reportValidity();
	// 			return;
	// 		}

	// 		// If the form is valid, proceed with SweetAlert confirmation
	// 		Swal.fire({
	// 			title: 'Are you sure?',
	// 			text: 'Finalized for the year, not editable and visible to all users.',
	// 			icon: 'warning',
	// 			showCancelButton: true,
	// 			confirmButtonColor: '#3085d6',
	// 			cancelButtonColor: '#d33',
	// 			confirmButtonText: 'Yes, finalize it!'
	// 		}).then((result) => {
	// 			if (result.isConfirmed) {
	// 				buttonpressed = 'Baseline';
	// 				$('#UpdateThreatForm').submit();
	// 			}
	// 		});
	// 	});

	// 	// Submit the form via AJAX
	// 	$('#UpdateThreatForm').submit(function(e) {
	// 		e.preventDefault();
	// 		var ajaxUrl = '{{ route("user.threat.profile.update") }}';
	// 		var formdata = new FormData(this);
	// 		formdata.append("action", buttonpressed);
	// 		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	// 	});
	// });


	$(function() {
		let buttonpressed = '';

		$('[name=button_action]').click(function() {
			buttonpressed = $(this).val();
		});

		$('#UpdateThreatForm').submit(function(e) {
			e.preventDefault();

			let isValid = true;
			let errorMessages = [];
			let hasAnyYes = false;

			// First: loop through all to check for ANY "Yes"
			@foreach($threat_details['threat']['threat_columns'] as $threat_head)
			let textVal_<?= $threat_head["id"] ?> = $('[name="columns[<?= $threat_head["id"] ?>]"]').val()?.trim().toLowerCase();
			let ratingVal_<?= $threat_head["id"] ?> = $('[name="ratings[<?= $threat_head["id"] ?>]"]').val();
			let optionFields_<?= $threat_head["id"] ?> = $('[name="options[<?= $threat_head["id"] ?>][]"]');

			if (textVal_<?= $threat_head["id"] ?> && textVal_<?= $threat_head["id"] ?> !== 'define threat' && ratingVal_<?= $threat_head["id"] ?>) {
				optionFields_<?= $threat_head["id"] ?>.each(function() {
					if ($(this).val() === 'Yes') {
						hasAnyYes = true;
						return false; // exit this .each
					}
				});
			}
			@endforeach

			// If NO "Yes" found anywhere, now do full validation
			if (!hasAnyYes) {
				@foreach($threat_details['threat']['threat_columns'] as $threat_head)
				let textCheck_<?= $threat_head["id"] ?> = $('[name="columns[<?= $threat_head["id"] ?>]"]').val()?.trim().toLowerCase();
				let ratingCheck_<?= $threat_head["id"] ?> = $('[name="ratings[<?= $threat_head["id"] ?>]"]').val();
				let optionCheck_<?= $threat_head["id"] ?> = $('[name="options[<?= $threat_head["id"] ?>][]"]');

				if (textCheck_<?= $threat_head["id"] ?> && textCheck_<?= $threat_head["id"] ?> !== 'define threat' && ratingCheck_<?= $threat_head["id"] ?>) {
					errorMessages.push(`In column "{{ $threat_head['name'] }}", at least one option must be "Yes".`);
					optionCheck_<?= $threat_head["id"] ?>.addClass('is-invalid');
					isValid = false;
				}
				@endforeach
			}

			if (!isValid) {
				Swal.fire({
					icon: 'warning',
					title: 'Missing Threat Option',
					html: errorMessages.join('<br>'),
					confirmButtonText: 'OK',
				});
				return;
			}

			const form = $('#UpdateThreatForm')[0];
			if (!form.checkValidity()) {
				form.reportValidity();
				return;
			}

			if (buttonpressed === 'Baseline') {
				Swal.fire({
					title: 'Are you sure?',
					text: 'Finalized for the year, not editable and visible to all users.',
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes, finalize it!',
				}).then((result) => {
					if (result.isConfirmed) {
						submitViaAjax();
					}
				});
			} else {
				submitViaAjax();
			}

			function submitViaAjax() {
				let ajaxUrl = '{{ route("user.threat.profile.update") }}';
				let formdata = new FormData(form);
				formdata.append("action", buttonpressed);
				ajaxFormRequest(ajaxUrl, 'POST', formdata);
			}
		});
	});

	$(document).on('change', '[name=past_year]', function() {
		var year = $(this).find(":selected").val();
		window.location.href = base_url + '/user/threat/profiles/?year=' + year
	});

	function updateSelectColor(selectElement) {
		const selectedOption = selectElement.options[selectElement.selectedIndex];
		if (selectedOption.value) {
			selectElement.style.backgroundColor = selectedOption.getAttribute('data-color');
			selectElement.style.color = 'white';
		} else {
			selectElement.style.backgroundColor = '';
			selectElement.style.color = '';
		}
	}

	// Initialize all select boxes on page load
	document.addEventListener('DOMContentLoaded', function() {
		document.querySelectorAll('.selectBox').forEach(select => {
			// Set initial color
			updateSelectColor(select);

			// Update on change
			select.addEventListener('change', function() {
				updateSelectColor(this);
			});
		});
	});
</script>