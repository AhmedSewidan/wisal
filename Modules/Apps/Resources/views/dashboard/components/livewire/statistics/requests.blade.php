<div class="col-xl-6 col-12 mb-4">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">@lang('Requests')</h4>
            <p class="text-secondary">{{ $totalCount . ' ' . __('Request') }}</p>
        </div>
        <div class="card-body">
            <canvas id="requestsChart" class="chartjs" data-height="337" wire:ignore></canvas>
        </div>
    </div>
    @push('scripts')
        <script>
            const cardColor = '#283144',
                bodyBg = '#1c222f',
                bodyColor = '#a1b0cb',
                headingColor = '#d8deea',
                textMuted = '#8295ba',
                borderColor = '#36445d';
                
            document.addEventListener('livewire:initialized', function() {
                
                var data = @json($data);
                initRequestsChart(data);

                Livewire.on('rebuild-scripts', function(response) {
                    var newData = response.data;
                    updateRequestsChart(newData);
                });
            });

            // Store the chart instance globally
            let requestsChartInstance = null;

            function initRequestsChart(data) {

                const translations = {
                    request: @json(__('Request'))
                };

                const labels = data.map(item => item.label);
                const colors = data.map(item => item.color);
                const counts = data.map(item => item.count);

                const requestsChart = document.getElementById('requestsChart');

                // Destroy existing chart instance if it exists
                if (requestsChartInstance) {
                    requestsChartInstance.destroy();
                }

                if (requestsChart) {
                    requestsChartInstance = new Chart(requestsChart, {
                        type: 'polarArea',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: translations.request,
                                backgroundColor: colors,
                                data: counts,
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: {
                                duration: 500
                            },
                            scales: {
                                r: {
                                    ticks: {
                                        display: false,
                                        color: textMuted
                                    },
                                    grid: {
                                        display: false
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    rtl: isRtl,
                                    backgroundColor: cardColor,
                                    titleColor: headingColor,
                                    bodyColor: bodyColor,
                                    borderWidth: 1,
                                    borderColor: borderColor
                                },
                                legend: {
                                    rtl: isRtl,
                                    position: 'right',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 25,
                                        boxWidth: 8,
                                        boxHeight: 8,
                                        color: bodyColor
                                    }
                                }
                            }
                        }
                    });
                }
            }

            function updateRequestsChart(data) {
                if (requestsChartInstance && Array.isArray(data)) {
                    const labels = data.map(item => item.label);
                    const colors = data.map(item => item.color);
                    const counts = data.map(item => item.count);

                    // Update chart data
                    requestsChartInstance.data.labels = labels;
                    requestsChartInstance.data.datasets[0].data = counts;
                    requestsChartInstance.data.datasets[0].backgroundColor = colors;

                    // Re-render the chart
                    requestsChartInstance.update();
                } else {
                    console.error('Invalid data format. Expected an array.');
                }
            }
        </script>
    @endpush
</div>