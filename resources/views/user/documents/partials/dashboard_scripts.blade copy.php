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