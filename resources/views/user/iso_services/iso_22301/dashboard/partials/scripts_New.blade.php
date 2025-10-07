<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(!empty($DashboardData['SOA_Total_VS_Applicable']))
    var category_documents_counts = <?php echo json_encode($DashboardData['SOA_Total_VS_Applicable']); ?>;
    TotalVSApplicableBarChart('Total_VS_Applicable-Chart', category_documents_counts);
    @endif
    @if(!empty($DashboardData['implementation_status']))
    var implementation_status = <?php echo json_encode($DashboardData['implementation_status']); ?>;
    let implementation_statusLabels = implementation_status.map(item => item.implementation_status);
    let implementation_statusSeries = implementation_status.map(item => item.count);
    ImplementationStatusChart('implementation_status-Chart', implementation_statusSeries,
        implementation_statusLabels);
    @endif
    @if(!empty($DashboardData['type_of_control']))
    var type_of_control = <?php echo json_encode($DashboardData['type_of_control']); ?>;
    TypeOfControlChart('type_of_control-Chart', type_of_control);
    @endif

    @if(!empty($DashboardData['policy_count']))
    var policy_count = <?php echo json_encode($DashboardData['policy_count']); ?>;
    let policy_countLabels = policy_count.map(item => item.control_category);
    let policy_countSeries = policy_count.map(item => item.policy_count);

    PolicyCountChart('policy_count-Chart', policy_countSeries, policy_countLabels);
    @endif

});


function TotalVSApplicableBarChart(chartid, series) {
    // var categories = series.map(item => item.control_category);
    // var totalControls = series.map(item => item.total_controls);
    // var applicableControls = series.map(item => parseInt(item.applicable_controls));
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: 'Total Controls',
    //         data: totalControls
    //     }, {
    //         name: 'Applicable Controls',
    //         data: applicableControls
    //     }],
    //     chart: {
    //         type: 'bar',
    //         height: 380,
    //         toolbar: {
    //             show: true
    //         },
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     plotOptions: {
    //         bar: {
    //             horizontal: false,
    //             dataLabels: {
    //                 position: 'top',
    //             },
    //         }
    //     },
    //     colors: ['#008FFB', '#00E396'], // Blue for total, green for applicable
    //     dataLabels: {
    //         enabled: true,
    //         offsetX: -6,
    //         style: {
    //             fontSize: '12px',
    //             colors: ['#000'] // Black text for better visibility
    //         },
    //         formatter: function(val) {
    //             return val; // You can format this if needed
    //         }
    //     },
    //     stroke: {
    //         show: true,
    //         width: 1,
    //         colors: ['#fff']
    //     },
    //     tooltip: {
    //         shared: true,
    //         intersect: false,
    //         y: {
    //             formatter: function(val) {
    //                 return val + " controls";
    //             }
    //         }
    //     },
    //     xaxis: {
    //         categories: categories,
    //         title: {
    //             text: 'Number of Controls'
    //         }
    //     },
    //     yaxis: {
    //         title: {
    //             text: 'Control Categories'
    //         }
    //     },
    //     legend: {
    //         position: 'top',
    //         horizontalAlign: 'center',
    //     }
    // })).render();

    try {
        // First verify the chart container exists
        const chartElement = document.getElementById(chartid);
        if (!chartElement) {
            console.error('Chart container not found:', chartid);
            return;
        }

        // Verify data is in correct format
        if (!Array.isArray(series)) {
            console.error('Series data must be an array');
            return;
        }

        // Prepare data safely
        const categories = [];
        const totalControls = [];
        const applicableControls = [];

        series.forEach(item => {
            if (item && item.control_category) {
                categories.push(String(item.control_category));
                totalControls.push(Number(item.total_controls) || 0);
                applicableControls.push(Number(item.applicable_controls) || 0);
            }
        });

        if (categories.length === 0) {
            console.error('No valid data found');
            return;
        }

        const options = {
            series: [{
                name: 'Total Controls',
                data: totalControls
            }, {
                name: 'Applicable Controls',
                data: applicableControls
            }],
            chart: {
                type: 'bar',
                height: 380,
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
                    horizontal: false,
                    borderRadius: 4,
                    columnWidth: '70%',
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            colors: ['#3A86FF', '#00E396'],
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '12px',
                    colors: ['#fff']
                }
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            yaxis: {
                title: {
                    text: 'Number of Controls'
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " controls";
                    }
                }
            }
        };

        // Destroy previous chart instance if exists
        if (window.apexCharts && window.apexCharts[chartid]) {
            window.apexCharts[chartid].destroy();
        }

        // Create and render chart
        const chart = new ApexCharts(chartElement, options);
        chart.render();

        // Store reference for future cleanup
        window.apexCharts = window.apexCharts || {};
        window.apexCharts[chartid] = chart;

    } catch (error) {
        console.error('Error creating chart:', error);
    }
}

function ImplementationStatusChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'pie',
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
                            label: 'Total Implementation Status',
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
            text: 'Implementation Status',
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

function TypeOfControlChart(chartid, series) {
    var type_of_control = series.map(item => item.type_of_control);
    var confidentiality_yes_count = series.map(item => item.confidentiality_yes_count);
    var integrity_yes_count = series.map(item => parseInt(item.integrity_yes_count));
    var applicable_yes_count = series.map(item => parseInt(item.applicable_yes_count));
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: 'Confidentiality',
            data: confidentiality_yes_count
        }, {
            name: 'Integrity',
            data: integrity_yes_count
        }, {
            name: 'Availability',
            data: applicable_yes_count
        }],
        chart: {
            type: 'bar',
            height: 380,
            toolbar: {
                show: true
            },
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                dataLabels: {
                    position: 'top',
                },
            }
        },
        colors: ['#008FFB', '#00E396', '#FEB019'], // Blue for total, green for applicable
        dataLabels: {
            enabled: true,
            offsetX: -6,
            style: {
                fontSize: '12px',
                colors: ['#000'] // Black text for better visibility
            },
            formatter: function(val) {
                return val; // You can format this if needed
            }
        },
        stroke: {
            show: true,
            width: 1,
            colors: ['#fff']
        },
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function(val) {
                    return val + " controls";
                }
            }
        },
        xaxis: {
            categories: type_of_control,
            title: {
                text: 'Number of Controls'
            }
        },
        yaxis: {
            title: {
                text: 'Type of Control'
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'center',
        }
    })).render();
}

function PolicyCountChart(chartid, series, labels) {
    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: [{
            data: series
        }],
        chart: {
            type: 'bar',
            height: 380,
            toolbar: {
                show: false // This hides the toolbar
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                borderRadiusApplication: 'end',
                horizontal: false,
            }
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: labels,
        }
    })).render();
}
</script>
<script>
$(document).ready(function() {
    $('.count-link').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var url = $(this).data('url');

        // Open in a popup window
        var popup = window.open(url, 'detailsPopup', 'width=1000,height=600,scrollbars=yes');

        // Auto-close after 10 minutes
        setTimeout(function() {
            if (popup && !popup.closed) {
                popup.close();
            }
        }, 600000); // 10 minutes in milliseconds
    });
});
</script>