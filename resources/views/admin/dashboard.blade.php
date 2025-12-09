@extends('layouts.admin')

@section('title', 'Dashboard - Made in India Admin')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your Made in India platform')

@section('content')
<div class="p-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Products</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['total_products'] }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>{{ $dashboardData['stats']['monthly_growth'] }}% this month
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-xl text-orange-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Manufacturers -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Manufacturers</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['total_manufacturers'] }}</p>
                    <p class="text-sm text-blue-600 mt-1">
                        <i class="fas fa-industry mr-1"></i>Verified partners
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-industry text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- 100% Made in India -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">100% Made in India</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['products_100_percent'] }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-flag mr-1"></i>Authentic products
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-flag text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Platform Users</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $dashboardData['stats']['total_users'] }}</p>
                    <p class="text-sm text-purple-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>{{ $dashboardData['stats']['user_growth'] }}% growth
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Products by Origin Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Products by Origin Percentage</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 300px; min-width: 600px;">
                    <canvas id="originChart" width="600" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Category Distribution -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Category Distribution</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 300px; min-width: 600px;">
                    <canvas id="categoryChart" width="600" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Products -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">Recent Products</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($dashboardData['recent_products'] as $product)
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-green-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $product['name'] }}</p>
                                <p class="text-sm text-slate-600">{{ $product['manufacturer'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full">
                                {{ $product['origin_percentage'] }}% Made in India
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Top Manufacturers -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">Top Manufacturers</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($dashboardData['top_manufacturers'] as $manufacturer)
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-industry text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $manufacturer['name'] }}</p>
                                <p class="text-sm text-slate-600">{{ $manufacturer['location'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-slate-800">{{ $manufacturer['products_count'] }} products</p>
                            <div class="flex items-center text-yellow-500">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-xs {{ $i < floor($manufacturer['rating']) ? 'text-yellow-500' : 'text-slate-300' }}"></i>
                                @endfor
                                <span class="ml-1 text-xs text-slate-600">{{ $manufacturer['rating'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Origin Chart
const originCtx = document.getElementById('originChart').getContext('2d');
new Chart(originCtx, {
    type: 'doughnut',
    data: {
        labels: ['100% Made in India', '50-99% Made in India', 'Others'],
        datasets: [{
            data: [{{ $dashboardData['stats']['products_100_percent'] }}, {{ $dashboardData['stats']['products_50_percent'] }}, {{ $dashboardData['stats']['total_products'] - $dashboardData['stats']['products_100_percent'] - $dashboardData['stats']['products_50_percent'] }}],
            backgroundColor: ['#059669', '#F59E0B', '#6B7280'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($dashboardData['category_distribution'])) !!},
        datasets: [{
            label: 'Products',
            data: {!! json_encode(array_values($dashboardData['category_distribution'])) !!},
            backgroundColor: ['#F97316', '#059669', '#8B5CF6', '#3B82F6', '#6B7280'],
            borderRadius: 8,
            borderSkipped: false
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#F1F5F9'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endsection