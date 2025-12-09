<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Made in India')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white min-h-screen">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-green-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-flag text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">Admin Panel</h2>
                        <p class="text-sm text-slate-300">Made in India</p>
                    </div>
                </div>

                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white bg-orange-600 rounded-lg hover:bg-orange-700 transition-colors duration-200">
                        <i class="fas fa-chart-pie w-5 h-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Products -->
                    <a href="{{ route('admin.products') ?? '#' }}" 
                       @if(!Route::has('admin.products')) onclick="alert('Products management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-shopping-bag w-5 h-5"></i>
                        <span>Products</span>
                        @if(!Route::has('admin.products'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Manufacturers -->
                    <a href="{{ route('admin.manufacturers') ?? '#' }}" 
                       @if(!Route::has('admin.manufacturers')) onclick="alert('Manufacturers management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-industry w-5 h-5"></i>
                        <span>Manufacturers</span>
                        @if(!Route::has('admin.manufacturers'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Categories -->
                    <a href="{{ route('admin.categories') ?? '#' }}" 
                       @if(!Route::has('admin.categories')) onclick="alert('Categories management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-tags w-5 h-5"></i>
                        <span>Categories</span>
                        @if(!Route::has('admin.categories'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Locations -->
                    <a href="{{ route('admin.locations') ?? '#' }}" 
                       @if(!Route::has('admin.locations')) onclick="alert('Locations management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-map-marker-alt w-5 h-5"></i>
                        <span>Locations</span>
                        @if(!Route::has('admin.locations'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Orders -->
                    <a href="{{ route('admin.orders') ?? '#' }}" 
                       @if(!Route::has('admin.orders')) onclick="alert('Orders management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-shopping-cart w-5 h-5"></i>
                        <span>Orders</span>
                        @if(!Route::has('admin.orders'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Users -->
                    <a href="{{ route('admin.users') ?? '#' }}" 
                       @if(!Route::has('admin.users')) onclick="alert('Users management coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-users w-5 h-5"></i>
                        <span>Users</span>
                        @if(!Route::has('admin.users'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Analytics -->
                    <a href="{{ route('admin.analytics') ?? '#' }}" 
                       @if(!Route::has('admin.analytics')) onclick="alert('Analytics coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-chart-line w-5 h-5"></i>
                        <span>Analytics</span>
                        @if(!Route::has('admin.analytics'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>

                    <!-- Settings -->
                    <a href="{{ route('admin.settings') ?? '#' }}" 
                       @if(!Route::has('admin.settings')) onclick="alert('Settings coming soon!')" @endif
                       class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog w-5 h-5"></i>
                        <span>Settings</span>
                        @if(!Route::has('admin.settings'))
                            <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                        @endif
                    </a>
                </nav>
            </div>

            <!-- Back to Website Button -->
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <a href="/" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-green-600 to-orange-600 hover:from-green-700 hover:to-orange-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left w-5 h-5"></i>
                    <span>Back to Website</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-sm text-gray-600">@yield('page-description', 'Manage your Made in India platform')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Admin User Info -->
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div class="text-sm">
                                <p class="font-medium text-gray-800">Admin User</p>
                                <p class="text-gray-500">admin@madeindia.com</p>
                            </div>
                        </div>
                        <!-- Logout -->
                        <a href="{{ route('admin.logout') }}" class="text-gray-500 hover:text-red-600 transition-colors duration-300">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>