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
    // const colors = [
    //     '#FF6B6B', '#FFA07A', '#FFD166', '#06D6A0',
    //     '#118AB2', '#073B4C', '#EF476F', '#FFC43D',
    //     '#1B9AAA', '#7209B7', '#3A86FF', '#4CC9F0'
    // ];

    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: 'Employees',
    //         data: dept_count
    //     }],
    //     chart: {
    //         type: 'bar',
    //         height: 500,
    //         toolbar: {
    //             show: false
    //         },
    //         animations: {
    //             enabled: true,
    //             easing: 'easeinout',
    //             speed: 800,
    //             animateGradually: {
    //                 enabled: true,
    //                 delay: 150
    //             }
    //         }
    //     },
    //     colors: colors,
    //     plotOptions: {
    //         bar: {
    //             borderRadius: 8,
    //             columnWidth: '60%',
    //             distributed: true, // Each bar gets different color
    //             dataLabels: {
    //                 position: 'top'
    //             }
    //         }
    //     },
    //     dataLabels: {
    //         enabled: true,
    //         formatter: function(val) {
    //             return val;
    //         },
    //         offsetY: -20,
    //         style: {
    //             fontSize: '12px',
    //             fontWeight: 'bold',
    //             colors: ['#2d3748']
    //         }
    //     },
    //     xaxis: {
    //         categories: dept_name,
    //         labels: {
    //             rotate: -45,
    //             style: {
    //                 fontSize: '12px',
    //                 fontWeight: 600,
    //                 colors: colors // Match label colors to bars
    //             },
    //             trim: true
    //         },
    //         axisTicks: {
    //             show: false
    //         },
    //         axisBorder: {
    //             show: false
    //         }
    //     },
    //     yaxis: {
    //         title: {
    //             text: 'Number of Employees',
    //             style: {
    //                 color: '#4a5568',
    //                 fontSize: '14px',
    //                 fontWeight: 600
    //             }
    //         },
    //         labels: {
    //             style: {
    //                 colors: '#718096'
    //             }
    //         }
    //     },
    //     tooltip: {
    //         enabled: true,
    //         style: {
    //             fontSize: '14px'
    //         },
    //         y: {
    //             formatter: function(val) {
    //                 return val + (val === 1 ? " employee" : " employees");
    //             }
    //         }
    //     },
    //     grid: {
    //         borderColor: '#e2e8f0',
    //         strokeDashArray: 4,
    //         padding: {
    //             bottom: 40
    //         }
    //     },
    //     responsive: [{
    //         breakpoint: 768,
    //         options: {
    //             chart: {
    //                 height: 500
    //             },
    //             xaxis: {
    //                 labels: {
    //                     rotate: -90,
    //                     style: {
    //                         fontSize: '10px'
    //                     }
    //                 }
    //             }
    //         }
    //     }]
    // })).render();

    const colors = [
        '#3A86FF', '#FF006E', '#8338EC', '#FB5607',
        '#FFBE0B', '#06D6A0', '#118AB2', '#EF476F',
        '#7209B7', '#4CC9F0', '#FF6B6B', '#1B9AAA'
    ];

    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: 'Employees',
            data: dept_count
        }],
        chart: {
            type: 'area', // Changed from 'line' to 'area' for fill effect
            height: 500,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeInOutSine',
                speed: 1000,
                animateGradually: {
                    enabled: true,
                    delay: 150
                }
            },
            dropShadow: {
                enabled: true,
                top: 5,
                left: 0,
                blur: 4,
                opacity: 0.15
            }
        },
        colors: [colors[0]],
        stroke: {
            width: 4,
            curve: 'smooth',
            lineCap: 'round'
        },
        markers: {
            size: 6,
            strokeWidth: 3,
            strokeColors: '#fff',
            colors: [colors[0]],
            hover: {
                size: 8
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val;
            },
            offsetY: -10,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#2d3748']
            }
        },
        xaxis: {
            categories: dept_name,
            labels: {
                rotate: -45,
                style: {
                    fontSize: '12px',
                    fontWeight: 600,
                    colors: '#4a5568'
                },
                trim: false,
                hideOverlappingLabels: false
            },
            axisTicks: {
                show: false
            },
            axisBorder: {
                show: false
            }
        },
        yaxis: {
            title: {
                text: 'Number of Employees',
                style: {
                    color: '#4a5568',
                    fontSize: '14px',
                    fontWeight: 600
                }
            },
            min: 0,
            labels: {
                style: {
                    colors: '#718096'
                }
            }
        },
        tooltip: {
            enabled: true,
            style: {
                fontSize: '14px'
            },
            y: {
                formatter: function(val) {
                    return val + (val === 1 ? " employee" : " employees");
                }
            },
            marker: {
                show: true
            }
        },
        grid: {
            borderColor: '#e2e8f0',
            strokeDashArray: 4,
            padding: {
                bottom: 40
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'dark',
                gradientToColors: [colors[1]],
                shadeIntensity: 1,
                type: 'vertical',
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 100]
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                chart: {
                    height: 500,
                    zoom: {
                        enabled: true
                    }
                },
                stroke: {
                    width: 3
                },
                markers: {
                    size: 5
                },
                xaxis: {
                    labels: {
                        rotate: -90,
                        style: {
                            fontSize: '10px'
                        }
                    }
                }
            }
        }]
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