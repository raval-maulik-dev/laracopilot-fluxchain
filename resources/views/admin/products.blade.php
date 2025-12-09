@extends('layouts.admin')

@section('title', 'Products Management')

@section('content')
<div class="p-6">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8">
        <div class="mb-4 lg:mb-0">
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Products Management</h1>
            <p class="text-slate-600">Manage your product catalog, inventory, and pricing</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <button class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add New Product
            </button>
            <button class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                </svg>
                Import Products
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Total Products</p>
                    <p class="text-3xl font-bold text-slate-800">{{ number_format($data['stats']['total_products']) }}</p>
                    <p class="text-sm text-emerald-600 font-medium">+12% from last month</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Active Products</p>
                    <p class="text-3xl font-bold text-slate-800">{{ number_format($data['stats']['active_products']) }}</p>
                    <p class="text-sm text-emerald-600 font-medium">{{ number_format(($data['stats']['active_products']/$data['stats']['total_products'])*100, 1) }}% active rate</p>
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
                    <p class="text-sm font-medium text-slate-600 mb-1">Low Stock Items</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $data['stats']['low_stock'] }}</p>
                    <p class="text-sm text-orange-600 font-medium">Needs attention</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600 mb-1">Average Price</p>
                    <p class="text-3xl font-bold text-slate-800">${{ number_format($data['stats']['avg_price'], 2) }}</p>
                    <p class="text-sm text-slate-500 font-medium">Per product</p>
                </div>
                <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 mb-8">
        <div class="flex flex-col lg:flex-row gap-4">
            <!-- Search Bar -->
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="searchProducts" placeholder="Search products, SKU, or manufacturer..." class="w-full pl-12 pr-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Filter Dropdowns -->
            <div class="flex flex-col sm:flex-row gap-3">
                <select class="px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Categories</option>
                    @foreach($data['categories'] as $category => $count)
                        <option value="{{ $category }}">{{ $category }} ({{ $count }})</option>
                    @endforeach
                </select>

                <select class="px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="low_stock">Low Stock</option>
                    <option value="out_of_stock">Out of Stock</option>
                    <option value="draft">Draft</option>
                </select>

                <button class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-medium transition-colors duration-200">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-xl font-semibold text-slate-800 mb-4 sm:mb-0">Product Catalog</h2>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-slate-600">Show:</span>
                    <select class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option>10 per page</option>
                        <option>25 per page</option>
                        <option>50 per page</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">
                            <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Product</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">SKU</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Category</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Manufacturer</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Price</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Stock</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Status</th>
                        <th class="text-left py-4 px-6 font-semibold text-slate-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data['products'] as $product)
                    <tr class="hover:bg-slate-50 transition-colors duration-200">
                        <td class="py-4 px-6">
                            <input type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-12 h-12 rounded-lg object-cover">
                                <div>
                                    <h3 class="font-semibold text-slate-800">{{ $product['name'] }}</h3>
                                    <p class="text-sm text-slate-500">{{ $product['sales'] }} sales</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-mono text-sm text-slate-600">{{ $product['sku'] }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $product['category'] }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-slate-700">{{ $product['manufacturer'] }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold text-slate-800">${{ number_format($product['price'], 2) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-semibold {{ $product['stock'] < 25 ? 'text-orange-600' : ($product['stock'] == 0 ? 'text-red-600' : 'text-slate-800') }}">
                                {{ $product['stock'] }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            @if($product['status'] == 'Active')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                                    Active
                                </span>
                            @elseif($product['status'] == 'Low Stock')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                    <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                    Low Stock
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                    Out of Stock
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center space-x-2">
                                <button class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors duration-200" title="Edit Product">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200" title="Delete Product">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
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
                    Showing 1 to {{ count($data['products']) }} of {{ $data['stats']['total_products'] }} results
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-2 text-slate-400 hover:text-slate-600 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">
                        Previous
                    </button>
                    <button class="px-3 py-2 bg-blue-600 text-white rounded-lg">1</button>
                    <button class="px-3 py-2 text-slate-600 hover:text-slate-800 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">2</button>
                    <button class="px-3 py-2 text-slate-600 hover:text-slate-800 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">3</button>
                    <button class="px-3 py-2 text-slate-600 hover:text-slate-800 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors duration-200">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Modal (Hidden by default) -->
    <div id="bulkActionsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Bulk Actions</h3>
            <div class="space-y-3">
                <button class="w-full text-left px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors duration-200">
                    <span class="text-emerald-600 font-medium">Activate Selected</span>
                </button>
                <button class="w-full text-left px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors duration-200">
                    <span class="text-orange-600 font-medium">Mark as Low Stock</span>
                </button>
                <button class="w-full text-left px-4 py-3 hover:bg-slate-50 rounded-lg transition-colors duration-200">
                    <span class="text-red-600 font-medium">Delete Selected</span>
                </button>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button onclick="document.getElementById('bulkActionsModal').classList.add('hidden')" class="px-4 py-2 text-slate-600 hover:text-slate-800 transition-colors duration-200">
                    Cancel
                </button>
                <button class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors duration-200">
                    Apply
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Search functionality
    $('#searchProducts').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Select all checkbox functionality
    $('thead input[type="checkbox"]').change(function() {
        $('tbody input[type="checkbox"]').prop('checked', $(this).prop('checked'));
    });

    // Show bulk actions when items are selected
    $('tbody input[type="checkbox"]').change(function() {
        var checkedCount = $('tbody input[type="checkbox"]:checked').length;
        if (checkedCount > 0) {
            // Show bulk actions bar (would be implemented)
            console.log(checkedCount + ' items selected');
        }
    });
});
</script>
@endsection