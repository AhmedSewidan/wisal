<div class="col-xl-6 col-12 mb-4">

    <div class="card">
        <div class="card-header header-elements">
            <h5 class="card-title mb-0">Latest Statistics</h5>
            <div class="card-action-element ms-auto py-0">
                <div class="dropdown">
                    <button type="button" class="btn dropdown-toggle px-0" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-calendar"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Today</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Yesterday</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 7
                                Days</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last 30
                                Days</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Current
                                Month</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center">Last
                                Month</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="card-body">
            <canvas id="barChart" class="chartjs" data-height="400"></canvas>
        </div>
    </div>
    {{-- @push('scripts')
        <script>
            function calculateMaxValue(maxData) {
                if (!maxData || maxData === 0) {
                    return 10; // القيمة الافتراضية إذا كانت البيانات صفرية أو غير موجودة
                }
                if (maxData <= 10) {
                    return 10; // إذا كانت القيمة القصوى أقل من أو تساوي 10
                } else if (maxData <= 100) {
                    return 100; // إذا كانت القيمة القصوى أقل من أو تساوي 100
                } else if (maxData <= 400) {
                    return 400; // إذا كانت القيمة القصوى أقل من أو تساوي 400
                } else {
                    return Math.ceil(maxData / 250) * 250; // إذا كانت القيمة القصوى أكبر من 400
                }
            }

            function calculateTickAmount(maxData) {
                if (!maxData || maxData === 0) {
                    return 5; // عدد الخطوات الافتراضي إذا كانت البيانات صفرية أو غير موجودة
                }
                if (maxData <= 10) {
                    return 2; // خطوتين إذا كانت القيمة القصوى أقل من أو تساوي 10
                } else if (maxData <= 100) {
                    return 5; // خمس خطوات إذا كانت القيمة القصوى أقل من أو تساوي 100
                } else if (maxData <= 400) {
                    return 5; // خمس خطوات إذا كانت القيمة القصوى أقل من أو تساوي 400
                } else {
                    return 4; // أربع خطوات إذا كانت القيمة القصوى أكبر من 400
                }
            }
            var KTChartsWidget4s = (function() {

                var chart = {
                    self: null,
                    rendered: false
                };
                // Private methods
                var initChart = function(data) {

                    var dataValues = Object.values(data);
                    var months = Object.keys(data);

                    // var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May',
                    //     'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                    // ];
                    var element = document.getElementById("kt_charts_widget_4s");

                    if (chart.rendered && chart.self) {
                        chart.self.destroy();
                        chart.rendered = false;s
                    }

                    if (!element) {
                        return;
                    }

                    var height = parseInt(KTUtil.css(element, 'height'));
                    var labelColor = KTUtil.getCssVariableValue('--bs-gray-500');
                    var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
                    var baseColor = KTUtil.getCssVariableValue('--bs-primary');
                    var lightColor = KTUtil.getCssVariableValue('--bs-primary');

                    var options = {
                        series: [{
                            name: '@lang('Sales operations')',
                            data: dataValues,
                        }],
                        chart: {
                            fontFamily: 'inherit',
                            type: 'area',
                            height: height,
                            toolbar: {
                                show: false
                            }
                        },
                        plotOptions: {

                        },
                        legend: {
                            show: false
                        },
                        dataLabels: {
                            enabled: false
                        },
                        fill: {
                            type: "gradient",
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.4,
                                opacityTo: 0,
                                stops: [0, 80, 100]
                            }
                        },
                        stroke: {
                            curve: 'smooth',
                            show: true,
                            width: 3,
                            colors: [baseColor]
                        },
                        xaxis: {
                            categories: months,
                            axisBorder: {
                                show: false,
                            },
                            axisTicks: {
                                show: false
                            },
                            tickAmount: 12,
                            labels: {
                                rotate: 0,
                                rotateAlways: true,
                                style: {
                                    colors: labelColor,
                                    fontSize: '12px'
                                }
                            },
                            crosshairs: {
                                position: 'front',
                                stroke: {
                                    color: baseColor,
                                    width: 1,
                                    dashArray: 3
                                }
                            },
                            tooltip: {
                                enabled: true,
                                formatter: undefined,
                                offsetY: 0,
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            max: calculateMaxValue(Math.max(...dataValues)),
                            min: 0,
                            tickAmount: calculateTickAmount(Math.max(...dataValues)),
                            labels: {
                                style: {
                                    colors: labelColor,
                                    fontSize: '12px'
                                },
                                formatter: function(val) {
                                    return val.toFixed(0);
                                }
                            }
                        },
                        states: {
                            normal: {
                                filter: {
                                    type: 'none',
                                    value: 0
                                }
                            },
                            hover: {
                                filter: {
                                    type: 'none',
                                    value: 0
                                }
                            },
                            active: {
                                allowMultipleDataPointsSelection: false,
                                filter: {
                                    type: 'none',
                                    value: 0
                                }
                            }
                        },
                        tooltip: {
                            style: {
                                fontSize: '12px'
                            },
                            y: {
                                formatter: function(val) {
                                    return val + ' @lang('Operation')'
                                }
                            }
                        },
                        colors: [lightColor],
                        grid: {
                            borderColor: borderColor,
                            strokeDashArray: 4,
                            yaxis: {
                                lines: {
                                    show: true
                                }
                            }
                        },
                        markers: {
                            strokeColor: baseColor,
                            strokeWidth: 3
                        }
                    };
                    try {
                        chart.self = new ApexCharts(element, options);
                        setTimeout(function() {
                            chart.self.render();
                            chart.rendered = true;
                        }, 200);
                    } catch (error) {
                        console.error("Error initializing chart:", error);
                    }

                }

                return {
                    init: function(data) {
                        initChart(data);
                    },
                    update: function(newData) {
                        if (chart.rendered && chart.self) {
                            var dataValues = Object.values(newData);
                            var newMax = Math.max(...dataValues);
                            var newMax = calculateMaxValue(Math.max(...dataValues));
                            var newTickAmount = calculateTickAmount(Math.max(...dataValues));
                            chart.self.updateSeries([{
                                data: dataValues,
                            }]);

                            chart.self.updateOptions({
                                yaxis: {
                                    max: newMax,
                                    tickAmount: newTickAmount
                                },
                            });
                        } else {
                            console.error("Chart is not initialized or rendered.");
                            initChart(Object.values(newData));
                        }
                    }
                }
            })();

            const data = @json($data['monthly_data']);
            KTChartsWidget4s.init(data);

            document.addEventListener('sales-analysis-updated', function(event) {
                KTChartsWidget4s.update(event.detail.data.monthly_data);
            });
        </script>
    @endpush --}}
</div>