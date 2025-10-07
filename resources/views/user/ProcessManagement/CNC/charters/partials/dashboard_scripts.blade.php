<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(isset($charters_summary['charters_summary']))
        var category_charters_counts = <?php echo json_encode($charters_summary['charters_summary']['category_charters_counts']); ?>;
        CharterTypeCountBarChart('charter-type-chart', category_charters_counts);
        var category_charters_counts = <?php echo json_encode($charters_summary['charters_summary']['department_charters_counts_summary']); ?>;
        let DepartmentWiseCharterLabels = category_charters_counts.map(item => item.dept_name);
        let DepartmentWiseCharterSeries = category_charters_counts.map(item => item.total_charters);
        DepartmentWiseCharterChart('department-charter-chart', DepartmentWiseCharterSeries, DepartmentWiseCharterLabels);
        @endif
    });


    function CharterTypeCountBarChart(chartid, series) {
        window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
            series: [{
                name: "sales",
                data: series
            }],
            chart: {
                type: 'bar',
                height: 380
            },
            xaxis: {
                type: 'category',
            },
            title: {
                text: 'Charter Category Wise Count',
            },
        })).render();
    }

    function DepartmentWiseCharterChart(chartid, series, labels) {
        window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
            series: series,
            chart: {
                type: 'donut',
                height: 380,
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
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
                                label: 'Total Charters',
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
                text: 'Charters by Department',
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
</script>