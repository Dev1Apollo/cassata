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
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: "",
    //         data: seriesData,
    //     }, ],
    //     chart: {
    //         type: 'bar',
    //         height: 350,
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     plotOptions: {
    //         bar: {
    //             borderRadius: 0,
    //             horizontal: true,
    //             distributed: true,
    //             barHeight: '50%',
    //             isFunnel: true, // Funnel-like appearance
    //         },
    //     },
    //     colors: [
    //         '#F44F5E',
    //         '#E55A89',
    //         '#D863B1',
    //         '#CA6CD8',
    //         '#B57BED',
    //         '#8D95EB',
    //         '#62ACEA',
    //         '#4BC3E6',
    //     ],
    //     // dataLabels: {
    //     //     enabled: true,
    //     //     formatter: function(val, opt) {
    //     //         return opt.w.globals.labels[opt.dataPointIndex]; // Show category name
    //     //     },
    //     //     style: {
    //     //         colors: seriesData.map(value => value === 0 || value === null || value === '' ? '#000000' : '#FFFFFF'), // Dark color for blank data, white otherwise
    //     //     },
    //     //     dropShadow: {
    //     //         enabled: true,
    //     //     },
    //     // },
    //     title: {
    //         text: 'Risk Action Required',
    //         align: 'center',
    //     },
    //     xaxis: {
    //         categories: categories, // Use sorted categories
    //     },
    //     legend: {
    //         show: false,
    //     },
    // })).render();

    const colors = ['#660000', '#990000', '#cc0000', '#ff0000', '#ff3333', '#ff6666', '#ff9999', '#ffcccc'];
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Actions Required",
            data: seriesData,
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true,
                distributed: true,
                barHeight: '60%',
                isFunnel: true,
                dataLabels: {
                    position: 'center',
                    hideOverflowingLabels: false
                }
            },
        },
        colors: colors,
        dataLabels: {
            enabled: true,
            formatter: function(val, opt) {
                return `${categories[opt.dataPointIndex]}: ${val}`;
            },
            style: {
                fontSize: '12px',
                fontWeight: 600,
                colors: ['#111827'] // Dark text for readability
            },
            offsetX: 10,
            dropShadow: {
                enabled: false
            }
        },
        title: {
            text: 'Risk Actions Required',
            align: 'center',
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                color: '#111827'
            }
        },
        xaxis: {
            categories: categories,
            labels: {
                style: {
                    fontSize: '10px'
                }
            },
            axisBorder: {
                show: true,
                color: '#E5E7EB'
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4,
            padding: {
                top: 20,
                right: 20
            }
        },
        tooltip: {
            y: {
                formatter: function(value) {
                    return `${value} actions required`;
                }
            },
            style: {
                fontSize: '14px'
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                chart: {
                    height: 400
                },
                dataLabels: {
                    style: {
                        fontSize: '10px'
                    }
                }
            }
        }]
    })).render();
}

function RiskStatusChart(chartid, series, labels) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: series,
    //     chart: {
    //         type: 'donut',
    //         height: 350,
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     plotOptions: {
    //         pie: {
    //             startAngle: -90,
    //             endAngle: 90,
    //             offsetY: 10,
    //         },
    //     },
    //     grid: {
    //         padding: {
    //             bottom: -80,
    //         },
    //     },
    //     labels: labels,
    //     title: {
    //         text: "Risk Status Open vs Archived",
    //         align: "center",
    //     },
    //     tooltip: {
    //         enabled: true,
    //         fillSeriesColor: false,
    //         theme: 'none',
    //         style: {
    //             fontSize: '12px',
    //             fontFamily: 'Helvetica, Arial, sans-serif'
    //         },
    //         custom: function({
    //             series,
    //             seriesIndex,
    //             dataPointIndex,
    //             w
    //         }) {
    //             return '<div style="padding: 4px;">' +
    //                 w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
    //                 '</div>';
    //         }
    //     },
    //     responsive: [{
    //         breakpoint: 480,
    //         options: {
    //             chart: {
    //                 width: 200,
    //             },
    //             legend: {
    //                 position: "bottom",
    //             },
    //         },
    //     }],
    // })).render();
    if (!series || !labels || series.length === 0 || labels.length === 0) {
        console.error('Invalid chart data');
        document.getElementById(chartid).innerHTML = '<p class="text-center p-4">No risk status data available</p>';
        return;
    }

    // Status-based color scheme
    const statusColors = {
        'Open': '#EF4444', // Red
        'Closed': '#10B981', // Green
        'In Progress': '#F59E0B', // Amber
        'Mitigated': '#3B82F6', // Blue
        'Archived': '#6B7280' // Gray
    };

    const colors = labels.map(label => statusColors[label] || '#8B5CF6');

    // Filter out empty values
    const filteredSeries = [];
    const filteredLabels = [];
    series.forEach((value, index) => {
        if (value > 0) {
            filteredSeries.push(value);
            filteredLabels.push(labels[index]);
        }
    });

    // Create chart only if we have data
    if (filteredSeries.length === 0) {
        document.getElementById(chartid).innerHTML = '<p class="text-center p-4">No active risks to display</p>';
        return;
    }

    new ApexCharts(document.getElementById(chartid), {
        series: filteredSeries,
        labels: filteredLabels, // Now properly using filtered labels
        chart: {
            type: 'donut',
            height: 350,
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        colors: colors,
        plotOptions: {
            pie: {
                donut: {
                    labels: {
                        show: true,
                        name: {
                            show: true,
                            fontSize: '14px',
                            fontWeight: 600,
                            color: '#6B7280'
                        },
                        value: {
                            show: true,
                            fontSize: '20px',
                            fontWeight: 700
                        },
                        total: {
                            show: true,
                            label: 'TOTAL RISKS',
                            formatter: function(w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val, {
                seriesIndex,
                w
            }) {
                return `${w.config.labels[seriesIndex]}: ${val}`;
            },
            style: {
                fontSize: '12px',
                fontWeight: 500
            }
        },
        legend: {
            position: 'right',
            formatter: function(seriesName, opts) {
                return `${seriesName}: ${opts.w.globals.series[opts.seriesIndex]}`;
            }
        },
        tooltip: {
            y: {
                formatter: function(value, {
                    series,
                    seriesIndex,
                    w
                }) {
                    const total = series.reduce((a, b) => a + b, 0);
                    const percentage = Math.round((value / total) * 100);
                    return `${value} risks (${percentage}%)`;
                }
            }
        }
    }).render();
}

function RiskriskCategoriesChart(chartid, series, labels) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: series,
    //     chart: {
    //         type: 'donut',
    //         height: 350,
    //     },
    //     plotOptions: {
    //         pie: {
    //             startAngle: -90,
    //             endAngle: 90,
    //             offsetY: 10,
    //         },
    //     },
    //     grid: {
    //         padding: {
    //             bottom: -80,
    //         },
    //     },
    //     labels: labels,
    //     title: {
    //         text: "Risk Category",
    //         align: "center",
    //     },
    //     tooltip: {
    //         enabled: true,
    //         fillSeriesColor: false,
    //         theme: 'none',
    //         style: {
    //             fontSize: '12px',
    //             fontFamily: 'Helvetica, Arial, sans-serif'
    //         },
    //         custom: function({
    //             series,
    //             seriesIndex,
    //             dataPointIndex,
    //             w
    //         }) {
    //             return '<div style="padding: 4px;">' +
    //                 w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
    //                 '</div>';
    //         }
    //     },
    //     responsive: [{
    //         breakpoint: 480,
    //         options: {
    //             chart: {
    //                 width: 200,
    //             },
    //             legend: {
    //                 position: "bottom",
    //             },
    //         },
    //     }],
    // })).render();

    const colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];
    new ApexCharts(document.getElementById(chartid), {
        series: [{
            data: labels.map((label, i) => ({
                x: label,
                y: series[i]
            }))
        }],
        chart: {
            type: 'treemap',
            height: 350,
            toolbar: {
                show: false
            }
        },
        colors: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'],
        dataLabels: {
            enabled: true,
            formatter: function(text, op) {
                return [text, op.value]
            },
            style: {
                fontSize: '12px'
            }
        },
        title: {
            text: 'Risk Categories by Volume',
            align: 'center',
            style: {
                fontSize: '16px'
            }
        },
        tooltip: {
            y: {
                formatter: function(value) {
                    return value + " risks";
                }
            }
        }
    }).render();
}

function RiskriskUsersChart(chartid, series, labels) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: "Counts",
    //         data: series, // Single series of counts
    //     }, ],
    //     chart: {
    //         type: 'bar',
    //         height: 350,
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     plotOptions: {
    //         bar: {
    //             horizontal: false,
    //             columnWidth: '55%',
    //             endingShape: 'rounded',
    //         },
    //     },
    //     dataLabels: {
    //         enabled: false,
    //     },
    //     title: {
    //         text: 'Risk User',
    //         align: 'center',
    //     },
    //     stroke: {
    //         show: true,
    //         width: 2,
    //         colors: ['transparent'],
    //     },
    //     xaxis: {
    //         categories: labels, // Names as x-axis labels
    //     },
    //     yaxis: {
    //         title: {
    //             text: 'Counts',
    //         },
    //     },
    //     fill: {
    //         opacity: 1,
    //     },
    //     tooltip: {
    //         y: {
    //             formatter: function(val) {
    //                 return val + " counts"; // Tooltip for counts
    //             },
    //         },
    //     },
    // })).render();

    const colors = [
        '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
        '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'
    ];

    new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Risks",
            data: series
        }],
        chart: {
            type: 'bar',
            height: 350,
            stacked: false,
            toolbar: {
                show: false
            }
        },
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 4,
                dataLabels: {
                    position: 'center'
                }
            }
        },
        colors: ['#3B82F6'],
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val > 0 ? val : '';
            }
        },
        xaxis: {
            categories: labels
        }
    }).render();
}

function RiskriskRatingChart(chartid, series, labels) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: "Total",
    //         data: series,
    //     }, ],
    //     chart: {
    //         type: "bar",
    //         height: 350,
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     plotOptions: {
    //         bar: {
    //             horizontal: false,
    //             columnWidth: "55%",
    //             endingShape: "rounded",
    //         },
    //     },
    //     dataLabels: {
    //         enabled: false,
    //     },
    //     xaxis: {
    //         categories: labels, // Use ratings as categories
    //         title: {
    //             text: "Rating",
    //         },
    //     },
    //     yaxis: {
    //         title: {
    //             text: "Total",
    //         },
    //     },
    //     tooltip: {
    //         y: {
    //             formatter: function(val) {
    //                 return val + " counts"; // Tooltip shows total
    //             },
    //         },
    //     },
    //     title: {
    //         text: "Rating vs Total",
    //         align: "center",
    //     },
    // })).render();

    const riskColors = {
        'Critical': '#EF4444',
        'High': '#F97316',
        'Medium': '#F59E0B',
        'Low': '#10B981',
        'Negligible': '#6B7280'
    };


    // Map colors based on risk levels or use default
    const colors = labels.map(label => riskColors[label] || '#3B82F6');

    return new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Risk Count",
            data: series
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeout',
                speed: 800,
                animateGradually: {
                    enabled: true,
                    delay: 150
                }
            }
        },
        colors: colors,
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '45%',
                distributed: true,
                dataLabels: {
                    position: 'top',
                    hideOverflowingLabels: true
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val) {
                return val > 0 ? val : '';
            },
            style: {
                fontSize: '12px',
                fontWeight: 600,
                colors: ['#111827']
            },
            offsetY: -20,
            dropShadow: {
                enabled: false
            }
        },
        xaxis: {
            categories: labels,
            labels: {
                style: {
                    fontSize: '13px',
                    fontWeight: 600,
                    fontFamily: 'Inter, sans-serif'
                }
            },
            axisBorder: {
                show: true,
                color: '#E5E7EB'
            },
            axisTicks: {
                show: true,
                color: '#E5E7EB'
            }
        },
        yaxis: {
            title: {
                text: "Number of Risks",
                style: {
                    fontSize: '13px',
                    fontWeight: 600,
                    color: '#6B7280'
                }
            },
            labels: {
                style: {
                    fontSize: '12px',
                    colors: '#6B7280'
                }
            },
            min: 0,
            forceNiceScale: true
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4,
            padding: {
                top: 20,
                right: 20
            }
        },
        tooltip: {
            enabled: true,
            style: {
                fontSize: '14px',
                fontFamily: 'Inter, sans-serif'
            },
            y: {
                formatter: function(val) {
                    return `${val} risks`;
                },
                title: {
                    formatter: function() {
                        return 'Count';
                    }
                }
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                chart: {
                    height: 350
                },
                plotOptions: {
                    bar: {
                        columnWidth: '55%'
                    }
                },
                dataLabels: {
                    style: {
                        fontSize: '11px'
                    }
                }
            }
        }]
    }).render();
}
</script>