@extends('layouts.admin')

@section('title', 'Manufacturers Management')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8">
        <div class="mb-4 lg:mb-0">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Manufacturers Management</h1>
            <p class="text-slate-600">Manage supplier relationships and manufacturing partnerships</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button class="bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add Manufacturer
            </button>
            <button class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Performance Report
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Total Manufacturers</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['total_manufacturers'] }}</p>
                    <p class="text-sm text-blue-600 font-medium">Global partnerships</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Active Partnerships</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['active_partnerships'] }}</p>
                    <p class="text-sm text-emerald-600 font-medium">{{ number_format(($data['stats']['active_partnerships']/$data['stats']['total_manufacturers'])*100, 1) }}% active rate</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Average Rating</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['avg_rating'] }}</p>
                    <p class="text-sm text-yellow-600 font-medium">Quality score</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Revenue Share</p>
                    <p class="text-3xl font-bold text-slate-800">${{ number_format($data['stats']['revenue_share']/1000) }}K</p>
                    <p class="text-sm text-purple-600 font-medium">Monthly total</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Performance Charts -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Top Performers Chart -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Top Performers by Revenue</h3>
                <!-- Fixed Dimensions Chart Container -->
                <div class="w-full overflow-x-auto">
                    <div style="width: 700px; height: 300px; min-width: 700px;">
                        <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-purple-50 rounded-xl flex items-center justify-center">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <p class="text-slate-600 font-medium">Revenue Performance Chart</p>
                                <p class="text-slate-400 text-sm">Chart.js / D3.js Integration</p>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-sm text-slate-500 mt-4">*Desktop optimized - scroll horizontally on smaller screens</p>
            </div>

            <!-- Order Volume Chart -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Order Volume Trends</h3>
                <!-- Fixed Dimensions Chart Container -->
                <div class="w-full overflow-x-auto">
                    <div style="width: 700px; height: 250px; min-width: 700px;">
                        <div class="w-full h-full bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl flex items-center justify-center">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                </div>
                                <p class="text-slate-600 font-medium">Order Volume Chart</p>
                                <p class="text-slate-400 text-sm">Line Chart Integration</p>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-sm text-slate-500 mt-4">*Desktop optimized - scroll horizontally on smaller screens</p>
            </div>
        </div>

        <!-- Performance Metrics Sidebar -->
        <div class="space-y-6">
            <!-- Top Revenue Generators -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Top Revenue</h3>
                <div class="space-y-3">
                    @foreach($data['performance_metrics']['top_revenue'] as $index => $manufacturer)
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-800 text-sm">{{ $manufacturer['name'] }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-emerald-600">${{ number_format($manufacturer['revenue']) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Order Volume -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Top Orders</h3>
                <div class="space-y-3">
                    @foreach($data['performance_metrics']['top_orders'] as $index => $manufacturer)
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-800 text-sm">{{ $manufacturer['name'] }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-blue-600">{{ number_format($manufacturer['orders']) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button class="w-full text-left p-3 hover:bg-slate-50 rounded-lg transition-colors duration-200 border border-slate-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-slate-700">New Partnership</span>
                        </div>
                    </button>
                    <button class="w-full text-left p-3 hover:bg-slate-50 rounded-lg transition-colors duration-200 border border-slate-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-slate-700">Generate Report</span>
                        </div>
                    </button>
                    <button class="w-full text-left p-3 hover:bg-slate-50 rounded-lg transition-colors duration-200 border border-slate-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h4a1 1 0 011 1v2m-6 0h8m0 0v2m0 0H7m8 0v12a2 2 0 01-2 2H9a2 2 0 01-2-2V8m8 0V6a1 1 0 00-1-1H8a1 1 0 00-1 1v2"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-slate-700">Bulk Update</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Manufacturers Table -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-xl font-semibold text-slate-800 mb-4 sm:mb-0">All Manufacturers</h2>
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <input type="text" placeholder="Search manufacturers..." class="pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <select class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Pending</option>
                        <option>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Manufacturer</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Contact</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Location</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Categories</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Products</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Revenue</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Rating</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Status</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['manufacturers'] as $manufacturer)
                    <tr class="hover:bg-slate-50 transition-colors duration-200">
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $manufacturer['logo'] }}" alt="{{ $manufacturer['name'] }}" class="w-12 h-12 rounded-lg object-cover">
                                <div>
                                    <h3 class="font-semibold text-slate-800">{{ $manufacturer['name'] }}</h3>
                                    <p class="text-sm text-slate-500">Est. {{ $manufacturer['established'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div>
                                <p class="font-medium text-slate-800">{{ $manufacturer['contact_person'] }}</p>
                                <p class="text-sm text-slate-500">{{ $manufacturer['email'] }}</p>
                                <p class="text-sm text-slate-500">{{ $manufacturer['phone'] }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div>
                                <p class="text-sm text-slate-700">{{ $manufacturer['country'] }}</p>
                                <p class="text-xs text-slate-500">{{ explode(',', $manufacturer['address'])[0] }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex flex-wrap gap-1">
                                @foreach($manufacturer['categories'] as $category)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $category }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-slate-800">{{ $manufacturer['products_count'] }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-emerald-600">${{ number_format($manufacturer['monthly_revenue']) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-medium text-slate-700">{{ $manufacturer['rating'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                                {{ $manufacturer['status'] }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-2">
                                <button class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors duration-200" title="Edit Manufacturer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors duration-200" title="View Products">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-600 mb-4 sm:mb-0">
                    Showing 1 to {{ count($data['manufacturers']) }} of {{ $data['stats']['total_manufacturers'] }} manufacturers
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-2 text-slate-400 hover:text-slate-600 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">
                        Previous
                    </button>
                    <button class="px-3 py-2 bg-indigo-600 text-white rounded-lg">1</button>
                    <button class="px-3 py-2 text-slate-600 hover:text-slate-800 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">2</button>
                    <button class="px-3 py-2 text-slate-600 hover:text-slate-800 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Search functionality
    $('input[placeholder="Search manufacturers..."]').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Status filter
    $('select').change(function() {
        var selectedStatus = $(this).val();
        if (selectedStatus === 'All Status') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                var rowStatus = $(this).find('.bg-emerald-100').text().trim();
                $(this).toggle(rowStatus === selectedStatus);
            });
        }
    });

    // Row hover effects
    $('tbody tr').hover(
        function() {
            $(this).addClass('shadow-md');
        },
        function() {
            $(this).removeClass('shadow-md');
        }
    );
});
</script>
@endsection