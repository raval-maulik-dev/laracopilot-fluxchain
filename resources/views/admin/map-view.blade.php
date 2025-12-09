@extends('layouts.admin')

@section('title', 'Map View - Locations & Distribution')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8">
        <div class="mb-4 lg:mb-0">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Map View</h1>
            <p class="text-slate-600">Monitor locations, distribution centers, and delivery zones</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                Add Location
            </button>
            <button class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export Data
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Total Locations</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['total_locations'] }}</p>
                    <p class="text-sm text-blue-600 font-medium">Across all regions</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Active Stores</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['active_stores'] }}</p>
                    <p class="text-sm text-emerald-600 font-medium">{{ number_format(($data['stats']['active_stores']/$data['stats']['total_locations'])*100, 1) }}% operational</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2-16l6 6 6-6"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Warehouses</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['warehouses'] }}</p>
                    <p class="text-sm text-indigo-600 font-medium">Distribution hubs</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Avg Delivery Time</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $data['stats']['avg_delivery_time'] }}h</p>
                    <p class="text-sm text-orange-600 font-medium">Cross-network</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Interactive Map -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-xl font-semibold text-slate-800 mb-4 sm:mb-0">Location Map</h2>
                        <div class="flex items-center space-x-3">
                            <select class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option>All Locations</option>
                                <option>Retail Stores</option>
                                <option>Warehouses</option>
                                <option>Distribution Centers</option>
                            </select>
                            <button class="p-2 text-slate-400 hover:text-slate-600 border border-slate-300 rounded-lg hover:bg-slate-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Fixed Dimension Map Container -->
                <div class="w-full overflow-x-auto">
                    <div style="width: 900px; height: 500px; min-width: 900px;">
                        <div id="map" class="w-full h-full bg-gradient-to-br from-blue-50 to-indigo-100 relative">
                            <!-- Map Placeholder with Interactive Elements -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-24 h-24 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-slate-700 mb-2">Interactive Map View</h3>
                                    <p class="text-slate-500 text-sm">Map integration would display here</p>
                                    <p class="text-slate-400 text-xs mt-2">Google Maps / Mapbox / OpenStreetMap</p>
                                </div>
                            </div>

                            <!-- Sample Location Markers -->
                            @foreach($data['locations'] as $index => $location)
                            <div class="absolute transform -translate-x-1/2 -translate-y-1/2 cursor-pointer location-marker" 
                                 style="left: {{ 20 + ($index * 15) }}%; top: {{ 30 + ($index * 10) }}%;"
                                 data-location="{{ json_encode($location) }}">
                                <div class="w-6 h-6 bg-gradient-to-r from-red-500 to-pink-600 rounded-full border-2 border-white shadow-lg hover:scale-110 transition-transform duration-200">
                                    <div class="w-full h-full rounded-full animate-ping bg-red-400 opacity-75"></div>
                                </div>
                                <div class="absolute top-8 left-1/2 transform -translate-x-1/2 bg-white rounded-lg shadow-lg p-3 min-w-48 opacity-0 hover:opacity-100 transition-opacity duration-200 z-10">
                                    <h4 class="font-semibold text-slate-800 text-sm">{{ $location['name'] }}</h4>
                                    <p class="text-xs text-slate-600 mb-2">{{ $location['type'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $location['address'] }}</p>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-xs font-medium text-emerald-600">${{ number_format($location['monthly_sales']) }}</span>
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span class="text-xs text-slate-600">{{ $location['rating'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <p class="text-sm text-slate-500 p-4 border-t border-slate-100">*Optimized for desktop viewing - scroll horizontally on smaller screens</p>
            </div>
        </div>

        <!-- Location Details Sidebar -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Coverage Areas</span>
                        <span class="font-semibold text-slate-800">{{ $data['stats']['coverage_areas'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Shipping Zones</span>
                        <span class="font-semibold text-slate-800">{{ $data['stats']['shipping_zones'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Partner Locations</span>
                        <span class="font-semibold text-slate-800">{{ $data['stats']['partner_locations'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Distribution Centers</span>
                        <span class="font-semibold text-slate-800">{{ $data['stats']['distribution_centers'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Zones -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Shipping Zones</h3>
                <div class="space-y-3">
                    @foreach($data['shipping_zones'] as $zone)
                    <div class="border border-slate-200 rounded-lg p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-medium text-slate-800 text-sm">{{ $zone['zone'] }}</h4>
                            <span class="text-xs font-medium text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full">
                                {{ $zone['coverage'] }}
                            </span>
                        </div>
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Delivery Time:</span>
                                <span class="font-medium">{{ $zone['delivery_time'] }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Cost:</span>
                                <span class="font-medium">{{ $zone['cost'] }}</span>
                            </div>
                            <div class="flex justify-between text-xs text-slate-600">
                                <span>Locations:</span>
                                <span class="font-medium">{{ $zone['locations'] }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Recent Activity</h3>
                <div class="space-y-3">
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-slate-800">New store opened in Brooklyn</p>
                            <p class="text-xs text-slate-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-slate-800">Warehouse capacity increased</p>
                            <p class="text-xs text-slate-500">5 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-orange-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-slate-800">Delivery zone updated</p>
                            <p class="text-xs text-slate-500">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Locations Table -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-semibold text-slate-800">All Locations</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Location</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Type</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Manager</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Inventory</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Monthly Sales</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Rating</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Status</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['locations'] as $location)
                    <tr class="hover:bg-slate-50 transition-colors duration-200">
                        <td class="py-4 px-6">
                            <div>
                                <h3 class="font-semibold text-slate-800">{{ $location['name'] }}</h3>
                                <p class="text-sm text-slate-500">{{ $location['address'] }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                {{ $location['type'] == 'Retail Store' ? 'bg-blue-100 text-blue-800' : 
                                   ($location['type'] == 'Warehouse' ? 'bg-purple-100 text-purple-800' : 'bg-indigo-100 text-indigo-800') }}">
                                {{ $location['type'] }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <div>
                                <p class="font-medium text-slate-800">{{ $location['manager'] }}</p>
                                <p class="text-sm text-slate-500">{{ $location['phone'] }}</p>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-slate-800">{{ number_format($location['inventory_count']) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-emerald-600">${{ number_format($location['monthly_sales']) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-medium text-slate-700">{{ $location['rating'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                                {{ $location['status'] }}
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
                                <button class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors duration-200" title="Edit Location">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Location marker hover effects
    $('.location-marker').hover(
        function() {
            $(this).find('.animate-ping').addClass('opacity-100');
        },
        function() {
            $(this).find('.animate-ping').removeClass('opacity-100');
        }
    );

    // Location marker click event
    $('.location-marker').click(function() {
        var locationData = $(this).data('location');
        console.log('Location clicked:', locationData);
        // Here you would typically show a detailed modal or update the sidebar
    });

    // Map view controls
    $('#map').on('wheel', function(e) {
        e.preventDefault();
        // Zoom functionality would be implemented here
    });
});
</script>
@endsection