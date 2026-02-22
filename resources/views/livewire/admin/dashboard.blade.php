<div class="py-6">
    <div class="max-w-full mx-auto ">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-semibold text-gray-900 mb-6">Admin Dashboard</h1>

                @if(auth()->user()->isAdmin())
                <!-- General Stats -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Total Products -->
                    <div class="bg-blue-50 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-blue-600">Total Products</p>
                                <p class="text-2xl font-semibold text-blue-900">{{ $totalProducts }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Orders -->
                    <div class="bg-green-50 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-green-600">Total Orders</p>
                                <p class="text-2xl font-semibold text-green-900">{{ $totalOrders }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Orders -->
                    <div class="bg-yellow-50 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-yellow-600">Pending Orders</p>
                                <p class="text-2xl font-semibold text-yellow-900">{{ $pendingOrders }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales & Profit Stats -->
                <h2 class="text-lg font-medium text-gray-900 mb-4">Financial Performance</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Daily Sell & Revenue -->
                    <div class="bg-cyan-50 rounded-lg p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-cyan-600">Daily Performance</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-end border-t border-cyan-100 pt-2">
                            <div>
                                <p class="text-xs text-cyan-500">Sales Count</p>
                                <p class="text-xl font-semibold text-cyan-900">{{ number_format($dailySell) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-cyan-500">Revenue</p>
                                <p class="text-xl font-semibold text-cyan-900">৳{{ number_format($dailyRevenue, 0) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-cyan-500">Profit</p>
                                <p class="text-xl font-semibold text-cyan-900">৳{{ number_format($dailyProfit, 0) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Sell & Revenue -->
                    <div class="bg-indigo-50 rounded-lg p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-indigo-600">Monthly Performance</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-end border-t border-indigo-100 pt-2">
                            <div>
                                <p class="text-xs text-indigo-500">Sales Count</p>
                                <p class="text-xl font-semibold text-indigo-900">{{ number_format($monthlySell) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-indigo-500">Revenue</p>
                                <p class="text-xl font-semibold text-indigo-900">৳{{ number_format($monthlyRevenue, 0) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-indigo-500">Profit</p>
                                <p class="text-xl font-semibold text-indigo-900">৳{{ number_format($monthlyProfit, 0) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Yearly Sell & Revenue -->
                    <div class="bg-orange-50 rounded-lg p-6">
                        <div class="flex items-center mb-2">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-orange-600">Yearly Performance</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-end border-t border-orange-100 pt-2">
                            <div>
                                <p class="text-xs text-orange-500">Sales Count</p>
                                <p class="text-xl font-semibold text-orange-900">{{ number_format($yearlySell) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-orange-500">Revenue</p>
                                <p class="text-xl font-semibold text-orange-900">৳{{ number_format($yearlyRevenue, 0) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-orange-500">Profit</p>
                                <p class="text-xl font-semibold text-orange-900">৳{{ number_format($yearlyProfit, 0) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales Chart -->
                <div class="bg-white rounded-lg p-6 mb-8 border border-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-4">
                        <h2 class="text-lg font-medium text-gray-900">Sales Overview</h2>
                        <div class="flex items-center gap-2 mt-2 sm:mt-0">
                            <div x-show="$wire.filterType === 'custom'" class="flex gap-2" x-transition>
                                <input type="date" wire:model.live="customStartDate" class="px-2 rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <span class="text-gray-500 self-center">to</span>
                                <input type="date" wire:model.live="customEndDate" class="px-2 rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <select wire:model.live="filterType" class="px-2 rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="daily">Last 30 Days</option>
                                <option value="weekly">Last 12 Weeks</option>
                                <option value="monthly">Last 12 Months</option>
                                <option value="yearly">Last 5 Years</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                    </div>
                    <div class="relative h-72 w-full">
                        <div wire:loading wire:target="filterType, customStartDate, customEndDate"
                             class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 z-10 transition-opacity duration-300">
                             <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                             </svg>
                        </div>
                        <div wire:ignore class="h-full w-full">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    document.addEventListener('livewire:initialized', () => {
                        initChart();
                    });

                    // Listen for chart updates from Livewire
                    window.addEventListener('update-chart', event => {
                        const data = event.detail.data;
                        if (chartInstance && data) {
                            chartInstance.data.labels = data.labels;
                            chartInstance.data.datasets[0].data = data.sales;
                            chartInstance.data.datasets[1].data = data.revenue;
                            chartInstance.update();
                        }
                    });

                    // Also init on load in case livewire:initialized fired already or not using it
                    document.addEventListener('DOMContentLoaded', () => {
                        initChart();
                    });

                    let chartInstance = null;

                    function initChart() {
                        const ctx = document.getElementById('salesChart');
                        if (!ctx) return;

                        // Prevent double init
                        if (chartInstance) {
                            chartInstance.destroy();
                        }

                        const data = @json($chartData);

                        chartInstance = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: data.labels,
                                datasets: [
                                    {
                                        label: 'Sales Count',
                                        data: data.sales,
                                        borderColor: '#0891b2',
                                        backgroundColor: '#0891b2',
                                        yAxisID: 'y',
                                        tension: 0.3,
                                        pointRadius: 4,
                                        pointHoverRadius: 6
                                    },
                                    {
                                        label: 'Revenue (৳)',
                                        data: data.revenue,
                                        borderColor: '#4f46e5',
                                        backgroundColor: '#4f46e5',
                                        yAxisID: 'y1',
                                        tension: 0.3,
                                        pointRadius: 4,
                                        pointHoverRadius: 6
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false,
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                    },
                                    tooltip: {
                                        mode: 'index',
                                        intersect: false,
                                        padding: 10,
                                        cornerRadius: 8,
                                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                                        titleColor: '#1f2937',
                                        bodyColor: '#4b5563',
                                        borderColor: '#e5e7eb',
                                        borderWidth: 1
                                    }
                                },
                                scales: {
                                    y: {
                                        type: 'linear',
                                        display: true,
                                        position: 'left',
                                        title: {
                                            display: true,
                                            text: 'Sales Count'
                                        },
                                        grid: {
                                            borderDash: [2, 2]
                                        }
                                    },
                                    y1: {
                                        type: 'linear',
                                        display: true,
                                        position: 'right',
                                        title: {
                                            display: true,
                                            text: 'Revenue (৳)'
                                        },
                                        grid: {
                                            drawOnChartArea: false
                                        }
                                    }
                                }
                            }
                        });
                    }
                </script>

                @endif

                <!-- Quick Actions -->
                <div class="mt-8">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('admin.products.create') }}" class="bg-white border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Add New Product</p>
                                    <p class="text-sm text-gray-500">Create a new product listing</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('admin.products.index') }}" class="bg-white border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Manage Products</p>
                                    <p class="text-sm text-gray-500">View and edit all products</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('admin.orders.index') }}" class="bg-white border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">View Orders</p>
                                    <p class="text-sm text-gray-500">Manage customer orders</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
