<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
	var severityRating = 0;
	$(document).on("change", '.vulnerabilityRating', function() {
		var threatRating = $(this).find(':selected').data('threat_rating');
		var vulnerabilityRating = $(this).find(':selected').val();
		$(this).closest('tr').children('td:eq(4)').find('.impactRating').prop("selectedIndex", 0).val();
		$(this).closest('tr').children('td:eq(4)').find('.riskValue').html('');
		$(this).closest('tr').children('td:eq(4)').find('.riskRating').html('');
		severityRating = threatRating * vulnerabilityRating;
		if (severityRating > 20) {
			severityRating = 5;
		} else if (severityRating > 15) {
			severityRating = 4;
		} else if (severityRating > 10) {
			severityRating = 3;
		} else if (severityRating > 5) {
			severityRating = 2;
		} else {
			severityRating = 1;
		}
		$(this).closest('tr').children('td:eq(4)').find('.severityRating').html('<b>Severity Rating : ' + severityRating + '</b>');
	});

	$(document).on("change", '.impactRating', function() {
		if (severityRating == 0) {
			$(this).prop("selectedIndex", 0).val();
			alert('Please Select Vulnerability Rating');
			return false;
		}
		var likelihoodRating = $(this).closest('tr').children('td:eq(4)').find('.likelihoodRating').find(':selected').val();
		if (likelihoodRating == "") {
			$(this).prop("selectedIndex", 0).val();
			alert('Please Select Likelihood Rating');
			return false;
		}
		var impactRating = $(this).find(':selected').val();
		var riskValue = (parseFloat(severityRating) * parseFloat(likelihoodRating) * parseFloat(impactRating)) / 5;
		$(this).closest('tr').children('td:eq(4)').find('.riskValue').html('<b>Risk Value : ' + riskValue + '</b>');
		riskValue = parseFloat(riskValue);
		if (riskValue > 20) {
			var riskRating = '<b>Risk Rating<span class="form-control" style="background-color:#640000">Critical</span></b>';
		} else if (riskValue >= 16) {
			var riskRating = '<b>Risk Rating<span class="form-control" style="background-color:#FF0000">High</span></b>';
		} else if (riskValue >= 6) {
			var riskRating = '<b>Risk Rating<span class="form-control" style="background-color:#FFC000">Medium</span></b>';
		} else {
			var riskRating = '<b>Risk Rating<span class="form-control" style="background-color:#008000">Low</span></b>';
		}
		$(this).closest('tr').children('td:eq(4)').find('.riskRating').html(riskRating);
	})

	$(document).on("change", '.likelihoodRating', function() {
		$(this).closest('tr').children('td:eq(4)').find('.impactRating').prop("selectedIndex", 0).val();
		$(this).closest('tr').children('td:eq(4)').find('.riskValue').html('');
		$(this).closest('tr').children('td:eq(4)').find('.riskRating').html('');

	})

	// $(function() {
	// 	var buttonpressed;
	// 	$('[name=button_action]').click(function() {
	//     	buttonpressed = $(this).val();
	//  	})
	// 	$('#updateThreatDefination').submit(function(e) {
	// 		 e.preventDefault();
	// 	    var ajaxUrl = '{{ route("user.threat.defination.update")}}';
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
			const form = $('#updateThreatDefination')[0]; // Get the form element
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
					$('#updateThreatDefination').submit();
				}
			});
		});

		// Submit the form via AJAX
		$('#updateThreatDefination').submit(function(e) {
			e.preventDefault();
			var ajaxUrl = '{{ route("user.threat.defination.update")}}';
			var formdata = new FormData(this);
			formdata.append("action", buttonpressed);
			ajaxFormRequest(ajaxUrl, 'POST', formdata);
		});
	});

	$(document).on('change', '[name=past_year]', function() {
		var year = $(this).find(":selected").val();
		window.location.href = base_url + '/user/threat/defination/?year=' + year
	});

	document.addEventListener('DOMContentLoaded', function() {
		// Function to update select box color
		function updateVulnerabilityRatingColor(selectElement) {
			const selectedOption = selectElement.options[selectElement.selectedIndex];
			if (selectedOption.value) {
				selectElement.style.backgroundColor = selectedOption.getAttribute('data-color');
				selectElement.style.color = 'white';
			} else {
				selectElement.style.backgroundColor = '';
				selectElement.style.color = '';
			}
		}

		// Initialize all vulnerability rating selects
		document.querySelectorAll('.vulnerabilityRating').forEach(select => {
			// Set initial color
			updateVulnerabilityRatingColor(select);

			// Update on change
			select.addEventListener('change', function() {
				updateVulnerabilityRatingColor(this);
			});
		});
	});

	document.addEventListener('DOMContentLoaded', function() {
		// Function to update select box color
		function updateLikelihoodRatingColor(selectElement) {
			const selectedOption = selectElement.options[selectElement.selectedIndex];
			if (selectedOption.value) {
				selectElement.style.backgroundColor = selectedOption.getAttribute('data-color');
				selectElement.style.color = 'white';
				// Adjust label color for better visibility
				selectElement.nextElementSibling.style.color = '#495057';
			} else {
				selectElement.style.backgroundColor = '';
				selectElement.style.color = '';
			}
		}

		// Initialize all likelihood rating selects
		document.querySelectorAll('.likelihoodRating').forEach(select => {
			// Set initial color
			updateLikelihoodRatingColor(select);

			// Update on change
			select.addEventListener('change', function() {
				updateLikelihoodRatingColor(this);
			});
		});
	});

	document.addEventListener('DOMContentLoaded', function() {
		const selects = document.querySelectorAll('.impactRating');

		selects.forEach(select => {
			// Function to set the background color
			const setBackgroundColor = () => {
				const selectedOption = select.options[select.selectedIndex];
				const color = selectedOption.getAttribute('data-color');
				if (color) {
					select.style.backgroundColor = color;
				} else {
					select.style.backgroundColor = ''; // Reset if no color
				}
			};

			// Set initial background color on page load
			setBackgroundColor();

			// Change background color on change
			select.addEventListener('change', setBackgroundColor);
		});
	});
</script>