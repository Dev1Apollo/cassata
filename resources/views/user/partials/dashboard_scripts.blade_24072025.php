<?php /*
@if(isset($documents_summary['donut_info']['labels']) && !empty($documents_summary['donut_info']['labels']))
<script>
	var documentLabels =  <?php echo json_encode($documents_summary['donut_info']['labels']); ?>;
var documentCounts = <?php echo json_encode($documents_summary['donut_info']['counts']); ?>;
var documentColors = <?php echo json_encode($documents_summary['donut_info']['colors']); ?>;
var documentstrokeDashArray = <?php echo count($documents_summary['donut_info']['labels']); ?>;
document.addEventListener("DOMContentLoaded", function () {
window.ApexCharts && (new ApexCharts(document.getElementById('chart-demo-pie'), {
chart: {
type: "donut",
fontFamily: 'inherit',
height: 240,
sparkline: {
enabled: true
},
animations: {
enabled: false
},
},
fill: {
opacity: 1,
},
series: documentCounts,
labels: documentLabels,
tooltip: {
theme: 'dark'
},
grid: {
strokeDashArray: documentstrokeDashArray,
},
colors: documentColors,
legend: {
show: true,
position: 'bottom',
offsetY: 12,
markers: {
width: 10,
height: 10,
radius: 100,
},
itemMargin: {
horizontal: 8,
vertical: 8
},
},
tooltip: {
fillSeriesColor: false
},
})).render();
});
</script>
@endif*/ ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(isset($users_summary['departments_summary']))
    var series = <?php echo json_encode($users_summary['departments_summary']['series']);  ?>;
    //treeMapChart('user-department-chart', series);
    var dept_count = <?php echo json_encode($users_summary['departments_summary']['dept_count']);  ?>;
    var dept_name = <?php echo json_encode($users_summary['departments_summary']['dept_name']);  ?>;
    var category_documents_counts =
        <?php echo json_encode($documents_summary['documents_summary']['category_documents_counts']); ?>;

    ColumnwithRotatedLabelsChart('user-department-chart', dept_count, dept_name);
    DocumentTypeCountBarChart('document-type-chart', category_documents_counts);
    var category_documents_counts =
        <?php echo json_encode($documents_summary['documents_summary']['department_documents_counts_summary']); ?>;
    let DepartmentWiseDocumentLabels = category_documents_counts.map(item => item.dept_name);
    let DepartmentWiseDocumentSeries = category_documents_counts.map(item => item.total_documents);
    DepartmentWiseDocumentChart('department-document-chart', DepartmentWiseDocumentSeries,
        DepartmentWiseDocumentLabels);

    var actions_summary = <?php echo json_encode($risk_summary['risk_summary']['actions_summary']); ?>;
    actions_summary.sort((a, b) => a.count - b.count);
    let actioncategories = actions_summary.map(item => item.name);
    let actionseriesData = actions_summary.map(item => item.count);
    ActionRequiredPyramidChart('action-required-pyramid-chart', actionseriesData, actioncategories);

    var risk_status_summary = <?php echo json_encode($risk_summary['risk_summary']['status_summary']); ?>;
    let risk_labels = risk_status_summary.map(item => item.name);
    let risk_series = risk_status_summary.map(item => item.count);
    RiskStatusChart('risk-status-Semi Donut-chart', risk_series, risk_labels);

    var risk_categories_summary =
        <?php echo json_encode($risk_summary['risk_summary']['categories_summary']); ?>;
    let risk_categories_labels = risk_categories_summary.map(item => item.name);
    let risk_categories_series = risk_categories_summary.map(item => item.count);
    RiskriskCategoriesChart('risk-category-semi-donut-chart', risk_categories_series, risk_categories_labels);

    var risk_users_summary = <?php echo json_encode($risk_summary['risk_summary']['users_summary']); ?>;
    let risk_users_labels = risk_users_summary.map(item => item.name);
    let risk_users_series = risk_users_summary.map(item => item.count);
    RiskriskUsersChart('Risk-user-pyramid-chart', risk_users_series, risk_users_labels);

    var risk_rating_summary = <?php echo json_encode($risk_summary['risk_summary']['risk_ratings_summary']); ?>;
    let risk_rating_labels = risk_rating_summary.map(item => item.name);
    let risk_rating_series = risk_rating_summary.map(item => item.count);
    RiskriskRatingChart('risk-rating-bar-chart', risk_rating_series, risk_rating_labels);

    @endif

    @if(!empty($tenants_summary))
    const modal = new bootstrap.Modal(document.getElementById('dynamic-modal'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.querySelectorAll('.open-modal').forEach(element => {
        element.addEventListener('click', function() {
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
                    if (modalType === 'users') {
                        content = generateUsersList(data);
                    } else if (modalType === 'modules') {
                        content = generateDepartmentsList(data);
                    }

                    document.getElementById('dynamic-modal-body').innerHTML = content;
                    modal.show();
                })
                .catch(error => {
                    document.getElementById('dynamic-modal-body').innerHTML =
                        '<p>Error loading data.</p>';
                    console.error(error);
                });
        });
    });

    var series = <?php echo json_encode($tenants_summary['tenants_summary']['series']);  ?>;
    var categories = <?php echo json_encode($tenants_summary['tenants_summary']['categories']);  ?>;
    barChart('tenant-subcription-chart', series, categories);
    @endif
});

function treeMapChart(chartid, series) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        chart: {
            type: "treemap",
            fontFamily: 'inherit',
            height: 320,
            parentHeightOffset: 0,
            toolbar: {
                show: true,
            },
            animations: {
                enabled: true
            },
        },
        series: [{
            data: series
        }],
        colors: [tabler.getColor("primary")],
        legend: {
            show: false,
        },
    })).render();
}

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

function barChart(chartid, series, categories) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            data: series
        }],
        chart: {
            height: 350,
            type: 'bar',
            events: {
                click: function(chart, w, e) {
                    // console.log(chart, w, e)
                }
            },
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        colors: ['#33b2df', '#546E7A', '#d4526e', '#13d8aa', '#A5978B', '#2b908f', '#f9a3a4', '#90ee7e',
            '#f48024', '#69d2e7'
        ],
        plotOptions: {
            bar: {
                columnWidth: '45%',
                distributed: true,
            }
        },
        dataLabels: {
            enabled: false
        },
        legend: {
            show: false
        },
        xaxis: {
            categories: categories,
            labels: {
                style: {
                    colors: ['#33b2df', '#546E7A', '#d4526e', '#13d8aa', '#A5978B', '#2b908f', '#f9a3a4',
                        '#90ee7e',
                        '#f48024', '#69d2e7'
                    ],
                    fontSize: '12px'
                }
            }
        }
    })).render();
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
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 5,
                columnWidth: '50%',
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
            labels: {
                rotate: -45
            },
            categories: dept_name,
            tickPlacement: 'on'
        },
        yaxis: {
            title: {
                text: 'Department',
            },
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: "horizontal",
                shadeIntensity: 0.25,
                gradientToColors: undefined,
                inverseColors: true,
                opacityFrom: 0.85,
                opacityTo: 0.85,
                stops: [50, 0, 100]
            },
        },
    })).render();
}

function DocumentTypeCountBarChart(chartid, series) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "sales",
            data: series
        }],
        chart: {
            type: 'bar',
            height: 380,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        xaxis: {
            type: 'category',
        },
        title: {
            text: 'Document Category Wise Count',
        },
    })).render();
}

function DepartmentWiseDocumentChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'donut',
            height: 380,
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            },
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        labels: labels,
        dataLabels: {
            enabled: true,
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif',
                colors: ['#fff']
            },
            background: {
                enabled: false
            },
            dropShadow: {
                enabled: false
            }
        },
        stroke: {
            show: false,
            width: 0
        },
        plotOptions: {
            pie: {
                donut: {
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            showAlways: true,
                            label: 'Total Documents',
                            fontSize: '16px',
                            fontFamily: 'Helvetica, Arial, sans-serif',
                            fontWeight: 600
                        }
                    }
                }
            }
        },
        tooltip: {
            enabled: true,
            fillSeriesColor: false,
            theme: 'none',
            style: {
                fontSize: '14px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 6px 10px; font-weight: 600;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        legend: {
            position: 'right',
            horizontalAlign: 'center',
            fontSize: '14px',
            itemMargin: {
                horizontal: 8,
                vertical: 4
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: false
                            }
                        }
                    }
                }
            }
        }],
        title: {
            text: 'Documents by Department',
            align: 'center',
            style: {
                fontSize: '18px',
                fontWeight: 'bold',
                fontFamily: 'Helvetica, Arial, sans-serif',
                color: '#333'
            }
        }
    })).render();
}

function ActionRequiredPyramidChart(chartid, seriesData, categories) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "",
            data: seriesData,
        }, ],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 0,
                horizontal: true,
                distributed: true,
                barHeight: '50%',
                isFunnel: true, // Funnel-like appearance
            },
        },
        colors: [
            '#F44F5E',
            '#E55A89',
            '#D863B1',
            '#CA6CD8',
            '#B57BED',
            '#8D95EB',
            '#62ACEA',
            '#4BC3E6',
        ],
        // dataLabels: {
        // 	enabled: true,
        // 	formatter: function(val, opt) {
        // 		return opt.w.globals.labels[opt.dataPointIndex]; // Show category name
        // 	},
        // 	style: {
        // 		colors: seriesData.map(value => value === 0 || value === null || value === '' ? '#000000' : '#FFFFFF'), // Dark color for blank data, white otherwise
        // 	},
        // 	dropShadow: {
        // 		enabled: true,
        // 	},
        // },
        title: {
            text: 'Risk Action Required',
            align: 'center',
        },
        xaxis: {
            categories: categories, // Use sorted categories
        },
        legend: {
            show: false,
        },
    })).render();
}

function RiskStatusChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'donut',
            height: 350,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            pie: {
                startAngle: -90,
                endAngle: 90,
                offsetY: 10,
            },
        },
        grid: {
            padding: {
                bottom: -80,
            },
        },
        labels: labels,
        title: {
            text: "Risk Status Open vs Archived",
            align: "center",
        },
        tooltip: {
            enabled: true,
            fillSeriesColor: false,
            theme: 'none',
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 4px;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200,
                },
                legend: {
                    position: "bottom",
                },
            },
        }],
    })).render();
}

function RiskriskCategoriesChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'donut',
            height: 350,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            pie: {
                startAngle: -90,
                endAngle: 90,
                offsetY: 10,
            },
        },
        grid: {
            padding: {
                bottom: -80,
            },
        },
        labels: labels,
        title: {
            text: "Risk Category",
            align: "center",
        },
        tooltip: {
            enabled: true,
            fillSeriesColor: false,
            theme: 'none',
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 4px;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200,
                },
                legend: {
                    position: "bottom",
                },
            },
        }],
    })).render();
}

function RiskriskUsersChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Counts",
            data: series, // Single series of counts
        }, ],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded',
            },
        },
        dataLabels: {
            enabled: false,
        },
        title: {
            text: 'Risk User',
            align: 'center',
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent'],
        },
        xaxis: {
            categories: labels, // Names as x-axis labels
        },
        yaxis: {
            title: {
                text: 'Counts',
            },
        },
        fill: {
            opacity: 1,
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " counts"; // Tooltip for counts
                },
            },
        },
    })).render();
}

function RiskriskRatingChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Total",
            data: series,
        }, ],
        chart: {
            type: "bar",
            height: 350,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "55%",
                endingShape: "rounded",
            },
        },
        dataLabels: {
            enabled: false,
        },
        xaxis: {
            categories: labels, // Use ratings as categories
            title: {
                text: "Rating",
            },
        },
        yaxis: {
            title: {
                text: "Total",
            },
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " counts"; // Tooltip shows total
                },
            },
        },
        title: {
            text: "Rating vs Total",
            align: "center",
        },
    })).render();
}

document.addEventListener("DOMContentLoaded", function() {
    @if(!empty($TAdashboard['typeCountForPie']))
    var typeCountForPie = <?php echo json_encode($TAdashboard['typeCountForPie'] ?? []); ?>;
    console.log(typeCountForPie);
    ReportTypeCountPieChart('report-type-pie-chart', typeCountForPie);
    @endif
    @if(!empty($TAdashboard['vulnerabilitieCountForPie']))
    var vulnerabilitieCountForPie = <?php echo json_encode($TAdashboard['vulnerabilitieCountForPie']); ?>;
    vulnerabilitiePieChart('vulnerabilitie-pie-chart', vulnerabilitieCountForPie);
    @endif

    @if(!empty($TAdashboard['riskCountForPie']))
    var riskCountForPie = <?php echo json_encode($TAdashboard['riskCountForPie']); ?>;
    RiskPieChart('risk-pie-chart', riskCountForPie);
    @endif

});


function ReportTypeCountPieChart(chartid, data) {
    let series = data.map(item => item.cnt);
    let labels = data.map(item => item.type_of_report);

    // Define color mapping based on the labels
    const colorMap = {
        "Technical": "#FF0000",
        "Non Technical": "#ED7D31",
        "Hybrid": "#FFC000",
        "Regulatory Filings": "#008000"
    };

    // Generate the colors array in order of the labels
    let colors = labels.map(label => colorMap[label] || "#CCCCCC"); // default to gray if not matched

    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'pie',
            height: 380,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        labels: labels,
        colors: colors,
        tooltip: {
            enabled: true,
            fillSeriesColor: true,
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            theme: 'none',
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 4px;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        dataLabels: {
            enabled: true,
            style: {
                colors: ['#fff'],
            },
            background: {
                enabled: false,
            },
            dropShadow: {
                enabled: false
            }
        },
        stroke: {
            show: false,
        },
        states: {
            hover: {
                filter: {
                    type: 'none',
                }
            }
        },
        legend: {
            labels: {
                useSeriesColors: true,
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }],
        title: {
            text: 'Type of Report',
            align: 'center'
        }
    })).render();
}


function vulnerabilitiePieChart(chartid, data) {
    // Define desired order for severity levels
    const severityOrder = ["Critical", "High", "Medium", "Low", "Informational"];

    // Sort data by severity level based on the order defined above
    data.sort((a, b) => severityOrder.indexOf(a.severity_level) - severityOrder.indexOf(b.severity_level));

    let series = data.map(item => item.cnt); // Extract count values
    let labels = data.map(item => item.severity_level); // Extract severity levels

    // Define color mapping for severity levels
    const colorMap = {
        "Informational": "#A9D0BE",
        "Critical": "#FF0000",
        "High": "#ED7D31",
        "Medium": "#FFC000",
        "Low": "#008000"
    };

    // Generate colors array in order of labels
    let colors = labels.map(label => colorMap[label] || "#CCCCCC");

    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'pie',
            height: 380,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        labels: labels,
        colors: colors,
        tooltip: {
            enabled: true,
            fillSeriesColor: true,
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            theme: 'none',
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 4px;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        dataLabels: {
            enabled: true,
            style: {
                colors: ['#fff'],
            },
            background: {
                enabled: false,
            },
            dropShadow: {
                enabled: false
            }
        },
        stroke: {
            show: false,
        },
        states: {
            hover: {
                filter: {
                    type: 'none',
                }
            }
        },
        legend: {
            labels: {
                useSeriesColors: true,
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }],
        title: {
            text: 'Vulnerability Severity',
            align: 'center'
        }
    })).render();
}

function RiskPieChart(chartid, data) {
    const riskOrder = ["Critical", "High", "Medium", "Low"];

    const colorMap = {
        "Critical": "#FF0000",
        "High": "#ED7D31",
        "Medium": "#FFC000",
        "Low": "#008000"
    };

    // Normalize data to include all risk levels (even those with 0 count)
    const normalizedData = riskOrder.map(level => {
        const item = data.find(d => d.risk_level === level);
        return {
            risk_level: level,
            cnt: item ? item.cnt : 0
        };
    });

    const series = normalizedData.map(item => item.cnt);
    const labels = normalizedData.map(item => item.risk_level);
    const colors = labels.map(label => colorMap[label] || "#CCCCCC");

    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'pie',
            height: 380,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        labels: labels,
        colors: colors,
        tooltip: {
            enabled: true,
            fillSeriesColor: true,
            style: {
                fontSize: '12px',
                fontFamily: 'Helvetica, Arial, sans-serif'
            },
            theme: 'none',
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                return '<div style="padding: 4px;">' +
                    w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
                    '</div>';
            }
        },
        dataLabels: {
            enabled: true,
            style: {
                colors: ['#fff'],
            },
            background: {
                enabled: false,
            },
            dropShadow: {
                enabled: false
            }
        },
        stroke: {
            show: false,
        },
        states: {
            hover: {
                filter: {
                    type: 'none',
                }
            }
        },
        legend: {
            labels: {
                useSeriesColors: true,
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }],
        title: {
            text: 'Risk',
            align: 'center'
        }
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

function openDocumentListPopup(type, year) {
    let url;
    const width = 1000;
    const height = 600;

    switch (type) {
        case 'Total Documents':
            url = "{{ route('user.documents.totalDocumentList') }}";
            break;
        case 'Approved Documents':
            url = "{{ route('user.documents.totalApprovedDocumentList') }}";
            break;
        case 'Approval Pending Documents':
            url = "{{ route('user.documents.totalApprovedPendingDocumentList') }}";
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