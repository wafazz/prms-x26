<x-app-layout>
    @if(auth()->user()->isCrewLead())
    {{-- ============================================ --}}
    {{-- CREW LEAD DASHBOARD                          --}}
    {{-- ============================================ --}}
    <div class="py-6">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-white">Mission Control</h1>
                    <p class="text-gray-500 text-xs mt-1">Earth &rarr; Mars &nbsp;|&nbsp; Settlement Mission</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.passengers.index') }}" class="bg-[#2a2f47] hover:bg-[#3a3f57] text-gray-300 text-xs px-3 py-1.5 rounded-lg transition">Passengers</a>
                    <a href="{{ route('admin.resources.index') }}" class="bg-[#2a2f47] hover:bg-[#3a3f57] text-gray-300 text-xs px-3 py-1.5 rounded-lg transition">Resources</a>
                    <a href="{{ route('admin.reports.index') }}" class="bg-amber-500 hover:bg-amber-600 text-gray-900 text-xs font-semibold px-3 py-1.5 rounded-lg transition">Full Reports</a>
                </div>
            </div>

            {{-- Row 1: 4 Stat Cards with mini donuts --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                {{-- Total Passengers with donut --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Passengers</div>
                            <div class="text-3xl font-bold text-white mt-1">{{ $totalPassengers }}</div>
                        </div>
                        <div class="w-16 h-16">
                            <canvas id="passengerMiniDonut"></canvas>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center space-x-2 text-xs">
                        <span class="flex items-center text-gray-400"><span class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-1"></span>{{ $silverCount }}</span>
                        <span class="flex items-center text-yellow-400"><span class="w-1.5 h-1.5 rounded-full bg-yellow-400 mr-1"></span>{{ $goldCount }}</span>
                        <span class="flex items-center text-purple-400"><span class="w-1.5 h-1.5 rounded-full bg-purple-400 mr-1"></span>{{ $platinumCount }}</span>
                    </div>
                </div>

                {{-- Total Usages --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Total Usages</div>
                            <div class="text-3xl font-bold text-white mt-1">{{ number_format($totalUsages) }}</div>
                        </div>
                        <div class="w-16 h-16">
                            <canvas id="usageMiniDonut"></canvas>
                        </div>
                    </div>
                    <div class="mt-3 text-xs text-green-400 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L10 6.414l-3.293 3.293a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        {{ $todayUsages }} today
                    </div>
                </div>

                {{-- Ship Resources --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Resources</div>
                            <div class="text-3xl font-bold text-amber-400 mt-1">{{ $totalResources }}</div>
                        </div>
                        <div class="w-16 h-16">
                            <canvas id="resourceMiniDonut"></canvas>
                        </div>
                    </div>
                    <div class="mt-3 text-xs text-green-400">All systems operational</div>
                </div>

                {{-- Utilization Gauge --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Utilization</div>
                            <div class="text-3xl font-bold text-white mt-1">{{ $utilizationRate }}%</div>
                        </div>
                        <div class="w-16 h-16">
                            <canvas id="utilizationMiniDonut"></canvas>
                        </div>
                    </div>
                    <div class="mt-3 text-xs text-gray-400">Today's capacity</div>
                </div>
            </div>

            {{-- Row 2: Usage Trend + Resource Breakdown Donut --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
                {{-- Usage Trend — Line Chart --}}
                <div class="lg:col-span-2 bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white text-sm font-semibold">Usage Trend</h3>
                        <span class="text-gray-500 text-xs">Last 7 days</span>
                    </div>
                    <div class="h-56">
                        <canvas id="usageTrendChart"></canvas>
                    </div>
                </div>

                {{-- Resource Breakdown — Donut --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <h3 class="text-white text-sm font-semibold mb-2">Resource Breakdown</h3>
                    <p class="text-gray-500 text-xs mb-4">Usage per resource</p>
                    <div class="h-48 relative">
                        <canvas id="resourceBreakdownDonut"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        @php
                            $colors = ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444', '#a855f7', '#ec4899', '#06b6d4'];
                        @endphp
                        @foreach($resourceDonut->take(5) as $i => $r)
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center">
                                    <span class="w-2 h-2 rounded-full mr-2" style="background: {{ $colors[$i % count($colors)] }}"></span>
                                    <span class="text-gray-300">{{ $r['name'] }}</span>
                                </div>
                                <span class="text-gray-400 font-medium">{{ $r['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Row 3: Usage by Tier (Donut) + Hourly Pattern (Polar) + Daily Active (Bar) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
                {{-- Usage by Tier — Big Donut --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <h3 class="text-white text-sm font-semibold mb-4">Usage by Tier</h3>
                    <div class="h-52 relative">
                        <canvas id="tierDonutChart"></canvas>
                    </div>
                    @php
                        $tierTotal = ($usageByTier['silver'] ?? 0) + ($usageByTier['gold'] ?? 0) + ($usageByTier['platinum'] ?? 0);
                        $tierTotal = max($tierTotal, 1);
                    @endphp
                    <div class="flex justify-center space-x-4 mt-4">
                        <span class="flex items-center text-xs text-gray-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-gray-500 mr-1.5"></span>Silver {{ round((($usageByTier['silver'] ?? 0) / $tierTotal) * 100) }}%
                        </span>
                        <span class="flex items-center text-xs text-yellow-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 mr-1.5"></span>Gold {{ round((($usageByTier['gold'] ?? 0) / $tierTotal) * 100) }}%
                        </span>
                        <span class="flex items-center text-xs text-purple-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-500 mr-1.5"></span>Plat {{ round((($usageByTier['platinum'] ?? 0) / $tierTotal) * 100) }}%
                        </span>
                    </div>
                </div>

                {{-- Resource Category — Donut --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <h3 class="text-white text-sm font-semibold mb-4">Category Demand</h3>
                    <div class="h-52 relative">
                        <canvas id="categoryDonut"></canvas>
                    </div>
                    <div class="flex justify-center space-x-4 mt-4">
                        <span class="flex items-center text-xs text-gray-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-gray-500 mr-1.5"></span>Silver {{ $resourcesByCategory['silver'] ?? 0 }}
                        </span>
                        <span class="flex items-center text-xs text-yellow-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 mr-1.5"></span>Gold {{ $resourcesByCategory['gold'] ?? 0 }}
                        </span>
                        <span class="flex items-center text-xs text-purple-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-500 mr-1.5"></span>Plat {{ $resourcesByCategory['platinum'] ?? 0 }}
                        </span>
                    </div>
                </div>

                {{-- Daily Active — Bar --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white text-sm font-semibold">Daily Active</h3>
                        <span class="text-gray-500 text-xs">Passengers</span>
                    </div>
                    <div class="h-56">
                        <canvas id="dailyActiveChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Row 4: Top Resources + Hourly Pattern --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
                {{-- Top Resources Table --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <h3 class="text-white text-sm font-semibold mb-4">Top Resources</h3>
                    <div class="space-y-3">
                        @foreach($topResources as $resource)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 rounded-full
                                        {{ $resource->minimum_membership_level === 'platinum' ? 'bg-purple-500' :
                                           ($resource->minimum_membership_level === 'gold' ? 'bg-yellow-500' : 'bg-gray-500') }}"></div>
                                    <span class="text-gray-300 text-sm">{{ $resource->name }}</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    @php $maxU = $topResources->max('usages_count') ?: 1; @endphp
                                    <div class="w-28 bg-[#0f1229] rounded-full h-2">
                                        <div class="h-2 rounded-full bg-gradient-to-r from-amber-500 to-amber-300" style="width: {{ ($resource->usages_count / $maxU) * 100 }}%"></div>
                                    </div>
                                    <span class="text-amber-400 text-sm font-medium w-8 text-right">{{ $resource->usages_count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Hourly Usage Pattern --}}
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-white text-sm font-semibold">Hourly Usage Pattern</h3>
                        <span class="text-gray-500 text-xs">24h distribution</span>
                    </div>
                    <div class="h-48">
                        <canvas id="hourlyChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Row 5: Recent Activity --}}
            <div class="bg-[#1a1f37] rounded-xl border border-[#2a2f47]">
                <div class="px-5 py-4 border-b border-[#2a2f47] flex items-center justify-between">
                    <h3 class="text-white text-sm font-semibold">Recent Activity</h3>
                    <a href="{{ route('admin.reports.index') }}" class="text-amber-400 hover:text-amber-300 text-xs">View All &rarr;</a>
                </div>
                <div class="divide-y divide-[#2a2f47]">
                    @forelse($recentActivity as $activity)
                        <div class="px-5 py-3 flex items-center justify-between hover:bg-[#1e2440] transition">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                    {{ $activity->user->membership_level === 'platinum' ? 'bg-purple-500/20 text-purple-400' :
                                       ($activity->user->membership_level === 'gold' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-gray-500/20 text-gray-400') }}">
                                    {{ strtoupper(substr($activity->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="text-white text-sm">{{ $activity->user->name }}</span>
                                    <span class="text-gray-500 text-sm mx-1">used</span>
                                    <span class="text-amber-400 text-sm">{{ $activity->resource->name }}</span>
                                </div>
                            </div>
                            <span class="text-gray-500 text-xs">{{ $activity->used_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="px-5 py-4 text-gray-500 text-sm">No activity yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    @php
        $utilColor = $utilizationRate > 70 ? '#22c55e' : ($utilizationRate > 40 ? '#f59e0b' : '#ef4444');
        $silverUsage = $usageByTier['silver'] ?? 0;
        $goldUsage = $usageByTier['gold'] ?? 0;
        $platinumUsage = $usageByTier['platinum'] ?? 0;
        $tierUsageTotal = $silverUsage + $goldUsage + $platinumUsage;
        $silverRes = $resourcesByCategory['silver'] ?? 0;
        $goldRes = $resourcesByCategory['gold'] ?? 0;
        $platinumRes = $resourcesByCategory['platinum'] ?? 0;
    @endphp
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color = '#6b7280';
        Chart.defaults.borderColor = '#2a2f47';

        const chartColors = ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444', '#a855f7', '#ec4899', '#06b6d4'];

        function miniDonut(id, data, colors) {
            new Chart(document.getElementById(id), {
                type: 'doughnut',
                data: { datasets: [{ data, backgroundColor: colors, borderWidth: 0 }] },
                options: {
                    responsive: true, maintainAspectRatio: true, cutout: '70%',
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    animation: { animateRotate: true, duration: 1200 }
                }
            });
        }

        miniDonut('passengerMiniDonut', [{!! $silverCount !!}, {!! $goldCount !!}, {!! $platinumCount !!}], ['#6b7280', '#eab308', '#a855f7']);
        miniDonut('usageMiniDonut', [{!! $silverUsage !!}, {!! $goldUsage !!}, {!! $platinumUsage !!}], ['#6b7280', '#eab308', '#a855f7']);
        miniDonut('resourceMiniDonut', [{!! $silverRes !!}, {!! $goldRes !!}, {!! $platinumRes !!}], ['#6b7280', '#eab308', '#a855f7']);
        miniDonut('utilizationMiniDonut', [{!! $utilizationRate !!}, {!! 100 - $utilizationRate !!}], ['{!! $utilColor !!}', '#1e2340']);

        // Usage Trend — Line Chart
        const trendCtx = document.getElementById('usageTrendChart').getContext('2d');
        const gradient = trendCtx.createLinearGradient(0, 0, 0, 220);
        gradient.addColorStop(0, 'rgba(245, 158, 11, 0.3)');
        gradient.addColorStop(1, 'rgba(245, 158, 11, 0)');

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($usageTrend, 'label')) !!},
                datasets: [{
                    data: {!! json_encode(array_column($usageTrend, 'count')) !!},
                    borderColor: '#f59e0b', backgroundColor: gradient,
                    borderWidth: 2.5, fill: true, tension: 0.4,
                    pointBackgroundColor: '#f59e0b', pointBorderColor: '#1a1f37', pointBorderWidth: 2,
                    pointRadius: 5, pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#fff', pointHoverBorderColor: '#f59e0b', pointHoverBorderWidth: 3,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#f59e0b', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 12, cornerRadius: 8,
                        callbacks: { label: ctx => ' ' + ctx.parsed.y + ' usages' }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: { beginAtZero: true, grid: { color: '#1e2340' }, ticks: { font: { size: 11 }, stepSize: 1 } }
                }
            }
        });

        // Resource Breakdown — Big Donut
        const resourceData = {!! json_encode($resourceDonut->values()) !!};
        new Chart(document.getElementById('resourceBreakdownDonut'), {
            type: 'doughnut',
            data: {
                labels: resourceData.map(r => r.name),
                datasets: [{
                    data: resourceData.map(r => r.count),
                    backgroundColor: chartColors.slice(0, resourceData.length),
                    borderWidth: 0, hoverOffset: 8, hoverBorderWidth: 2, hoverBorderColor: '#fff',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '60%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#2a2f47', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                        callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed + ' usages' }
                    }
                },
                animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' }
            },
            plugins: [{
                id: 'centerTotal',
                afterDraw(chart) {
                    const { ctx, chartArea: { left, right, top, bottom } } = chart;
                    const total = resourceData.reduce((s, r) => s + r.count, 0);
                    ctx.save(); ctx.textAlign = 'center';
                    ctx.font = 'bold 22px sans-serif'; ctx.fillStyle = '#ffffff';
                    ctx.fillText(total, (left+right)/2, (top+bottom)/2 - 4);
                    ctx.font = '11px sans-serif'; ctx.fillStyle = '#6b7280';
                    ctx.fillText('total', (left+right)/2, (top+bottom)/2 + 14);
                    ctx.restore();
                }
            }]
        });

        // Usage by Tier — Big Donut
        new Chart(document.getElementById('tierDonutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Silver', 'Gold', 'Platinum'],
                datasets: [{
                    data: [{!! $silverUsage !!}, {!! $goldUsage !!}, {!! $platinumUsage !!}],
                    backgroundColor: ['#6b7280', '#eab308', '#a855f7'],
                    borderWidth: 0, hoverOffset: 8, hoverBorderWidth: 2, hoverBorderColor: '#fff',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '55%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#2a2f47', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                var total = ctx.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                                var pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                                return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                },
                animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' }
            },
            plugins: [{
                id: 'tierCenter',
                afterDraw(chart) {
                    const { ctx, chartArea: { left, right, top, bottom } } = chart;
                    ctx.save(); ctx.textAlign = 'center';
                    ctx.font = 'bold 20px sans-serif'; ctx.fillStyle = '#ffffff';
                    ctx.fillText({!! $tierUsageTotal !!}, (left+right)/2, (top+bottom)/2 - 4);
                    ctx.font = '10px sans-serif'; ctx.fillStyle = '#6b7280';
                    ctx.fillText('usages', (left+right)/2, (top+bottom)/2 + 14);
                    ctx.restore();
                }
            }]
        });

        // Category Demand — Donut
        new Chart(document.getElementById('categoryDonut'), {
            type: 'doughnut',
            data: {
                labels: ['Silver Resources', 'Gold Resources', 'Platinum Resources'],
                datasets: [{
                    data: [{!! $silverRes !!}, {!! $goldRes !!}, {!! $platinumRes !!}],
                    backgroundColor: ['#6b7280', '#eab308', '#a855f7'],
                    borderWidth: 0, hoverOffset: 8, hoverBorderWidth: 2, hoverBorderColor: '#fff',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '55%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#2a2f47', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                var total = ctx.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                                var pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                                return ' ' + ctx.parsed + ' usages (' + pct + '%)';
                            }
                        }
                    }
                },
                animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' }
            },
            plugins: [{
                id: 'catCenter',
                afterDraw(chart) {
                    const { ctx, chartArea: { left, right, top, bottom } } = chart;
                    ctx.save(); ctx.textAlign = 'center';
                    ctx.font = 'bold 18px sans-serif'; ctx.fillStyle = '#f59e0b';
                    ctx.fillText('{!! $totalResources !!}', (left+right)/2, (top+bottom)/2 - 4);
                    ctx.font = '10px sans-serif'; ctx.fillStyle = '#6b7280';
                    ctx.fillText('resources', (left+right)/2, (top+bottom)/2 + 14);
                    ctx.restore();
                }
            }]
        });

        // Daily Active — Bar Chart
        new Chart(document.getElementById('dailyActiveChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_column($dailyActive, 'label')) !!},
                datasets: [{
                    data: {!! json_encode(array_column($dailyActive, 'count')) !!},
                    backgroundColor: '#f59e0b',
                    borderRadius: 6, barThickness: 18, hoverBackgroundColor: '#fbbf24',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#f59e0b', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                        callbacks: { label: function(ctx) { return ' ' + ctx.parsed.y + ' passengers'; } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, grid: { color: '#1e2340' }, ticks: { font: { size: 11 }, stepSize: 1 } }
                }
            }
        });

        // Hourly Usage — Area Chart
        const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
        const hourlyGrad = hourlyCtx.createLinearGradient(0, 0, 0, 200);
        hourlyGrad.addColorStop(0, 'rgba(59, 130, 246, 0.3)');
        hourlyGrad.addColorStop(1, 'rgba(59, 130, 246, 0)');

        new Chart(hourlyCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: 24}, function(_, i) { return String(i).padStart(2, '0') + ':00'; }),
                datasets: [{
                    data: {!! json_encode($hourlyData) !!},
                    borderColor: '#3b82f6', backgroundColor: hourlyGrad,
                    borderWidth: 2, fill: true, tension: 0.4,
                    pointRadius: 0, pointHoverRadius: 5,
                    pointHoverBackgroundColor: '#3b82f6', pointHoverBorderColor: '#fff', pointHoverBorderWidth: 2,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#3b82f6', borderWidth: 1,
                        titleColor: '#3b82f6', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                        callbacks: { label: function(ctx) { return ' ' + ctx.parsed.y + ' usages'; } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 9 }, maxTicksLimit: 8 } },
                    y: { beginAtZero: true, grid: { color: '#1e2340' }, ticks: { font: { size: 10 }, stepSize: 1 } }
                }
            }
        });
    </script>

    @else
    {{-- ============================================ --}}
    {{-- PASSENGER DASHBOARD                          --}}
    {{-- ============================================ --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">
            Welcome Aboard, {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Stat cards with mini donuts --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-gray-400 text-xs uppercase tracking-wider">Membership</div>
                            <div class="text-2xl font-bold mt-1
                                {{ auth()->user()->membership_level === 'platinum' ? 'text-purple-400' :
                                   (auth()->user()->membership_level === 'gold' ? 'text-yellow-400' : 'text-gray-300') }}">
                                {{ ucfirst(auth()->user()->membership_level) }}
                            </div>
                        </div>
                        <div class="w-14 h-14">
                            <canvas id="accessDonut"></canvas>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500">{{ $accessibleResources->count() }} of {{ $totalResources }} resources</div>
                </div>

                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="text-gray-400 text-xs uppercase tracking-wider">Total Usages</div>
                    <div class="text-2xl font-bold text-amber-400 mt-1">{{ $usageCount }}</div>
                    <div class="mt-2 text-xs text-gray-500">Your lifetime usage</div>
                </div>

                <div class="bg-[#1a1f37] rounded-xl p-5 border border-[#2a2f47]">
                    <div class="text-gray-400 text-xs uppercase tracking-wider">Resources Used</div>
                    <div class="text-2xl font-bold text-white mt-1">{{ $myResourceUsage->count() }}</div>
                    <div class="mt-2 text-xs text-gray-500">Different resources</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Resources list --}}
                <div class="lg:col-span-2 bg-[#1a1f37] rounded-xl border border-[#2a2f47]">
                    <div class="px-6 py-4 border-b border-[#2a2f47] flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-white">Your Resources</h3>
                        <a href="{{ route('resources.index') }}" class="text-amber-400 text-xs">View All &rarr;</a>
                    </div>
                    <div class="divide-y divide-[#2a2f47]">
                        @foreach($accessibleResources as $resource)
                            <div class="px-6 py-3 flex justify-between items-center hover:bg-[#1e2440] transition">
                                <div>
                                    <span class="text-white text-sm">{{ $resource->name }}</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ml-2
                                        {{ $resource->minimum_membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                           ($resource->minimum_membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                        {{ ucfirst($resource->minimum_membership_level) }}
                                    </span>
                                </div>
                                <form method="POST" action="{{ route('resources.use', $resource) }}">
                                    @csrf
                                    <button type="submit" class="text-xs bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold px-3 py-1.5 rounded-lg transition">
                                        Use
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- My usage donut --}}
                <div class="bg-[#1a1f37] rounded-xl border border-[#2a2f47] p-5">
                    <h3 class="text-sm font-semibold text-white mb-4">My Usage Breakdown</h3>
                    @if($myResourceUsage->count() > 0)
                        <div class="h-48">
                            <canvas id="myUsageDonut"></canvas>
                        </div>
                        <div class="mt-4 space-y-2">
                            @php $myColors = ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444', '#a855f7', '#ec4899', '#06b6d4']; @endphp
                            @foreach($myResourceUsage as $i => $usage)
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center">
                                        <span class="w-2 h-2 rounded-full mr-2" style="background: {{ $myColors[$i % count($myColors)] }}"></span>
                                        <span class="text-gray-300">{{ $usage->resource->name }}</span>
                                    </div>
                                    <span class="text-gray-400">{{ $usage->count }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center justify-center h-48 text-gray-500 text-sm">No usage yet</div>
                    @endif

                    {{-- Recent Usage --}}
                    <div class="mt-6 pt-4 border-t border-[#2a2f47]">
                        <h4 class="text-xs font-semibold text-gray-400 uppercase mb-3">Recent Activity</h4>
                        @forelse($recentUsage as $usage)
                            <div class="flex justify-between items-center py-1.5">
                                <span class="text-amber-400 text-xs">{{ $usage->resource->name }}</span>
                                <span class="text-gray-500 text-xs">{{ $usage->used_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="text-gray-500 text-xs">Start using resources!</div>
                        @endforelse
                        @if($recentUsage->count() > 0)
                            <a href="{{ route('resources.my-usage') }}" class="text-amber-400 hover:text-amber-300 text-xs mt-2 inline-block">Full history &rarr;</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color = '#6b7280';
        Chart.defaults.borderColor = '#2a2f47';

        // Access donut
        new Chart(document.getElementById('accessDonut'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [{{ $accessibleResources->count() }}, {{ $totalResources - $accessibleResources->count() }}],
                    backgroundColor: ['#f59e0b', '#1e2340'],
                    borderWidth: 0,
                }]
            },
            options: { responsive: true, maintainAspectRatio: true, cutout: '70%', plugins: { legend: { display: false }, tooltip: { enabled: false } } }
        });

        @if($myResourceUsage->count() > 0)
        // My usage donut
        const myColors = ['#f59e0b', '#3b82f6', '#22c55e', '#ef4444', '#a855f7', '#ec4899', '#06b6d4'];
        const myData = {!! json_encode($myResourceUsage->map(fn($u) => ['name' => $u->resource->name, 'count' => $u->count])->values()) !!};
        new Chart(document.getElementById('myUsageDonut'), {
            type: 'doughnut',
            data: {
                labels: myData.map(d => d.name),
                datasets: [{
                    data: myData.map(d => d.count),
                    backgroundColor: myColors.slice(0, myData.length),
                    borderWidth: 0, hoverOffset: 8, hoverBorderWidth: 2, hoverBorderColor: '#fff',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '55%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1f37', borderColor: '#f59e0b', borderWidth: 1,
                        titleColor: '#f59e0b', bodyColor: '#fff', padding: 10, cornerRadius: 8,
                    }
                },
                animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' }
            },
            plugins: [{
                id: 'myCenter',
                afterDraw(chart) {
                    const { ctx, chartArea: { left, right, top, bottom } } = chart;
                    const total = myData.reduce((s, d) => s + d.count, 0);
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 20px sans-serif';
                    ctx.fillStyle = '#ffffff';
                    ctx.fillText(total, (left+right)/2, (top+bottom)/2 - 4);
                    ctx.font = '10px sans-serif';
                    ctx.fillStyle = '#6b7280';
                    ctx.fillText('total', (left+right)/2, (top+bottom)/2 + 14);
                    ctx.restore();
                }
            }]
        });
        @endif
    </script>
    @endif
</x-app-layout>
