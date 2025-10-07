<script src="{{asset('assets/dist/js/jquery.min.js')}}"></script>
<script src="{{asset('assets/dist/libs/apexcharts/dist/apexcharts.min.js')}}"></script>
<script src="{{asset('assets/dist/libs/jsvectormap/dist/js/jsvectormap.min.js')}}"></script>
<script src="{{asset('assets/dist/libs/jsvectormap/dist/maps/world.js')}}"></script>
<script src="{{asset('assets/dist/libs/jsvectormap/dist/maps/world-merc.js')}}"></script>
<!-- Tabler Core -->
<script src="{{asset('assets/dist/js/tabler.min.js')}}"></script>
<script src="{{asset('assets/dist/js/demo.min.js')}}"></script>
<script src="{{asset('assets/dist/js/select2.min.js')}}"></script>
<script src="{{asset('assets/dist/js/select2.js')}}"></script>
<script src="{{asset('assets/dist/js/custom.js')}}"></script>
<link href="{{asset('assets/datatables/dataTables.bootstrap5.min.css')}}" rel="stylesheet">
<script src="{{asset('assets/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/datatables/dataTables.bootstrap5.min.js')}}"></script>
@if($tinymce)
<script src="{{asset('assets/dist/libs/tinymce/tinymce.min.js')}}"></script>
<!-- <script src="{{asset('assets/dist/libs/ckeditor/ckeditor.js')}}"></script> -->
@endif
@yield('javascript')
@if(!empty($tenant_departments) && $browse_url =="user/dashboard")
<script type="text/javascript">
	var myModal = new bootstrap.Modal(document.getElementById('UpdateDeptModal'))
	myModal.show();
</script>
@endif
<script type="text/javascript">
	var userDeptAjaxUrl = '{{ route("user.departments.update.users.department") }}';
	$("#UpdateUserDeptForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(userDeptAjaxUrl, 'POST', formdata);
	});

	var userGenerateTicketAjaxUrl = '{{ route("user.support.ticketstore") }}';
	$("#GenerateTicketForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(userGenerateTicketAjaxUrl, 'POST', formdata);
	});

	$(document).on('click', '.ticketReplyModel', function() {
		var ticketUrl = $(this).data('ticket-id'); // Get the ticket URL

		// Extract ticket ID from the URL
		var ticketId = ticketUrl.split('/').pop();

		$.ajax({
			url: '/user/ticket/edit/' + ticketId, // Ensure this matches your Laravel route
			type: 'GET',
			success: function(response) {
				if (response.success) {
					console.log(response.data);
					// Populate modal form with response data
					var html = "";
					html += `<table class="table table-stripped table-bordered" id="Datatable">
							<tr>
								<th>Module</th>
								<td>` + response.data.module + `</td>
							</tr>
							<tr>
								<th>Title</th>
								<td>` + response.data.title + `</td>
							</tr>
							<tr>
								<th>Description</th>
								<td>` + response.data.description + `</td>
							</tr>
						</table>`;
					$("#TicketDataHere").html(html);
					$("#iTicketId").val(response.data.id)
					if (response.data.status == null) {
						$("#status").val("Open");
					} else {
						$("#status").val(response.data.status);
					}
					// Show the modal
					$('#ticketReplyModel').modal('show');
				} else {
					alert('Error fetching ticket details.');
				}
			},
			error: function(xhr) {
				console.error(xhr.responseText);
				alert('Failed to retrieve data.');
			}
		});
	});

	$(document).on('click', '.ticketShowModel', function() {
		var ticketUrl = $(this).data('ticket-id'); // Get the ticket URL
		// Extract ticket ID from the URL
		var ticketId = ticketUrl.split('/').pop();

		$.ajax({
			url: '/user/ticket/ticket_log/' + ticketId, // Ensure this matches your Laravel route
			type: 'GET',
			success: function(response) {
				if (response.success) {
					console.log(response.html)
					$("#TicketHistoryDataHere").html(response.html);
				} else {
					alert('Error fetching ticket details.');
				}
			},
			error: function(xhr) {
				console.error(xhr.responseText);
				alert('Failed to retrieve data.');
			}
		});
	});

	var userUpdateTicketLogAjaxUrl = '{{ route("user.support.updateTicketLog") }}';
	$("#updateTicketLogForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(userUpdateTicketLogAjaxUrl, 'POST', formdata);
	});

	$(document).on('click', '.groupShowModel', function() {
		var groupUrl = $(this).data('group-id'); // Get the ticket URL
		// Extract ticket ID from the URL
		var groupId = groupUrl.split('/').pop();

		$.ajax({
			url: '/user/groups/' + groupId, // Ensure this matches your Laravel route
			type: 'GET',
			success: function(response) {
				if (response.success) {
					console.log(response.html)
					$("#GroupHistoryDataHere").html(response.html);
				} else {
					alert('Error fetching ticket details.');
				}
			},
			error: function(xhr) {
				console.error(xhr.responseText);
				alert('Failed to retrieve data.');
			}
		});
	});
</script>
<script>
	$(document).ready(function() {
		$('select[name="priority"]').change(function() {
			var priority = $(this).val();
			var expectedTimeField = $('input[name="expected_time"]');

			// Get current date and time
			var currentDate = new Date();
			var daysToAdd = 0;

			// Set days based on priority
			if (priority === "Low") {
				daysToAdd = 5;
			} else if (priority === "Medium") {
				daysToAdd = 3;
			} else if (priority === "High") {
				daysToAdd = 1;
			}

			// Add days to the current date
			currentDate.setDate(currentDate.getDate() + daysToAdd);

			// Format date as YYYY-MM-DD HH:MM (for datetime-local input compatibility)
			var formattedDate = currentDate.getFullYear() + '-' +
				('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' +
				('0' + currentDate.getDate()).slice(-2) + ' ' +
				('0' + currentDate.getHours()).slice(-2) + ':' +
				('0' + currentDate.getMinutes()).slice(-2);

			// Set the expected time value
			expectedTimeField.val(formattedDate);
		});
	});

	$(document).ready(function() {
		$(document).on("click", '[data-bs-target="#ticketModal"]', function() {
			$.ajax({
				url: "/user/ticket/generate-ticket-id",
				type: "GET",
				success: function(response) {
					$('input[name="ticket_id"]').val(response.ticket_id);
				},
				error: function() {
					console.error("Error generating ticket ID");
				}
			});
		});
	});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const currentRoute = "{{ Route::currentRouteName() }}";

		if (['user.documents.edit'].includes(currentRoute)) {
			Swal.fire({
				icon: 'info',
				title: 'Archiving Notice',
				text: 'Please archive the previous version of the document.',
				confirmButtonText: 'Got it',
				confirmButtonColor: '#3085d6',
				allowOutsideClick: true,
				allowEscapeKey: true
			});
		}
	});
</script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		document.querySelectorAll('a.disabled-link').forEach(function(el) {
			el.addEventListener('click', function(e) {
				e.preventDefault();
			});
		});
	});
	// document.addEventListener('keydown', function(e) {
	// 	if (
	// 		e.key === 'F12' ||
	// 		(e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) ||
	// 		(e.ctrlKey && e.shiftKey && (e.key === 'i' || e.key === 'j' || e.key === 'c')) ||
	// 		(e.ctrlKey && e.key === 'u') ||
	// 		(e.ctrlKey && e.key === 'U')
	// 	) {
	// 		e.preventDefault();
	// 	}
	// });
	// document.addEventListener("contextmenu", function(e) {
	// 	e.preventDefault();
	// });
</script>