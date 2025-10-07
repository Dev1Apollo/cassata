<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(isset($documents_summary['documents_summary']))
    var category_documents_counts =
        <?php echo json_encode($documents_summary['documents_summary']['category_documents_counts']); ?>;
    DocumentTypeCountBarChart('document-type-chart', category_documents_counts);
    var category_documents_counts =
        <?php echo json_encode($documents_summary['documents_summary']['department_documents_counts_summary']); ?>;
    let DepartmentWiseDocumentLabels = category_documents_counts.map(item => item.dept_name);
    let DepartmentWiseDocumentSeries = category_documents_counts.map(item => item.total_documents);
    DepartmentWiseDocumentChart('department-document-chart', DepartmentWiseDocumentSeries,
        DepartmentWiseDocumentLabels);
    @endif
});


function DocumentTypeCountBarChart(chartid, series) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         name: "sales",
    //         data: series
    //     }],
    //     chart: {
    //         type: 'bar',
    //         height: 380,
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     xaxis: {
    //         type: 'category',
    //     },
    //     title: {
    //         text: 'Document Category Wise Count',
    //     },
    // })).render();

    const categories = series.map(item => item.category_name || item.x);
    const counts = series.map(item => item.count || item.y);

    return new ApexCharts(document.getElementById(chartid), {
        series: [{
            name: "Documents",
            data: counts
        }],
        chart: {
            type: 'bar',
            height: 500,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800,
                animateGradually: {
                    enabled: true,
                    delay: 150
                }
            }
        },
        colors: [
            '#3A86FF', '#4CC9F0', '#4361EE', '#7209B7',
            '#F72585', '#B5179E', '#560BAD', '#480CA8',
            '#4895EF', '#4CC9F0'
        ],
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '55%',
                distributed: true,
                dataLabels: {
                    position: 'top',
                    hideOverflowingLabels: true
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: (val) => val,
            offsetY: -20,
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#2d3748']
            },
            background: {
                enabled: false
            }
        },
        xaxis: {
            categories: categories,
            labels: {
                style: {
                    fontSize: '12px',
                    fontWeight: 600,
                    colors: '#4a5568'
                },
                trim: true,
                maxHeight: 120
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        },
        yaxis: {
            title: {
                text: "Number of Documents",
                style: {
                    color: '#4a5568',
                    fontSize: '13px',
                    fontWeight: 600
                }
            },
            labels: {
                style: {
                    colors: '#718096',
                    fontSize: '12px'
                }
            }
        },
        tooltip: {
            enabled: true,
            style: {
                fontSize: '14px',
                fontFamily: 'inherit'
            },
            y: {
                formatter: function(val) {
                    return val + (val === 1 ? " document" : " documents");
                }
            }
        },
        grid: {
            borderColor: '#e2e8f0',
            strokeDashArray: 4,
            padding: {
                top: 20,
                right: 20,
                bottom: 0,
                left: 20
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                plotOptions: {
                    bar: {
                        columnWidth: '60%',
                        borderRadius: 6
                    }
                },
                dataLabels: {
                    style: {
                        fontSize: '10px'
                    }
                }
            }
        }]
    }).render();
}

function DepartmentWiseDocumentChart(chartid, series, labels) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: series,
    //     chart: {
    //         type: 'donut',
    //         height: 380,
    //         animations: {
    //             enabled: true,
    //             easing: 'easeinout',
    //             speed: 800
    //         },
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     labels: labels,
    //     dataLabels: {
    //         enabled: true,
    //         style: {
    //             fontSize: '12px',
    //             fontFamily: 'Helvetica, Arial, sans-serif',
    //             colors: ['#fff']
    //         },
    //         background: {
    //             enabled: false
    //         },
    //         dropShadow: {
    //             enabled: false
    //         }
    //     },
    //     stroke: {
    //         show: false,
    //         width: 0
    //     },
    //     plotOptions: {
    //         pie: {
    //             donut: {
    //                 labels: {
    //                     show: true,
    //                     total: {
    //                         show: true,
    //                         showAlways: true,
    //                         label: 'Total Documents',
    //                         fontSize: '16px',
    //                         fontFamily: 'Helvetica, Arial, sans-serif',
    //                         fontWeight: 600
    //                     }
    //                 }
    //             }
    //         }
    //     },
    //     tooltip: {
    //         enabled: true,
    //         fillSeriesColor: false,
    //         theme: 'none',
    //         style: {
    //             fontSize: '14px',
    //             fontFamily: 'Helvetica, Arial, sans-serif'
    //         },
    //         custom: function({
    //             series,
    //             seriesIndex,
    //             dataPointIndex,
    //             w
    //         }) {
    //             return '<div style="padding: 6px 10px; font-weight: 600;">' +
    //                 w.globals.labels[seriesIndex] + ': ' + series[seriesIndex] +
    //                 '</div>';
    //         }
    //     },
    //     legend: {
    //         position: 'right',
    //         horizontalAlign: 'center',
    //         fontSize: '14px',
    //         itemMargin: {
    //             horizontal: 8,
    //             vertical: 4
    //         }
    //     },
    //     responsive: [{
    //         breakpoint: 480,
    //         options: {
    //             chart: {
    //                 width: 200
    //             },
    //             legend: {
    //                 position: 'bottom'
    //             },
    //             plotOptions: {
    //                 pie: {
    //                     donut: {
    //                         labels: {
    //                             show: false
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }],
    //     title: {
    //         text: 'Documents by Department',
    //         align: 'center',
    //         style: {
    //             fontSize: '18px',
    //             fontWeight: 'bold',
    //             fontFamily: 'Helvetica, Arial, sans-serif',
    //             color: '#333'
    //         }
    //     }
    // })).render();

    window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'donut',
            height: 300,
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 1000
            },
            toolbar: {
                show: false
            }
        },
        labels: labels,
        //colors: [ /* insert improved color array from above */ ],
        colors: [
            '#5f3dc4', // soft violet
            '#9775fa', // pastel purple
            '#3a86ff', // blue
            '#00b4d8', // cyan
            '#80ed99', // mint
            '#fca311', // orange
            '#ef476f', // pinkish red
            '#ffd166', // soft yellow
            '#06d6a0', // green
            '#118ab2' // deep blue
        ],
        dataLabels: {
            enabled: true,
            dropShadow: {
                enabled: false
            },
            style: {
                fontSize: '13px',
                fontWeight: '500'
            }
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        name: {
                            show: true,
                            fontSize: '14px',
                            fontWeight: 500
                        },
                        value: {
                            show: true,
                            fontSize: '14px',
                            fontWeight: 600
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '15px',
                            fontWeight: 700
                        }
                    }
                }
            }
        },
        tooltip: {
            theme: 'light',
            style: {
                fontSize: '13px',
                fontFamily: 'inherit'
            }
        },
        legend: {
            position: 'right',
            fontSize: '13px',
            markers: {
                radius: 12
            },
            labels: {
                colors: '#333'
            }
        }
    })).render();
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