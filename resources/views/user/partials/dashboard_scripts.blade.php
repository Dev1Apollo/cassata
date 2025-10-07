<script>
document.addEventListener("DOMContentLoaded", function() {
    // Generate consistent color from string
    // function generateColor(str) {
    //     let hash = 0;
    //     for (let i = 0; i < str.length; i++) {
    //         hash = str.charCodeAt(i) + ((hash << 5) - hash);
    //     }
    //     let color = '#';
    //     for (let i = 0; i < 3; i++) {
    //         const value = (hash >> (i * 8)) & 0xFF;
    //         color += ('00' + value.toString(16)).substr(-2);
    //     }
    //     return color;
    // }

    function generateColorJS(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            hash = str.charCodeAt(i) + ((hash << 5) - hash);
        }
        let color = '#';
        for (let i = 0; i < 3; i++) {
            const value = (hash >> (i * 8)) & 0xFF;
            color += ('00' + value.toString(16)).substr(-2);
        }
        return color;
    }

    // Use this for any client-side color generation
    document.querySelectorAll('.generate-color').forEach(el => {
        const text = el.textContent || el.dataset.text;
        el.style.backgroundColor = generateColorJS(text);
    });

    // Initialize all charts
    function initializeCharts() {
        @if(isset($users_summary['departments_summary']))
        var dept_count = <?php echo json_encode($users_summary['departments_summary']['dept_count'] ?? []); ?>;
        var dept_name = <?php echo json_encode($users_summary['departments_summary']['dept_name'] ?? []); ?>;
        if (dept_count.length && dept_name.length) {
            createDepartmentChart('user-department-chart', dept_count, dept_name);
            // ColumnwithRotatedLabelsChart('user-department-chart', dept_count, dept_name)
            // drawCassataDepartmentChart('user-department-chart', dept_count, dept_name);
        }
        @endif
        @if(isset($documents_summary['documents_summary']['category_documents_counts']))
        var category_documents_counts =
            <?php echo json_encode($documents_summary['documents_summary']['category_documents_counts'] ?? []); ?>;
        if (category_documents_counts.length) {
            createDocumentTypeChart('document-type-chart', category_documents_counts);
        }
        @endif



        @if(isset($documents_summary['documents_summary']['department_documents_counts_summary']))
        var dept_docs_counts =
            <?php echo json_encode($documents_summary['documents_summary']['department_documents_counts_summary'] ?? []); ?>;
        if (dept_docs_counts.length) {
            let deptDocLabels = dept_docs_counts.map(item => item.dept_name);
            let deptDocSeries = dept_docs_counts.map(item => item.total_documents);
            DepartmentWiseDocumentChart('department-document-chart', deptDocSeries, deptDocLabels);
        }
        @endif

        @if(isset($risk_summary['risk_summary']['actions_summary']))
        var actions_summary =
            <?php echo json_encode($risk_summary['risk_summary']['actions_summary'] ?? []); ?>;
        if (actions_summary.length) {
            actions_summary.sort((a, b) => a.count - b.count);
            let actionCategories = actions_summary.map(item => item.name);
            let actionSeries = actions_summary.map(item => item.count);
            ActionRequiredPyramidChart('action-required-pyramid-chart', actionSeries, actionCategories);
        }
        @endif

        @if(isset($risk_summary['risk_summary']['actions_summary']))
        var risk_categories_summary =
            <?php echo json_encode($risk_summary['risk_summary']['categories_summary']); ?>;
        let risk_categories_labels = risk_categories_summary.map(item => item.name);
        let risk_categories_series = risk_categories_summary.map(item => item.count);
        RiskriskCategoriesChart('risk-category-semi-donut-chart', risk_categories_series,
            risk_categories_labels);
        @endif

        @if(isset($risk_summary['risk_summary']['status_summary']))
        var risk_status_summary = <?php echo json_encode($risk_summary['risk_summary']['status_summary']); ?>;
        let risk_labels = risk_status_summary.map(item => item.name);
        let risk_series = risk_status_summary.map(item => item.count);
        RiskStatusChart('risk-status-Semi Donut-chart', risk_series, risk_labels);
        @endif

        @if(isset($risk_summary['risk_summary']['risk_ratings_summary']))
        var risk_rating_summary =
            <?php echo json_encode($risk_summary['risk_summary']['risk_ratings_summary']); ?>;
        let risk_rating_labels = risk_rating_summary.map(item => item.name);
        let risk_rating_series = risk_rating_summary.map(item => item.count);
        RiskriskRatingChart('risk-rating-bar-chart', risk_rating_series, risk_rating_labels);
        @endif

        @if(isset($risk_summary['risk_summary']['users_summary']))
        var risk_users_summary = <?php echo json_encode($risk_summary['risk_summary']['users_summary']); ?>;
        let risk_users_labels = risk_users_summary.map(item => item.name);
        let risk_users_series = risk_users_summary.map(item => item.count);
        RiskriskUsersChart('Risk-user-pyramid-chart', risk_users_series, risk_users_labels);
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
        // Initialize other charts similarly...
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
        //     // 	enabled: true,
        //     // 	formatter: function(val, opt) {
        //     // 		return opt.w.globals.labels[opt.dataPointIndex]; // Show category name
        //     // 	},
        //     // 	style: {
        //     // 		colors: seriesData.map(value => value === 0 || value === null || value === '' ? '#000000' : '#FFFFFF'), // Dark color for blank data, white otherwise
        //     // 	},
        //     // 	dropShadow: {
        //     // 		enabled: true,
        //     // 	},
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

        // Professional color schemes (choose one)

        // Option 1: Sequential Red (for urgency)
        // const colors = ['#ffcccc', '#ff9999', '#ff6666', '#ff3333', '#ff0000', '#cc0000', '#990000', '#660000'];
        const colors = ['#660000', '#990000', '#cc0000', '#ff0000', '#ff3333', '#ff6666', '#ff9999', '#ffcccc'];

        // Option 2: Blue-Gradient (professional)
        //const colors = ['#E1F5FE', '#B3E5FC', '#81D4FA', '#4FC3F7', '#29B6F6', '#039BE5', '#0288D1', '#0277BD'];

        // Option 3: Traffic Light (status-based)
        // const colors = ['#4CAF50', '#8BC34A', '#CDDC39', '#FFEB3B', '#FFC107', '#FF9800', '#FF5722', '#F44336'];

        // Option 4: Corporate Purple (elegant)
        // const colors = ['#F3E5F5', '#E1BEE7', '#CE93D8', '#BA68C8', '#AB47BC', '#9C27B0', '#8E24AA', '#7B1FA2'];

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


    function drawCassataDepartmentChart(elementId, dept_count, dept_name) {
        const cassataColors = ['#fff6a5', '#b8eecf', '#ffb7b2', '#c9eddc', '#ffd6c0', '#e3e0cc'];
        new ApexCharts(document.getElementById(elementId), {
            series: [{
                name: 'Users',
                data: dept_count
            }],
            chart: {
                type: 'bar',
                height: 330,
                toolbar: {
                    show: false
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 1000
                }
            },
            colors: cassataColors,
            plotOptions: {
                bar: {
                    borderRadius: 10,
                    columnWidth: '45%',
                    distributed: true,
                }
            },
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '13px',
                    fontWeight: '600',
                    colors: ['#3c3c3c']
                }
            },
            xaxis: {
                categories: dept_name,
                labels: {
                    style: {
                        fontSize: '13px',
                        fontWeight: 600,
                        colors: '#4b4b4b'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '13px',
                        fontWeight: 600,
                        colors: '#4b4b4b'
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + ' users';
                    }
                },
                style: {
                    fontSize: '14px'
                }
            },
            grid: {
                borderColor: 'rgba(0, 0, 0, 0.05)'
            }
        }).render();
    }


    // function ColumnwithRotatedLabelsChart(chartid, dept_count, dept_name) {
    //     const cassataColors = ['#fff6a5', '#b8eecf', '#ffb7b2', '#c9eddc', '#ffd6c0', '#e3e0cc'];
    //     window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //         series: [{
    //             name: 'Department',
    //             data: dept_count
    //         }],
    //         chart: {
    //             height: 310,
    //             type: 'bar',
    //             animations: {
    //                 enabled: true,
    //                 easing: 'easeinout',
    //                 speed: 1100,
    //                 dynamicAnimation: {
    //                     enabled: true,
    //                     speed: 750
    //                 }
    //             },
    //             toolbar: {
    //                 show: false
    //             },
    //             background: 'transparent'
    //         },
    //         //colors: ["#ba5370", "#fa709a", "#a18cd1", "#61a3fe", "#e9c46a", "#6ec6ca"],
    //         colors: cassataColors,
    //         // plotOptions: {
    //         //     bar: {
    //         //         borderRadius: 8,
    //         //         columnWidth: "56%",
    //         //         distributed: true,
    //         //     }
    //         // },
    //         // dataLabels: {
    //         //     enabled: true,
    //         //     style: {
    //         //         fontSize: '1.1rem',
    //         //         fontWeight: '700',
    //         //         colors: ["#333"]
    //         //     }
    //         // },
    //         plotOptions: {
    //             bar: {
    //                 borderRadius: 9,
    //                 columnWidth: "48%"
    //             }
    //         },
    //         dataLabels: {
    //             style: {
    //                 colors: ['#825a45']
    //             }
    //         },
    //         fill: {
    //             type: 'gradient',
    //             gradient: {
    //                 shadeIntensity: 0.19,
    //                 opacityFrom: 0.97,
    //                 opacityTo: 1
    //             }
    //         }
    //         xaxis: {
    //             categories: dept_name,
    //             labels: {
    //                 style: {
    //                     fontWeight: 600,
    //                     fontSize: "1rem",
    //                     colors: "#8d99ae"
    //                 }
    //             }
    //         },
    //         yaxis: {
    //             show: false,
    //         },
    //         tooltip: {
    //             theme: "light"
    //         },
    //         grid: {
    //             show: false
    //         }
    //     })).render();
    // }


    // Chart creation functions
    // function createDepartmentChart(elementId, seriesData, categories) {
    //     return new ApexCharts(document.getElementById(elementId), {
    //         series: [{
    //             name: 'Users',
    //             data: seriesData
    //         }],
    //         chart: {
    //             type: 'bar',
    //             height: '100%',
    //             toolbar: {
    //                 show: false
    //             },
    //             animations: {
    //                 enabled: true,
    //                 easing: 'easeinout',
    //                 speed: 800
    //             }
    //         },
    //         colors: ['#5f3dc8', '#7950f2', '#845ef7', '#9775fa', '#b197fc'],
    //         plotOptions: {
    //             bar: {
    //                 borderRadius: 8,
    //                 columnWidth: '45%',
    //                 distributed: true,
    //                 dataLabels: {
    //                     position: 'top',
    //                     style: {
    //                         colors: ['#fff'],
    //                         fontSize: '12px'
    //                     }
    //                 }
    //             }
    //         },
    //         dataLabels: {
    //             enabled: true,
    //             formatter: function(val) {
    //                 return val;
    //             },
    //             offsetY: -20,
    //             style: {
    //                 fontSize: '12px',
    //                 fontFamily: 'inherit'
    //             }
    //         },
    //         xaxis: {
    //             categories: categories,
    //             labels: {
    //                 style: {
    //                     fontSize: '12px',
    //                     fontFamily: 'inherit'
    //                 }
    //             }
    //         },
    //         yaxis: {
    //             labels: {
    //                 style: {
    //                     fontSize: '12px',
    //                     fontFamily: 'inherit'
    //                 }
    //             }
    //         },
    //         grid: {
    //             borderColor: 'rgba(0,0,0,0.05)'
    //         },
    //         tooltip: {
    //             style: {
    //                 fontSize: '14px',
    //                 fontFamily: 'inherit'
    //             },
    //             y: {
    //                 formatter: function(val) {
    //                     return val + " users";
    //                 }
    //             }
    //         }
    //     }).render();
    // }

    function createDepartmentChart(elementId, seriesData, categories) {
        return new ApexCharts(document.getElementById(elementId), {
            chart: {
                type: 'pie',
                height: 350,
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                    animateGradually: {
                        enabled: true,
                        delay: 150
                    },
                    dynamicAnimation: {
                        enabled: true,
                        speed: 350
                    }
                },
                toolbar: {
                    show: false
                }
            },
            series: seriesData,
            labels: categories,
            colors: [
                '#d9534f', // soft red (Total Users)
                '#7b6cd9', // soft violet (Active Users)
                '#6c757d', // muted dark grey-blue (Department)
                '#ffc107', // soft amber (HR / Others)
                '#20c997', // soft teal (IT)
                '#5bc0de', // light blue (Finance)
                '#f0ad4e', // warm orange (Admin)
                '#e83e8c', // muted pink (Sales)
                '#6f42c1', // soft purple (R&D)
                '#96f2d7' // mint green (Support/Test)
            ],
            // legend: {
            //     position: 'bottom',
            //     fontSize: '13px',
            //     fontWeight: 500
            // },
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '13px',
                    fontWeight: 'bold',
                    colors: ['#fff']
                },
                dropShadow: {
                    enabled: true,
                    top: 1,
                    left: 1,
                    blur: 2,
                    opacity: 0.5
                },
                formatter: function(val, opts) {
                    return `${opts.w.config.series[opts.seriesIndex]} users`;
                }
            },
            tooltip: {
                fillSeriesColor: false,
                theme: 'light',
                y: {
                    formatter: function(val) {
                        return val + " users";
                    }
                }
            },
            legend: {
                position: 'right',
                horizontalAlign: 'center',
                fontSize: '13px',
                fontWeight: 500,
                offsetY: 0,
                offsetX: 0,
                itemMargin: {
                    vertical: 4
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        }).render();
    }

    function createDocumentTypeChart(elementId, seriesData) {
        // return new ApexCharts(document.getElementById(elementId), {
        //     series: [{
        //         name: "Documents",
        //         data: seriesData
        //     }],
        //     chart: {
        //         type: 'bar',
        //         height: 350,
        //         toolbar: {
        //             show: false
        //         },
        //         animations: {
        //             enabled: true,
        //             easing: 'easeinout',
        //             speed: 1000
        //         }
        //     },
        //     // colors: [ /* insert improved color array */ ],
        //     colors: [
        //         '#5f3dc4', // soft violet
        //         '#9775fa', // pastel purple
        //         '#3a86ff', // blue
        //         '#00b4d8', // cyan
        //         '#80ed99', // mint
        //         '#fca311', // orange
        //         '#ef476f', // pinkish red
        //         '#ffd166', // soft yellow
        //         '#06d6a0', // green
        //         '#118ab2' // deep blue
        //     ],
        //     plotOptions: {
        //         bar: {
        //             borderRadius: 6,
        //             columnWidth: '45%',
        //             distributed: true,
        //             dataLabels: {
        //                 position: 'top'
        //             }
        //         }
        //     },
        //     dataLabels: {
        //         enabled: true,
        //         formatter: val => val,
        //         style: {
        //             fontSize: '12px',
        //             fontWeight: 500
        //         }
        //     },
        //     xaxis: {
        //         type: 'category',
        //         labels: {
        //             style: {
        //                 fontSize: '13px',
        //                 fontWeight: 500
        //             }
        //         }
        //     },
        //     yaxis: {
        //         title: {
        //             text: "Documents",
        //             style: {
        //                 fontSize: '13px',
        //                 fontWeight: 600
        //             }
        //         }
        //     },
        //     tooltip: {
        //         theme: 'light',
        //         style: {
        //             fontSize: '13px'
        //         },
        //         y: {
        //             formatter: val => `${val} documents`
        //         }
        //     }
        // }).render();

        const categories = seriesData.map(item => item.category_name || item.x);
        const counts = seriesData.map(item => item.count || item.y);

        return new ApexCharts(document.getElementById(elementId), {
            series: [{
                name: "Documents",
                data: counts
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

    // function createDocumentTypeChart(elementId, seriesData) {
    //     if (!Array.isArray(seriesData) || !seriesData.length || !seriesData[0].hasOwnProperty(
    //             'document_type')) {
    //         console.warn("Invalid data format for radial chart:", seriesData);
    //         return;
    //     }

    //     const labels = seriesData.map(item => item.document_type || 'Unnamed');
    //     const data = seriesData.map(item => item.total_documents || 0);

    //     return new ApexCharts(document.getElementById(elementId), {
    //         series: data,
    //         chart: {
    //             type: 'radialBar',
    //             height: 350,
    //             animations: {
    //                 enabled: true,
    //                 easing: 'easeinout',
    //                 speed: 800
    //             }
    //         },
    //         plotOptions: {
    //             radialBar: {
    //                 dataLabels: {
    //                     name: {
    //                         fontSize: '16px',
    //                         fontWeight: 600
    //                     },
    //                     value: {
    //                         fontSize: '14px',
    //                         fontWeight: 500
    //                     },
    //                     total: {
    //                         show: true,
    //                         label: 'Total',
    //                         fontSize: '16px',
    //                         formatter: function() {
    //                             return data.reduce((a, b) => a + b, 0);
    //                         }
    //                     }
    //                 }
    //             }
    //         },
    //         labels: labels,
    //         colors: [
    //             '#6c63ff', '#42c9e0', '#00b894', '#fdcb6e', '#e17055',
    //             '#d63031', '#00cec9', '#0984e3', '#fab1a0', '#2d3436'
    //         ],
    //         tooltip: {
    //             enabled: true,
    //             fillSeriesColor: false,
    //             theme: 'light',
    //             style: {
    //                 fontSize: '13px',
    //                 fontFamily: 'Helvetica, Arial, sans-serif'
    //             },
    //             custom: function({
    //                 series,
    //                 seriesIndex,
    //                 w
    //             }) {
    //                 return `<div style="padding: 6px 10px; font-weight: 600;">
    //                 ${w.globals.labels[seriesIndex]}: ${series[seriesIndex]} documents
    //             </div>`;
    //             }
    //         },
    //         responsive: [{
    //             breakpoint: 480,
    //             options: {
    //                 chart: {
    //                     height: 280
    //                 },
    //                 plotOptions: {
    //                     radialBar: {
    //                         dataLabels: {
    //                             name: {
    //                                 fontSize: '12px'
    //                             },
    //                             value: {
    //                                 fontSize: '12px'
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }]
    //     }).render();
    // }


    // Add similar functions for other chart types...

    // Modal handling
    function setupModals() {
        const modal = new bootstrap.Modal(document.getElementById('dynamic-modal'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.querySelectorAll('.open-modal').forEach(element => {
            element.addEventListener('click', function() {
                const tenantId = this.dataset.tenantId;
                const modalType = this.dataset.modalType;
                const title = modalType === 'users' ? 'Users List' : 'Module List';

                document.getElementById('dynamic-modal-title').textContent = title;

                fetch(`/user/tenant/${tenantId}/${modalType}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        let content = '';
                        if (modalType === 'users') {
                            content = generateUsersList(data);
                        } else if (modalType === 'modules') {
                            content = generateModulesList(data);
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
    }

    function generateUsersList(users) {
        let html = `<div class="table-responsive">
            <table class="table table-hover table-vcenter">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>`;

        users.forEach((user, index) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-xs me-2" style="background-color: ${generateColor(user.name)}">
                            ${user.name.charAt(0)}
                        </span>
                        ${user.name}
                    </div>
                </td>
                <td>${user.email}</td>
                <td><span class="badge bg-${user.status === 'active' ? 'success' : 'secondary'}">${user.status}</span></td>
            </tr>`;
        });

        html += `</tbody></table></div>`;
        return html;
    }

    function generateModulesList(modules) {
        let html = `<div class="table-responsive">
            <table class="table table-hover table-vcenter">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module Name</th>
                        <th>Subscription Date</th>
                    </tr>
                </thead>
                <tbody>`;

        modules.forEach((module, index) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${module.ModuleName}</td>
                <td>${module.subscription_date || 'N/A'}</td>
            </tr>`;
        });

        html += `</tbody></table></div>`;
        return html;
    }

    // Initialize everything
    initializeCharts();
    setupModals();

    // Add hover effects to metric cards
    document.querySelectorAll('.metric-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
            this.style.transition = 'all 0.3s ease';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });

    // Open user/document list popups
    window.openUserListPopup = function(type, year) {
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

        if (year) url += `?year=${year}`;

        const popup = window.open(
            url,
            `${type.replace(' ', '')}Popup`,
            `width=${width},height=${height},scrollbars=yes,resizable=yes`
        );

        if (popup) popup.focus();
        return false;
    };

    window.openDocumentListPopup = function(type, year) {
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

        if (year) url += `?year=${year}`;

        const popup = window.open(
            url,
            `${type.replace(' ', '')}Popup`,
            `width=${width},height=${height},scrollbars=yes,resizable=yes`
        );

        if (popup) popup.focus();
        return false;
    };
});


function DepartmentWiseDocumentChart(chartid, series, labels) {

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

function RiskriskCategoriesChart(chartid, series, labels) {
    const colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];
    /*new ApexCharts(document.getElementById(chartid), {
        series: series,
        chart: {
            type: 'donut',
            height: 350,
            sparkline: {
                enabled: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        colors: colors,
        plotOptions: {
            pie: {
                startAngle: -90,
                endAngle: 90,
                offsetY: 20,
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            showAlways: true,
                            label: 'Total Risks',
                            fontSize: '14px',
                            fontWeight: 600,
                            color: '#6B7280'
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function(val, {
                seriesIndex
            }) {
                return labels[seriesIndex] + ': ' + val;
            },
            style: {
                fontSize: '12px',
                fontWeight: 400,
                colors: ['#111827']
            },
            dropShadow: {
                enabled: false
            }
        },
        legend: {
            position: 'right',
            horizontalAlign: 'center',
            fontSize: '14px',
            markers: {
                width: 12,
                height: 12,
                radius: 12
            },
            itemMargin: {
                horizontal: 8,
                vertical: 4
            }
        },
        title: {
            text: "Risk Categories Distribution",
            align: "center",
            style: {
                fontSize: '18px',
                fontWeight: 'bold',
                color: '#111827'
            }
        },
        tooltip: {
            enabled: true,
            y: {
                formatter: function(value) {
                    return value + ' risks';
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
                    height: 300
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    }).render(); */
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
    // Status-based color scheme
    // Ensure we have valid data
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

function RiskriskRatingChart(elementId, seriesData, labels) {
    // return new ApexCharts(document.getElementById(elementId), {
    //     series: [{
    //         name: "Documents",
    //         data: seriesData
    //     }],
    //     chart: {
    //         type: 'bar',
    //         height: 350,
    //         toolbar: {
    //             show: false
    //         },
    //         animations: {
    //             enabled: true,
    //             easing: 'easeinout',
    //             speed: 1000
    //         }
    //     },
    //     // colors: [ /* insert improved color array */ ],
    //     colors: [
    //         '#5f3dc4', // soft violet
    //         '#9775fa', // pastel purple
    //         '#3a86ff', // blue
    //         '#00b4d8', // cyan
    //         '#80ed99', // mint
    //         '#fca311', // orange
    //         '#ef476f', // pinkish red
    //         '#ffd166', // soft yellow
    //         '#06d6a0', // green
    //         '#118ab2' // deep blue
    //     ],
    //     plotOptions: {
    //         bar: {
    //             borderRadius: 6,
    //             columnWidth: '45%',
    //             distributed: true,
    //             dataLabels: {
    //                 position: 'top'
    //             }
    //         }
    //     },
    //     dataLabels: {
    //         enabled: true,
    //         formatter: val => val,
    //         style: {
    //             fontSize: '12px',
    //             fontWeight: 500
    //         }
    //     },
    //     xaxis: {
    //         type: 'category',
    //         labels: {
    //             style: {
    //                 fontSize: '13px',
    //                 fontWeight: 500
    //             }
    //         }
    //     },
    //     yaxis: {
    //         title: {
    //             text: "Documents",
    //             style: {
    //                 fontSize: '13px',
    //                 fontWeight: 600
    //             }
    //         }
    //     },
    //     tooltip: {
    //         theme: 'light',
    //         style: {
    //             fontSize: '13px'
    //         },
    //         y: {
    //             formatter: val => `${val} documents`
    //         }
    //     }
    // }).render();

    // Risk-based color scheme (red to green)
    const riskColors = {
        'Critical': '#EF4444',
        'High': '#F97316',
        'Medium': '#F59E0B',
        'Low': '#10B981',
        'Negligible': '#6B7280'
    };


    // Map colors based on risk levels or use default
    const colors = labels.map(label => riskColors[label] || '#3B82F6');

    return new ApexCharts(document.getElementById(elementId), {
        series: [{
            name: "Risk Count",
            data: seriesData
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

function barChart(chartid, series, categories) {
    // window.ApexCharts && (new ApexCharts(document.getElementById(chartid), {
    //     series: [{
    //         data: series
    //     }],
    //     chart: {
    //         height: 350,
    //         type: 'bar',
    //         events: {
    //             click: function(chart, w, e) {
    //                 // console.log(chart, w, e)
    //             }
    //         },
    //         toolbar: {
    //             show: false // This hides the toolbar
    //         }
    //     },
    //     colors: [
    //         '#5f3dc4', // soft violet
    //         '#9775fa', // pastel purple
    //         '#3a86ff', // blue
    //         '#00b4d8', // cyan
    //         '#80ed99', // mint
    //         '#fca311', // orange
    //         '#ef476f', // pinkish red
    //         '#ffd166', // soft yellow
    //         '#06d6a0', // green
    //         '#118ab2' // deep blue
    //     ],
    //     plotOptions: {
    //         bar: {
    //             columnWidth: '45%',
    //             distributed: true,
    //         }
    //     },
    //     dataLabels: {
    //         enabled: false
    //     },
    //     legend: {
    //         show: false
    //     },
    //     xaxis: {
    //         categories: categories,
    //         labels: {
    //             style: {
    //                 colors: [
    //                     '#5f3dc4', // soft violet
    //                     '#9775fa', // pastel purple
    //                     '#3a86ff', // blue
    //                     '#00b4d8', // cyan
    //                     '#80ed99', // mint
    //                     '#fca311', // orange
    //                     '#ef476f', // pinkish red
    //                     '#ffd166', // soft yellow
    //                     '#06d6a0', // green
    //                     '#118ab2' // deep blue
    //                 ],
    //                 fontSize: '12px'
    //             }
    //         }
    //     }
    // })).render();

    // try {
    //     // First, verify the chart container exists
    //     const chartElement = document.getElementById(chartid);
    //     if (!chartElement) {
    //         console.error('Chart container not found:', chartid);
    //         return;
    //     }

    //     // Verify data is valid
    //     if (!series || !categories || series.length !== categories.length) {
    //         console.error('Invalid data:', {
    //             series,
    //             categories
    //         });
    //         return;
    //     }

    //     console.log('Creating chart with:', {
    //         series,
    //         categories
    //     });

    //     // Color palette - using solid colors for better compatibility
    //     const colors = [
    //         '#7C4DFF', '#2979FF', '#00B4D8',
    //         '#52B788', '#FF6B6B', '#FFD166',
    //         '#5f3dc4', '#9775fa', '#3a86ff',
    //         '#00b4d8', '#80ed99', '#fca311'
    //     ];

    //     // Create chart instance
    //     const chart = new ApexCharts(chartElement, {
    //         series: [{
    //             name: 'Subscriptions',
    //             data: series
    //         }],
    //         chart: {
    //             type: 'area', // Changed to area chart
    //             height: 500,
    //             toolbar: {
    //                 show: false
    //             },
    //             animations: {
    //                 enabled: true,
    //                 easing: 'easeinout',
    //                 speed: 800
    //             },
    //             dropShadow: {
    //                 enabled: true,
    //                 top: 5,
    //                 left: 0,
    //                 blur: 4,
    //                 opacity: 0.15
    //             }
    //         },
    //         colors: [colors[0]], // Using first color for the line
    //         stroke: {
    //             width: 4,
    //             curve: 'smooth',
    //             lineCap: 'round'
    //         },
    //         markers: {
    //             size: 6,
    //             strokeWidth: 3,
    //             strokeColors: '#fff',
    //             colors: [colors[0]],
    //             hover: {
    //                 size: 8
    //             }
    //         },
    //         fill: {
    //             type: 'gradient',
    //             gradient: {
    //                 shade: 'dark',
    //                 gradientToColors: [colors[1]],
    //                 shadeIntensity: 1,
    //                 type: 'vertical',
    //                 opacityFrom: 0.7,
    //                 opacityTo: 0.2,
    //                 stops: [0, 100]
    //             }
    //         },
    //         dataLabels: {
    //             enabled: true,
    //             formatter: function(val) {
    //                 return val;
    //             },
    //             offsetY: -10, // Adjusted for line chart
    //             style: {
    //                 fontSize: '12px',
    //                 fontWeight: 'bold',
    //                 colors: ['#2d3748']
    //             }
    //         },
    //         xaxis: {
    //             categories: categories,
    //             labels: {
    //                 rotate: -45,
    //                 style: {
    //                     fontSize: '12px',
    //                     fontWeight: 600,
    //                     colors: '#4a5568' // Single color for labels
    //                 },
    //                 hideOverlappingLabels: false // Show all labels
    //             },
    //             axisTicks: {
    //                 show: false
    //             },
    //             axisBorder: {
    //                 show: false
    //             }
    //         },
    //         yaxis: {
    //             title: {
    //                 text: 'Number of Subscriptions',
    //                 style: {
    //                     color: '#4a5568',
    //                     fontSize: '14px',
    //                     fontWeight: 600
    //                 }
    //             },
    //             min: 0 // Start at zero
    //         },
    //         tooltip: {
    //             y: {
    //                 formatter: function(val) {
    //                     return val + (val === 1 ? " subscription" : " subscriptions");
    //                 }
    //             },
    //             marker: {
    //                 show: true
    //             }
    //         },
    //         grid: {
    //             borderColor: '#e2e8f0',
    //             strokeDashArray: 4,
    //             padding: {
    //                 bottom: 40 // Extra padding for rotated labels
    //             }
    //         },
    //         responsive: [{
    //             breakpoint: 768,
    //             options: {
    //                 chart: {
    //                     height: 500,
    //                     zoom: {
    //                         enabled: true
    //                     }
    //                 },
    //                 stroke: {
    //                     width: 3
    //                 },
    //                 markers: {
    //                     size: 5
    //                 },
    //                 xaxis: {
    //                     labels: {
    //                         rotate: -90,
    //                         style: {
    //                             fontSize: '10px'
    //                         }
    //                     }
    //                 }
    //             }
    //         }]
    //     });

    //     // Render the chart
    //     chart.render();
    //     console.log('Chart rendered successfully');

    // } catch (error) {
    //     console.error('Error creating chart:', error);
    // }

    try {
        // First, verify the chart container exists
        const chartElement = document.getElementById(chartid);
        if (!chartElement) {
            console.error('Chart container not found:', chartid);
            return;
        }

        // Verify data is valid
        if (!series || !categories || series.length !== categories.length) {
            console.error('Invalid data:', {
                series,
                categories
            });
            return;
        }

        console.log('Creating chart with:', {
            series,
            categories
        });

        // Color palette - using solid colors for better compatibility
        const colors = [
            '#7C4DFF', '#2979FF', '#00B4D8',
            '#52B788', '#FF6B6B', '#FFD166',
            '#5f3dc4', '#9775fa', '#3a86ff',
            '#00b4d8', '#80ed99', '#fca311'
        ];

        // Create chart instance
        const chart = new ApexCharts(chartElement, {
            series: [{
                name: 'Subscriptions',
                data: series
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
                    speed: 800
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '50%',
                    distributed: true
                }
            },
            colors: colors,
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val;
                },
                offsetY: -20,
                style: {
                    fontSize: '12px',
                    fontWeight: 'bold',
                    colors: ['#2d3748']
                }
            },
            xaxis: {
                categories: categories,
                labels: {
                    rotate: -45,
                    style: {
                        fontSize: '12px',
                        fontWeight: 600,
                        colors: colors
                    }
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
                    text: 'Number of Subscriptions',
                    style: {
                        color: '#4a5568',
                        fontSize: '14px',
                        fontWeight: 600
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + (val === 1 ? " subscription" : " subscriptions");
                    }
                }
            },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 4
            }
        });

        // Render the chart
        chart.render();
        console.log('Chart rendered successfully');

    } catch (error) {
        console.error('Error creating chart:', error);
    }
}

function ReportTypeCountPieChart(chartid, data) {
    let series = data.map(item => item.cnt);
    let labels = data.map(item => item.type_of_report);

    // Define color mapping based on the labels
    // const colorMap = {
    //     "Technical": "#FF0000",
    //     "Non Technical": "#ED7D31",
    //     "Hybrid": "#FFC000",
    //     "Regulatory Filings": "#008000"
    // };
    const colorMap = {
        'Technical': '#EF4444',
        'Non Technical': '#F97316',
        'Hybrid': '#F59E0B',
        'Regulatory Filings': '#10B981',
        //'Regulatory Filings': '#6B7280'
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
    // const colorMap = {
    //     "Informational": "#A9D0BE",
    //     "Critical": "#FF0000",
    //     "High": "#ED7D31",
    //     "Medium": "#FFC000",
    //     "Low": "#008000"
    // };
    const colorMap = {
        'Critical': '#EF4444',
        'High': '#F97316',
        'Medium': '#F59E0B',
        'Low': '#10B981',
        'Informational': '#6B7280'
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

    // const colorMap = {
    //     "Critical": "#FF0000",
    //     "High": "#ED7D31",
    //     "Medium": "#FFC000",
    //     "Low": "#008000"
    // };

    const colorMap = {
        'Critical': '#EF4444',
        'High': '#F97316',
        'Medium': '#F59E0B',
        'Low': '#10B981',
        'Negligible': '#6B7280'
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
</script>