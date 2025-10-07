<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(!empty($dashboard['typeCountForPie']))
        var typeCountForPie = <?php echo json_encode($dashboard['typeCountForPie'] ?? []); ?>;
        console.log(typeCountForPie);
        ReportTypeCountPieChart('report-type-pie-chart', typeCountForPie);
        @endif
        @if(!empty($dashboard['vulnerabilitieCountForPie']))
        var vulnerabilitieCountForPie = <?php echo json_encode($dashboard['vulnerabilitieCountForPie']); ?>;
        vulnerabilitiePieChart('vulnerabilitie-pie-chart', vulnerabilitieCountForPie);
        @endif

        @if(!empty($dashboard['riskCountForPie']))
        var riskCountForPie = <?php echo json_encode($dashboard['riskCountForPie']); ?>;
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


    // function vulnerabilitiePieChart(chartid, data) {
    //     let series = data.map(item => item.cnt); // Extract count values
    //     let labels = data.map(item => item.severity_level); // Extract severity levels

    //     // Define color mapping for severity levels
    //     const colorMap = {
    //         "Informational": "#A9D0BE",
    //         "Critical": "#FF0000",
    //         "High": "#ED7D31",
    //         "Medium": "#FFC000",
    //         "Low": "#008000"
    //     };

    //     // Generate colors array in order of labels
    //     let colors = labels.map(label => colorMap[label] || "#CCCCCC"); // fallback color if label doesn't match

    //     window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //         series: series,
    //         chart: {
    //             type: 'pie',
    //             height: 380,
    //         },
    //         labels: labels,
    //         colors: colors,
    //         tooltip: {
    //             enabled: true,
    //             fillSeriesColor: true,
    //             style: {
    //                 fontSize: '12px',
    //                 fontFamily: 'Helvetica, Arial, sans-serif'
    //             },
    //             theme: 'none',
    //             custom: function({
    //                 series,
    //                 seriesIndex,
    //                 dataPointIndex,
    //                 w
    //             }) {
    //                 return '<div style="padding: 4px;">' +
    //                     w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
    //                     '</div>';
    //             }
    //         },
    //         dataLabels: {
    //             enabled: true,
    //             style: {
    //                 colors: ['#fff'],
    //             },
    //             background: {
    //                 enabled: false,
    //             },
    //             dropShadow: {
    //                 enabled: false
    //             }
    //         },
    //         stroke: {
    //             show: false,
    //         },
    //         states: {
    //             hover: {
    //                 filter: {
    //                     type: 'none',
    //                 }
    //             }
    //         },
    //         legend: {
    //             labels: {
    //                 useSeriesColors: true,
    //             }
    //         },
    //         responsive: [{
    //             breakpoint: 480,
    //             options: {
    //                 chart: {
    //                     width: 200
    //                 },
    //                 legend: {
    //                     position: 'bottom'
    //                 }
    //             }
    //         }],
    //         title: {
    //             text: 'Vulnerability Severity',
    //             align: 'center'
    //         }
    //     })).render();
    // }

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



    // function RiskPieChart(chartid, data) {
    //     let series = data.map(item => item.cnt); // Extract count values
    //     let labels = data.map(item => item.risk_level); // Extract risk levels

    //     // Define color mapping for risk levels
    //     const colorMap = {
    //         "Critical": "#FF0000",
    //         "High": "#ED7D31",
    //         "Medium": "#FFC000",
    //         "Low": "#008000"
    //     };

    //     // Generate colors array in order of labels
    //     let colors = labels.map(label => colorMap[label] || "#CCCCCC"); // fallback color if label doesn't match

    //     window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //         series: series,
    //         chart: {
    //             type: 'pie',
    //             height: 380,
    //         },
    //         labels: labels,
    //         colors: colors,
    //         tooltip: {
    //             enabled: true,
    //             fillSeriesColor: true,
    //             style: {
    //                 fontSize: '12px',
    //                 fontFamily: 'Helvetica, Arial, sans-serif'
    //             },
    //             theme: 'none',
    //             custom: function({
    //                 series,
    //                 seriesIndex,
    //                 dataPointIndex,
    //                 w
    //             }) {
    //                 return '<div style="padding: 4px;">' +
    //                     w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
    //                     '</div>';
    //             }
    //         },
    //         dataLabels: {
    //             enabled: true,
    //             style: {
    //                 colors: ['#fff'],
    //             },
    //             background: {
    //                 enabled: false,
    //             },
    //             dropShadow: {
    //                 enabled: false
    //             }
    //         },
    //         stroke: {
    //             show: false,
    //         },
    //         states: {
    //             hover: {
    //                 filter: {
    //                     type: 'none',
    //                 }
    //             }
    //         },
    //         legend: {
    //             labels: {
    //                 useSeriesColors: true,
    //             }
    //         },
    //         responsive: [{
    //             breakpoint: 480,
    //             options: {
    //                 chart: {
    //                     width: 200
    //                 },
    //                 legend: {
    //                     position: 'bottom'
    //                 }
    //             }
    //         }],
    //         title: {
    //             text: 'Risk',
    //             align: 'center'
    //         }
    //     })).render();
    // }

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
</script>