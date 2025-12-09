<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function products(Request $request)
    {
        // Sample products data with location and origin information
        $products = [
            [
                'id' => 1,
                'name' => 'Handloom Silk Saree',
                'description' => 'Traditional silk saree from local weavers',
                'image' => 'https://via.placeholder.com/300x200?text=Handloom+Saree',
                'origin_percentage' => 100,
                'manufacturer' => 'Silk Weavers Co.',
                'distance' => 2.3,
                'latitude' => 28.6139,
                'longitude' => 77.2090,
                'category' => 'Textiles',
                'contact_phone' => '+91 98765 43210',
                'contact_whatsapp' => '+91 98765 43210',
                'buy_online_url' => null,
                'price' => '₹15,000'
            ],
            [
                'id' => 2,
                'name' => 'Organic Spice Mix',
                'description' => 'Pure organic spices from local farmers',
                'image' => 'https://via.placeholder.com/300x200?text=Organic+Spices',
                'origin_percentage' => 75,
                'manufacturer' => 'Spice Masters',
                'distance' => 1.8,
                'latitude' => 28.6129,
                'longitude' => 77.2095,
                'category' => 'Food & Beverages',
                'contact_phone' => '+91 98765 43211',
                'contact_whatsapp' => '+91 98765 43211',
                'buy_online_url' => 'https://example.com/spices',
                'price' => '₹500'
            ],
            [
                'id' => 3,
                'name' => 'Clay Water Pot',
                'description' => 'Traditional clay pot by local artisans',
                'image' => 'https://via.placeholder.com/300x200?text=Handicraft+Pot',
                'origin_percentage' => 100,
                'manufacturer' => 'Pottery Works',
                'distance' => 3.1,
                'latitude' => 28.6149,
                'longitude' => 77.2080,
                'category' => 'Handicrafts',
                'contact_phone' => '+91 98765 43212',
                'contact_whatsapp' => '+91 98765 43212',
                'buy_online_url' => null,
                'price' => '₹800'
            ],
            [
                'id' => 4,
                'name' => 'Ayurvedic Hair Oil',
                'description' => 'Natural hair oil with herbal ingredients',
                'image' => 'https://via.placeholder.com/300x200?text=Ayurvedic+Oil',
                'origin_percentage' => 100,
                'manufacturer' => 'Herbal Care',
                'distance' => 0.9,
                'latitude' => 28.6119,
                'longitude' => 77.2100,
                'category' => 'Ayurvedic',
                'contact_phone' => '+91 98765 43213',
                'contact_whatsapp' => '+91 98765 43213',
                'buy_online_url' => 'https://example.com/haircare',
                'price' => '₹350'
            ]
        ];

        return response()->json([
            'success' => true,
            'products' => $products,
            'total' => count($products)
        ]);
    }

    public function manufacturers()
    {
        $manufacturers = [
            [
                'id' => 1,
                'name' => 'Silk Weavers Co.',
                'logo' => 'https://via.placeholder.com/150x150?text=SW',
                'description' => 'Traditional silk weaving company established in 1985',
                'story' => 'Three generations of master weavers creating authentic Indian silk products',
                'address' => '123 Weaver Street, Silk City, Delhi 110001',
                'latitude' => 28.6139,
                'longitude' => 77.2090,
                'phone' => '+91 98765 43210',
                'email' => 'info@silkweavers.com',
                'website' => 'https://silkweavers.com',
                'products_count' => 25,
                'rating' => 4.8
            ],
            [
                'id' => 2,
                'name' => 'Spice Masters',
                'logo' => 'https://via.placeholder.com/150x150?text=SM',
                'description' => 'Premium organic spice processing and distribution',
                'story' => 'Farm-to-table spice processing with traditional methods',
                'address' => '456 Spice Market, Old Delhi 110002',
                'latitude' => 28.6129,
                'longitude' => 77.2095,
                'phone' => '+91 98765 43211',
                'email' => 'orders@spicemasters.com',
                'website' => 'https://spicemasters.com',
                'products_count' => 45,
                'rating' => 4.6
            ]
        ];

        return response()->json([
            'success' => true,
            'manufacturers' => $manufacturers,
            'total' => count($manufacturers)
        ]);
    }

    public function mapData()
    {
        $mapData = [
            'products' => [
                [
                    'id' => 1,
                    'name' => 'Handloom Silk Saree',
                    'manufacturer' => 'Silk Weavers Co.',
                    'latitude' => 28.6139,
                    'longitude' => 77.2090,
                    'origin_percentage' => 100,
                    'category' => 'Textiles',
                    'price' => '₹15,000'
                ],
                [
                    'id' => 2,
                    'name' => 'Organic Spice Mix',
                    'manufacturer' => 'Spice Masters',
                    'latitude' => 28.6129,
                    'longitude' => 77.2095,
                    'origin_percentage' => 75,
                    'category' => 'Food & Beverages',
                    'price' => '₹500'
                ]
            ],
            'manufacturers' => [
                [
                    'id' => 1,
                    'name' => 'Silk Weavers Co.',
                    'latitude' => 28.6139,
                    'longitude' => 77.2090,
                    'products_count' => 25
                ],
                [
                    'id' => 2,
                    'name' => 'Spice Masters',
                    'latitude' => 28.6129,
                    'longitude' => 77.2095,
                    'products_count' => 45
                ]
            ]
        ];

        return response()->json($mapData);
    }
}