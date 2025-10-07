<script>
document.addEventListener("DOMContentLoaded", function() {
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
        //     enabled: true,
        //     formatter: function(val, opt) {
        //         return opt.w.globals.labels[opt.dataPointIndex]; // Show category name
        //     },
        //     style: {
        //         colors: seriesData.map(value => value === 0 || value === null || value === '' ? '#000000' : '#FFFFFF'), // Dark color for blank data, white otherwise
        //     },
        //     dropShadow: {
        //         enabled: true,
        //     },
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
</script>