<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">
	$(function() {
		var table = $('#Datatable').DataTable({
			processing: true,
			serverSide: true,
			"aaSorting": [
				[1, 'desc']
			],
			ajax: "{{ url('user/tenants') }}",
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
					data: 'tenant_name',
					name: 'tenant_name'
				},
				{
					data: 'address',
					name: 'address'
				},
				{
					data: 'last_login',
					name: 'last_login'
				},
				{
					data: 'userCount',
					name: 'userCount'
				},
				{
					data: 'moduleCount',
					name: 'moduleCount',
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

	$(document).ready(function() {
		getModule();
	});
	$('#country_id').on('change', function() {
		getModule();
	});

	let selectedModules = @json($selModules ?? []);

	function getModule() {
		let countryId = $('#country_id').val();
		let modulesDropdown = $('#modules');

		if (countryId) {
			$.ajax({
				url: "{{ route('user.tenants.modules') }}", // Route to fetch modules
				type: "GET",
				data: {
					country_id: countryId
				},
				success: function(data) {
					// Clear and populate modules dropdown
					modulesDropdown.empty();
					if (data.modules && data.modules.length > 0) {
						data.modules.forEach(function(module) {
							let isSelected = selectedModules.map(String).includes(String(module.id));
							modulesDropdown.append(
								`<option value="${module.id}" ${isSelected ? 'selected' : ''}>${module.name}</option>`
							);
						});
					} else {
						modulesDropdown.append('<option value="">No modules available</option>');
					}
					modulesDropdown.trigger('change'); // Refresh select2
				},
				error: function() {
					alert('Failed to fetch modules. Please try again.');
				}
			});
		} else {
			modulesDropdown.empty();
			modulesDropdown.append('<option value="">Select a country first</option>');
		}
	}

	$("#TenantForm").submit(function(e) {
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	});

	$("#TenantChangePasswordUpdateForm").submit(function(e) {
		var ajaxUrl = "{{ route('user.tenants.tenantUpdatePassword') }}";
		e.preventDefault();
		var formdata = new FormData(this);
		ajaxFormRequest(ajaxUrl, 'POST', formdata);
	});



	//const modal = new bootstrap.Modal(document.getElementById('dynamic-modal'));
	const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

	$(document).on('click', '.open-modal', function() {
		console.log('Modal trigger clicked!'); // Debug log
		const tenantId = this.dataset.tenantId;
		const modalType = this.dataset.modalType;

		// Set modal title
		const title = modalType === 'users' ? 'Users List' : 'Module List';
		document.getElementById('dynamic-modal-title').textContent = title;
		// Fetch modal content
		fetch(`/user/tenant/${tenantId}/${modalType}`, {
				method: 'POST', // or 'POST' if needed
				headers: {
					'Content-Type': 'application/json',
					'X-CSRF-TOKEN': csrfToken, // Add CSRF token to the headers
				},
			}).then(response => response.json())
			.then(data => {
				let content = '';
				console.log(data);
				if (modalType === 'users') {
					content = generateUsersList(data);
				} else if (modalType === 'modules') {
					content = generateDepartmentsList(data);
				}

				document.getElementById('dynamic-modal-body').innerHTML = content;
				const modalElement = document.getElementById('dynamic-modal');
				if (modalElement) {
					const modal = new bootstrap.Modal(modalElement); // Initialize modal
					modal.show(); // Show modal
				} else {
					console.error('Modal element not found.');
				}
				// const modal = new bootstrap.Modal(modalElement);
				// modal.show();
			})
			.catch(error => {
				document.getElementById('dynamic-modal-body').innerHTML = '<p>Error loading data.</p>';
				console.error(error);
			});
	});


	function generateUsersList(users) {
		var html = `<table class="table table-vcenter card-table table-bordered">
								<thead>
									<tr>
										<th class="text-center" style="background-color: #B784A7; color: white">Sr. No</th>
										<th class="text-center" style="background-color: #B784A7; color: white">User Name</th>
										<th class="text-center" style="background-color: #B784A7; color: white">Email</th>
									</tr>
								</thead>
								<tbody>`;

		html += users.map((user, index) => {
			return `<tr>
				<td class="text-center">${index + 1}</td> <!-- Counter column -->
					<td class="text-center">${user.name}</td>
					<td class="text-center">${user.email}</td>
				</tr>`;
		}).join('');

		// Close the table
		html += `</tbody></table>`;

		return html;
	}

	function generateDepartmentsList(modules) {

		var html = `<table class="table table-vcenter card-table table-bordered">
                            <thead>
                                <tr>
									<th class="text-center" style="background-color: #B784A7; color: white">Sr. No</th>
                                    <th class="text-center" style="background-color: #B784A7; color: white">Module Name</th>
                                </tr>
                            </thead>
                            <tbody>`;
		html += modules.map((module, index) => {
			return `<tr>
			<td class="text-center">${index + 1}</td> <!-- Counter column -->
                <td class="text-center">${module.ModuleName}</td>
            </tr>`;
		}).join('');
		// Close the table
		html += `</tbody></table>`;

		return html;
	}

	$(document).ready(function() {
		// Initialize Select2 with proper settings
		$('#modules, #departments').select2({
			placeholder: 'Please Select', // Placeholder text
			allowClear: true, // Allow clearing the selection
			width: '100%', // Ensure full width
			theme: 'classic', // Optional theme
			closeOnSelect: false // Keeps dropdown open after selection
		});
		$('.select2-selection__rendered .select2-search__field').css('width', '100%');
		// Ensure preselected values are properly set
		$('#applicable_departments, #applicable_groups, #applicable_users').each(function() {
			if ($(this).find("option[selected]").length > 0) {
				$(this).trigger('change'); // Refresh Select2 to recognize selected values
			}
		});
	});
</script>