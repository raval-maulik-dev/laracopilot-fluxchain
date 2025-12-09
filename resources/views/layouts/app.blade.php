<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Made in India - Discover Local Products')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .saffron-gradient { background: linear-gradient(135deg, #FF9933, #FFB366); }
        .white-section { background: #FFFFFF; }
        .green-gradient { background: linear-gradient(135deg, #138808, #16A085); }
        .tricolor-border { border-image: linear-gradient(90deg, #FF9933, #FFFFFF, #138808) 1; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="saffron-gradient shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-flag text-2xl text-orange-500"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">Made in India</h1>
                        <p class="text-xs text-orange-100">Discover Local Products</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="/" class="text-white hover:text-orange-100 font-medium transition-colors duration-300">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="/products" class="text-white hover:text-orange-100 font-medium transition-colors duration-300">
                        <i class="fas fa-shopping-bag mr-2"></i>Products
                    </a>
                    <a href="/map" class="text-white hover:text-orange-100 font-medium transition-colors duration-300">
                        <i class="fas fa-map-marker-alt mr-2"></i>Map View
                    </a>
                    <a href="/manufacturers" class="text-white hover:text-orange-100 font-medium transition-colors duration-300">
                        <i class="fas fa-industry mr-2"></i>Manufacturers
                    </a>
                </nav>

                <!-- Location & Admin -->
                <div class="flex items-center space-x-4">
                    <!-- Location Display -->
                    <div class="hidden md:flex items-center space-x-2 text-white">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                        <span class="text-sm" id="currentLocation">Detecting...</span>
                    </div>
                    
                    <!-- Admin Link -->
                    <a href="/admin/login" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-4 py-2 rounded-lg font-semibold hover:bg-white/30 transition-all duration-300">
                        <i class="fas fa-user-shield mr-2"></i>Admin
                    </a>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Four Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-flag text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold">Made in India</h3>
                    </div>
                    <p class="text-slate-300 text-sm mb-4 leading-relaxed">
                        Connecting consumers with authentic Indian products and supporting local manufacturers across the nation.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-linkedin text-lg"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Home</a></li>
                        <li><a href="/products" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">All Products</a></li>
                        <li><a href="/map" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Map View</a></li>
                        <li><a href="/manufacturers" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Manufacturers</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">About Us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Categories -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Popular Categories</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Textiles & Clothing</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Food & Beverages</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Handicrafts</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Electronics</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Home & Garden</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-slate-300 text-sm">123 Swadeshi Street</p>
                                <p class="text-slate-300 text-sm">New Delhi, India 110001</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-slate-400"></i>
                            <p class="text-slate-300 text-sm">+91 11 1234 5678</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-slate-400"></i>
                            <p class="text-slate-300 text-sm">info@madeindia.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Border and Copyright -->
            <div class="border-t border-slate-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-sm text-slate-400 mb-4 md:mb-0">
                        © {{ date('Y') }} Made in India Platform. All rights reserved.
                    </div>
                    <div class="flex space-x-6 mb-4 md:mb-0">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Privacy Policy</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Terms of Service</a>
                    </div>
                    <div class="text-sm text-slate-400">
                        Made with ❤️ <span class="text-white font-medium">LaraCopilot</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Location Detection Script -->
    <script>
        $(document).ready(function() {
            // Auto-detect user location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Reverse geocoding to get city name
                    // In real implementation, use Google Maps Geocoding API
                    $('#currentLocation').text('Location Detected');
                    
                    // Store location in session/localStorage
                    localStorage.setItem('userLat', lat);
                    localStorage.setItem('userLng', lng);
                }, function(error) {
                    $('#currentLocation').text('Enable Location');
                });
            }
        });
    </script>
</body>
</html>