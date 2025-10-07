<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(isset($users_summary['departments_summary']))
    //treeMapChart('user-department-chart', series);
    var dept_count = <?php echo json_encode($users_summary['departments_summary']['dept_count']);  ?>;
    var dept_name = <?php echo json_encode($users_summary['departments_summary']['dept_name']);  ?>;
    ColumnwithRotatedLabelsChart('user-department-chart', dept_count, dept_name);
    @endif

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

function ColumnwithRotatedLabelsChart(chartid, dept_count, dept_name) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: 'Department',
            data: dept_count
        }],
        chart: {
            height: 380,
            type: 'bar',
            padding: {
                bottom: 20 // Add padding to the bottom
            },
        },
        plotOptions: {
            bar: {
                borderRadius: 5,
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            width: 0
        },
        grid: {
            row: {
                colors: ['#fff', '#f2f2f2']
            }
        },
        xaxis: {
            categories: dept_name,
            tickPlacement: 'on',
            labels: {
                rotate: -45, // Rotate labels to avoid overlap
                style: {
                    fontSize: '10px', // Adjust font size
                    fontWeight: 'normal',
                },
            },
        },
        yaxis: {
            title: {
                text: 'Department',
            },
        },
    })).render();
}

function openUserListPopup(type, year) {
    let url;
    const width = 1000;
    const height = 600;

    switch (type) {
        case 'Total Users':
            url = "{{ route('user.total-list') }}";
            break;
        case 'Active Users':
            url = "{{ route('user.active-list') }}";
            break;
        case 'Inactive Users':
            url = "{{ route('user.inactive-list') }}";
            break;
        case 'Department':
            url = "{{ route('user.departments.list') }}";
            break;
        default:
            return;
    }

    // Add year parameter if available
    if (year) {
        url += `?year=${year}`;
    }
    // Open popup window
    const popup = window.open(
        url,
        `${type.replace(' ', '')}Popup`,
        `width=${width},height=${height},scrollbars=yes,resizable=yes`
    );

    // Focus the popup if it exists
    if (popup) {
        popup.focus();
    }

    return false;
}
</script>