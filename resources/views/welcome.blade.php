@extends('layouts.app')

@section('title', 'Made in India - Discover Local Products Near You')

@section('content')
<!-- Hero Section with Location Detection -->
<section class="relative min-h-screen flex items-center justify-center saffron-gradient">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                <i class="fas fa-flag text-4xl text-white"></i>
            </div>
        </div>
        
        <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-white via-orange-100 to-green-200">
            Discover Products<br>Made in India
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-orange-100">
            Find authentic Indian products near you and support local manufacturers
        </p>

        <!-- Location-Based Search -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" id="productSearch" placeholder="Search products, brands, or categories..." 
                               class="w-full px-4 py-3 rounded-xl border-0 text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-white/50">
                    </div>
                    <button class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
                
                <!-- Location Status -->
                <div class="mt-4 text-center">
                    <p class="text-white/80 text-sm">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span id="locationStatus">Detecting your location...</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="flex flex-wrap justify-center gap-3 mb-8">
            <button class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-2 rounded-full font-semibold hover:bg-white/30 transition-all duration-300 filter-btn" data-filter="100">
                100% Made in India
            </button>
            <button class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-2 rounded-full font-semibold hover:bg-white/30 transition-all duration-300 filter-btn" data-filter="50">
                50% Made in India
            </button>
            <button class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-6 py-2 rounded-full font-semibold hover:bg-white/30 transition-all duration-300 filter-btn" data-filter="nearby">
                <i class="fas fa-location-arrow mr-2"></i>Nearby
            </button>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/products" class="bg-gradient-to-r from-green-600 to-emerald-700 hover:from-green-700 hover:to-emerald-800 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-shopping-bag mr-2"></i>Browse Products
            </a>
            <a href="/map" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-map mr-2"></i>Map View
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-6">Why Choose Made in India?</h2>
            <p class="text-xl text-slate-600 max-w-3xl mx-auto">
                Support local manufacturers, discover authentic products, and contribute to India's economic growth
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Location-Based Discovery -->
            <div class="bg-gradient-to-br from-orange-50 to-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-orange-100">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Location-Based Discovery</h3>
                <p class="text-slate-600 mb-6">Find products and manufacturers near you with GPS-powered search and distance-based sorting.</p>
                <button class="bg-gradient-to-r from-orange-500 to-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:from-orange-600 hover:to-red-700 transition-all duration-300">
                    Enable Location
                </button>
            </div>

            <!-- Authentic Indian Products -->
            <div class="bg-gradient-to-br from-green-50 to-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-green-100">
                <div class="w-16 h-16 bg-gradient-to-r from-green-600 to-emerald-700 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-flag text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">100% Authentic</h3>
                <p class="text-slate-600 mb-6">Every product is verified with origin badges showing the percentage of Indian manufacturing content.</p>
                <button class="bg-gradient-to-r from-green-600 to-emerald-700 text-white px-6 py-2 rounded-lg font-semibold hover:from-green-700 hover:to-emerald-800 transition-all duration-300">
                    View Verified
                </button>
            </div>

            <!-- Direct Manufacturer Contact -->
            <div class="bg-gradient-to-br from-blue-50 to-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-blue-100">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-phone text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-4">Direct Contact</h3>
                <p class="text-slate-600 mb-6">Connect directly with manufacturers through call, WhatsApp, or get directions to their location.</p>
                <button class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-6 py-2 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-800 transition-all duration-300">
                    Contact Now
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Nearby Products Section -->
<section class="py-20 bg-gradient-to-br from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-6">Products Near You</h2>
            <p class="text-xl text-slate-600">Discover authentic Indian products in your area</p>
        </div>

        <!-- Location Input -->
        <div class="max-w-md mx-auto mb-12">
            <div class="bg-white rounded-2xl p-4 shadow-lg border border-slate-200">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-map-marker-alt text-orange-500"></i>
                    <input type="text" id="locationInput" placeholder="Enter pincode or city name" 
                           class="flex-1 border-0 focus:outline-none text-slate-800">
                    <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors duration-300">
                        Set Location
                    </button>
                </div>
            </div>
        </div>

        <!-- Sample Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="nearbyProducts">
            <!-- Sample Product Cards -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200?text=Handloom+Saree" alt="Product" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-full">100% Made in India</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-map-marker-alt mr-1"></i>2.3 km
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800 mb-2">Handloom Silk Saree</h3>
                    <p class="text-sm text-slate-600 mb-3">Traditional silk saree from local weavers</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            <i class="fas fa-industry mr-1"></i>Silk Weavers Co.
                        </span>
                        <div class="flex space-x-2">
                            <button class="text-green-600 hover:text-green-700 text-sm">
                                <i class="fas fa-phone"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-700 text-sm">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-700 text-sm">
                                <i class="fas fa-directions"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200?text=Organic+Spices" alt="Product" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="bg-orange-600 text-white text-xs font-bold px-2 py-1 rounded-full">75% Made in India</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-map-marker-alt mr-1"></i>1.8 km
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800 mb-2">Organic Spice Mix</h3>
                    <p class="text-sm text-slate-600 mb-3">Pure organic spices from local farmers</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            <i class="fas fa-industry mr-1"></i>Spice Masters
                        </span>
                        <div class="flex space-x-2">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded-full">
                                Buy Online
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200?text=Handicraft+Pot" alt="Product" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-full">100% Made in India</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-map-marker-alt mr-1"></i>3.1 km
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800 mb-2">Clay Water Pot</h3>
                    <p class="text-sm text-slate-600 mb-3">Traditional clay pot by local artisans</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            <i class="fas fa-industry mr-1"></i>Pottery Works
                        </span>
                        <div class="flex space-x-2">
                            <button class="text-green-600 hover:text-green-700 text-sm">
                                <i class="fas fa-phone"></i>
                            </button>
                            <button class="text-green-600 hover:text-green-700 text-sm">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-700 text-sm">
                                <i class="fas fa-directions"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative">
                    <img src="https://via.placeholder.com/300x200?text=Ayurvedic+Oil" alt="Product" class="w-full h-48 object-cover">
                    <div class="absolute top-3 right-3">
                        <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-full">100% Made in India</span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-map-marker-alt mr-1"></i>0.9 km
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-800 mb-2">Ayurvedic Hair Oil</h3>
                    <p class="text-sm text-slate-600 mb-3">Natural hair oil with herbal ingredients</p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            <i class="fas fa-industry mr-1"></i>Herbal Care
                        </span>
                        <div class="flex space-x-2">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded-full">
                                Buy Online
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="/products" class="bg-gradient-to-r from-orange-600 to-green-600 hover:from-orange-700 hover:to-green-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-eye mr-2"></i>View All Products
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-800 mb-6">Popular Categories</h2>
            <p class="text-xl text-slate-600">Explore products across various Indian industries</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-pink-500 to-red-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-tshirt text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Textiles</h3>
            </div>

            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-seedling text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Food & Spices</h3>
            </div>

            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-palette text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Handicrafts</h3>
            </div>

            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-laptop text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Electronics</h3>
            </div>

            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-home text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Home & Garden</h3>
            </div>

            <div class="text-center group cursor-pointer">
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-r from-teal-500 to-green-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-leaf text-2xl text-white"></i>
                </div>
                <h3 class="font-semibold text-slate-800 group-hover:text-orange-600 transition-colors duration-300">Ayurvedic</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 green-gradient">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold text-white mb-6">Support Indian Manufacturers</h2>
        <p class="text-xl text-green-100 mb-8">
            Join thousands of customers who choose Indian products and support local businesses
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/manufacturers" class="bg-white text-green-700 px-8 py-4 rounded-xl font-semibold hover:bg-green-50 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-industry mr-2"></i>Find Manufacturers
            </a>
            <a href="/map" class="bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-map mr-2"></i>Explore Map
            </a>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Location detection and management
    function detectLocation() {
        if (navigator.geolocation) {
            $('#locationStatus').text('Detecting location...');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Store in localStorage
                    localStorage.setItem('userLat', lat);
                    localStorage.setItem('userLng', lng);
                    
                    $('#locationStatus').html('<i class="fas fa-check-circle mr-2"></i>Location detected successfully');
                    $('#currentLocation').text('Location Detected');
                    
                    // Load nearby products
                    loadNearbyProducts(lat, lng);
                },
                function(error) {
                    $('#locationStatus').html('<i class="fas fa-exclamation-triangle mr-2"></i>Please enable location or set manually');
                    $('#currentLocation').text('Set Location');
                }
            );
        }
    }
    
    // Load nearby products based on location
    function loadNearbyProducts(lat, lng) {
        // In real implementation, make AJAX call to get products near coordinates
        console.log('Loading products near:', lat, lng);
        // Update product grid with location-based data
    }
    
    // Filter buttons
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('bg-white/40').addClass('bg-white/20');
        $(this).removeClass('bg-white/20').addClass('bg-white/40');
        
        const filter = $(this).data('filter');
        console.log('Applying filter:', filter);
        // Apply filter logic here
    });
    
    // Location input
    $('#locationInput').on('keypress', function(e) {
        if (e.which === 13) {
            const location = $(this).val();
            console.log('Setting location to:', location);
            // Geocode location and update products
        }
    });
    
    // Auto-detect location on page load
    detectLocation();
});
</script>
@endsection