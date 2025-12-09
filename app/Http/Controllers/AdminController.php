<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // Simple session check
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
    }

    public function dashboard()
    {
        $data = [
            'stats' => [
                'total_products' => 2847,
                'total_orders' => 1523,
                'total_customers' => 8956,
                'monthly_revenue' => 145670,
                'pending_orders' => 23,
                'low_stock_items' => 15,
                'new_customers' => 89,
                'conversion_rate' => 3.2
            ],
            'recent_orders' => [
                ['id' => '#ORD-001', 'customer' => 'John Smith', 'amount' => '$299.99', 'status' => 'Pending', 'date' => '2024-01-15'],
                ['id' => '#ORD-002', 'customer' => 'Sarah Johnson', 'amount' => '$156.50', 'status' => 'Shipped', 'date' => '2024-01-15'],
                ['id' => '#ORD-003', 'customer' => 'Mike Wilson', 'amount' => '$89.99', 'status' => 'Delivered', 'date' => '2024-01-14'],
                ['id' => '#ORD-004', 'customer' => 'Emma Davis', 'amount' => '$445.00', 'status' => 'Processing', 'date' => '2024-01-14'],
                ['id' => '#ORD-005', 'customer' => 'Chris Brown', 'amount' => '$67.25', 'status' => 'Shipped', 'date' => '2024-01-13']
            ],
            'top_products' => [
                ['name' => 'Wireless Headphones Pro', 'sales' => 234, 'revenue' => '$23,400', 'category' => 'Electronics'],
                ['name' => 'Smart Fitness Watch', 'sales' => 189, 'revenue' => '$18,900', 'category' => 'Wearables'],
                ['name' => 'Premium Coffee Maker', 'sales' => 156, 'revenue' => '$15,600', 'category' => 'Appliances'],
                ['name' => 'Ergonomic Office Chair', 'sales' => 98, 'revenue' => '$19,600', 'category' => 'Furniture'],
                ['name' => 'Bluetooth Speaker', 'sales' => 87, 'revenue' => '$8,700', 'category' => 'Electronics']
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function products()
    {
        $data = [
            'stats' => [
                'total_products' => 2847,
                'active_products' => 2634,
                'out_of_stock' => 45,
                'low_stock' => 168,
                'draft_products' => 23,
                'categories' => 45,
                'avg_price' => 89.99,
                'total_value' => 256890
            ],
            'products' => [
                [
                    'id' => 'PRD-001',
                    'name' => 'Wireless Bluetooth Headphones Pro Max',
                    'sku' => 'WBH-PM-001',
                    'category' => 'Electronics',
                    'manufacturer' => 'TechSound Inc.',
                    'price' => 299.99,
                    'stock' => 156,
                    'status' => 'Active',
                    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2024-01-10',
                    'sales' => 234
                ],
                [
                    'id' => 'PRD-002',
                    'name' => 'Smart Fitness Tracking Watch',
                    'sku' => 'SFW-TR-002',
                    'category' => 'Wearables',
                    'manufacturer' => 'FitTech Solutions',
                    'price' => 199.99,
                    'stock' => 89,
                    'status' => 'Active',
                    'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2024-01-08',
                    'sales' => 189
                ],
                [
                    'id' => 'PRD-003',
                    'name' => 'Premium Espresso Coffee Maker',
                    'sku' => 'ECM-PR-003',
                    'category' => 'Kitchen Appliances',
                    'manufacturer' => 'BrewMaster Corp',
                    'price' => 449.99,
                    'stock' => 23,
                    'status' => 'Low Stock',
                    'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2024-01-05',
                    'sales' => 156
                ],
                [
                    'id' => 'PRD-004',
                    'name' => 'Ergonomic Gaming Office Chair',
                    'sku' => 'EOC-GM-004',
                    'category' => 'Furniture',
                    'manufacturer' => 'ComfortSeating Ltd',
                    'price' => 329.99,
                    'stock' => 67,
                    'status' => 'Active',
                    'image' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2024-01-03',
                    'sales' => 98
                ],
                [
                    'id' => 'PRD-005',
                    'name' => 'Portable Bluetooth Speaker',
                    'sku' => 'PBS-PT-005',
                    'category' => 'Electronics',
                    'manufacturer' => 'SoundWave Technologies',
                    'price' => 79.99,
                    'stock' => 234,
                    'status' => 'Active',
                    'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2023-12-28',
                    'sales' => 87
                ],
                [
                    'id' => 'PRD-006',
                    'name' => '4K Ultra HD Smart TV 55"',
                    'sku' => 'UHD-TV-006',
                    'category' => 'Electronics',
                    'manufacturer' => 'VisionTech Display',
                    'price' => 899.99,
                    'stock' => 12,
                    'status' => 'Low Stock',
                    'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2023-12-25',
                    'sales' => 45
                ],
                [
                    'id' => 'PRD-007',
                    'name' => 'Wireless Charging Pad Pro',
                    'sku' => 'WCP-PR-007',
                    'category' => 'Accessories',
                    'manufacturer' => 'ChargeTech Solutions',
                    'price' => 49.99,
                    'stock' => 0,
                    'status' => 'Out of Stock',
                    'image' => 'https://images.unsplash.com/photo-1609592917004-6c7d3d49a2c1?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2023-12-20',
                    'sales' => 67
                ],
                [
                    'id' => 'PRD-008',
                    'name' => 'Professional DSLR Camera Kit',
                    'sku' => 'PDC-KT-008',
                    'category' => 'Photography',
                    'manufacturer' => 'PhotoPro Equipment',
                    'price' => 1299.99,
                    'stock' => 8,
                    'status' => 'Low Stock',
                    'image' => 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=100&h=100&fit=crop&crop=center',
                    'created_at' => '2023-12-15',
                    'sales' => 23
                ]
            ],
            'categories' => [
                'Electronics' => 1245,
                'Wearables' => 234,
                'Kitchen Appliances' => 456,
                'Furniture' => 189,
                'Accessories' => 567,
                'Photography' => 89,
                'Sports & Fitness' => 234,
                'Home & Garden' => 345
            ]
        ];

        return view('admin.products', compact('data'));
    }

    public function mapView()
    {
        $data = [
            'stats' => [
                'total_locations' => 156,
                'active_stores' => 89,
                'warehouses' => 12,
                'distribution_centers' => 8,
                'coverage_areas' => 45,
                'avg_delivery_time' => 2.3,
                'shipping_zones' => 23,
                'partner_locations' => 67
            ],
            'locations' => [
                [
                    'id' => 'LOC-001',
                    'name' => 'Downtown Flagship Store',
                    'type' => 'Retail Store',
                    'address' => '123 Main Street, Downtown, NY 10001',
                    'lat' => 40.7128,
                    'lng' => -74.0060,
                    'status' => 'Active',
                    'manager' => 'Sarah Johnson',
                    'phone' => '+1 (555) 123-4567',
                    'inventory_count' => 2345,
                    'monthly_sales' => 89560,
                    'rating' => 4.8
                ],
                [
                    'id' => 'LOC-002',
                    'name' => 'West Side Distribution Center',
                    'type' => 'Warehouse',
                    'address' => '456 Industrial Blvd, West Side, NY 10002',
                    'lat' => 40.7589,
                    'lng' => -73.9851,
                    'status' => 'Active',
                    'manager' => 'Mike Wilson',
                    'phone' => '+1 (555) 234-5678',
                    'inventory_count' => 15678,
                    'monthly_sales' => 234890,
                    'rating' => 4.6
                ],
                [
                    'id' => 'LOC-003',
                    'name' => 'Brooklyn Retail Outlet',
                    'type' => 'Retail Store',
                    'address' => '789 Brooklyn Ave, Brooklyn, NY 11201',
                    'lat' => 40.6892,
                    'lng' => -73.9442,
                    'status' => 'Active',
                    'manager' => 'Emma Davis',
                    'phone' => '+1 (555) 345-6789',
                    'inventory_count' => 1567,
                    'monthly_sales' => 45670,
                    'rating' => 4.7
                ],
                [
                    'id' => 'LOC-004',
                    'name' => 'Queens Processing Hub',
                    'type' => 'Distribution Center',
                    'address' => '321 Queens Plaza, Queens, NY 11101',
                    'lat' => 40.7505,
                    'lng' => -73.9351,
                    'status' => 'Active',
                    'manager' => 'Chris Brown',
                    'phone' => '+1 (555) 456-7890',
                    'inventory_count' => 8934,
                    'monthly_sales' => 156780,
                    'rating' => 4.5
                ],
                [
                    'id' => 'LOC-005',
                    'name' => 'Manhattan Express Store',
                    'type' => 'Retail Store',
                    'address' => '654 Fifth Avenue, Manhattan, NY 10022',
                    'lat' => 40.7614,
                    'lng' => -73.9776,
                    'status' => 'Active',
                    'manager' => 'Lisa Anderson',
                    'phone' => '+1 (555) 567-8901',
                    'inventory_count' => 987,
                    'monthly_sales' => 67890,
                    'rating' => 4.9
                ]
            ],
            'shipping_zones' => [
                [
                    'zone' => 'Zone A - Manhattan',
                    'delivery_time' => '1-2 hours',
                    'coverage' => '100%',
                    'cost' => '$5.99',
                    'locations' => 23
                ],
                [
                    'zone' => 'Zone B - Brooklyn/Queens',
                    'delivery_time' => '2-4 hours',
                    'coverage' => '95%',
                    'cost' => '$7.99',
                    'locations' => 45
                ],
                [
                    'zone' => 'Zone C - Outer Boroughs',
                    'delivery_time' => '4-8 hours',
                    'coverage' => '85%',
                    'cost' => '$9.99',
                    'locations' => 67
                ],
                [
                    'zone' => 'Zone D - Tri-State Area',
                    'delivery_time' => '1-2 days',
                    'coverage' => '75%',
                    'cost' => '$12.99',
                    'locations' => 89
                ]
            ]
        ];

        return view('admin.map-view', compact('data'));
    }

    public function manufacturers()
    {
        $data = [
            'stats' => [
                'total_manufacturers' => 89,
                'active_partnerships' => 67,
                'pending_applications' => 12,
                'top_performers' => 15,
                'avg_rating' => 4.3,
                'total_products' => 2847,
                'monthly_orders' => 1234,
                'revenue_share' => 892450
            ],
            'manufacturers' => [
                [
                    'id' => 'MFG-001',
                    'name' => 'TechSound Inc.',
                    'contact_person' => 'David Johnson',
                    'email' => 'david@techsound.com',
                    'phone' => '+1 (555) 123-4567',
                    'address' => '123 Tech Park, Silicon Valley, CA 94088',
                    'country' => 'United States',
                    'established' => '2015',
                    'categories' => ['Electronics', 'Audio Equipment'],
                    'products_count' => 234,
                    'rating' => 4.8,
                    'status' => 'Active',
                    'monthly_revenue' => 89560,
                    'total_orders' => 1567,
                    'partnership_since' => '2020-03-15',
                    'logo' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-002',
                    'name' => 'FitTech Solutions',
                    'contact_person' => 'Sarah Miller',
                    'email' => 'sarah@fittech.com',
                    'phone' => '+1 (555) 234-5678',
                    'address' => '456 Innovation Drive, Austin, TX 78701',
                    'country' => 'United States',
                    'established' => '2018',
                    'categories' => ['Wearables', 'Fitness Equipment'],
                    'products_count' => 156,
                    'rating' => 4.6,
                    'status' => 'Active',
                    'monthly_revenue' => 67890,
                    'total_orders' => 987,
                    'partnership_since' => '2021-06-22',
                    'logo' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-003',
                    'name' => 'BrewMaster Corp',
                    'contact_person' => 'Michael Chen',
                    'email' => 'michael@brewmaster.com',
                    'phone' => '+1 (555) 345-6789',
                    'address' => '789 Coffee Lane, Seattle, WA 98101',
                    'country' => 'United States',
                    'established' => '2012',
                    'categories' => ['Kitchen Appliances', 'Coffee Equipment'],
                    'products_count' => 89,
                    'rating' => 4.9,
                    'status' => 'Active',
                    'monthly_revenue' => 123450,
                    'total_orders' => 567,
                    'partnership_since' => '2019-11-08',
                    'logo' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-004',
                    'name' => 'ComfortSeating Ltd',
                    'contact_person' => 'Emma Rodriguez',
                    'email' => 'emma@comfortseating.com',
                    'phone' => '+1 (555) 456-7890',
                    'address' => '321 Furniture Blvd, Grand Rapids, MI 49503',
                    'country' => 'United States',
                    'established' => '2008',
                    'categories' => ['Furniture', 'Office Equipment'],
                    'products_count' => 234,
                    'rating' => 4.5,
                    'status' => 'Active',
                    'monthly_revenue' => 98760,
                    'total_orders' => 789,
                    'partnership_since' => '2018-02-14',
                    'logo' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-005',
                    'name' => 'SoundWave Technologies',
                    'contact_person' => 'James Wilson',
                    'email' => 'james@soundwave.com',
                    'phone' => '+1 (555) 567-8901',
                    'address' => '654 Audio Street, Nashville, TN 37201',
                    'country' => 'United States',
                    'established' => '2016',
                    'categories' => ['Electronics', 'Audio Equipment'],
                    'products_count' => 167,
                    'rating' => 4.4,
                    'status' => 'Active',
                    'monthly_revenue' => 76540,
                    'total_orders' => 456,
                    'partnership_since' => '2020-09-30',
                    'logo' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-006',
                    'name' => 'VisionTech Display',
                    'contact_person' => 'Lisa Park',
                    'email' => 'lisa@visiontech.com',
                    'phone' => '+1 (555) 678-9012',
                    'address' => '987 Display Plaza, San Jose, CA 95113',
                    'country' => 'United States',
                    'established' => '2014',
                    'categories' => ['Electronics', 'Display Technology'],
                    'products_count' => 78,
                    'rating' => 4.7,
                    'status' => 'Active',
                    'monthly_revenue' => 145670,
                    'total_orders' => 234,
                    'partnership_since' => '2021-01-12',
                    'logo' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-007',
                    'name' => 'ChargeTech Solutions',
                    'contact_person' => 'Robert Kim',
                    'email' => 'robert@chargetech.com',
                    'phone' => '+1 (555) 789-0123',
                    'address' => '147 Power Avenue, Denver, CO 80202',
                    'country' => 'United States',
                    'established' => '2019',
                    'categories' => ['Accessories', 'Charging Solutions'],
                    'products_count' => 45,
                    'rating' => 4.2,
                    'status' => 'Active',
                    'monthly_revenue' => 34560,
                    'total_orders' => 345,
                    'partnership_since' => '2022-04-18',
                    'logo' => 'https://images.unsplash.com/photo-1609592917004-6c7d3d49a2c1?w=100&h=100&fit=crop&crop=center'
                ],
                [
                    'id' => 'MFG-008',
                    'name' => 'PhotoPro Equipment',
                    'contact_person' => 'Amanda Foster',
                    'email' => 'amanda@photopro.com',
                    'phone' => '+1 (555) 890-1234',
                    'address' => '258 Camera Court, Rochester, NY 14604',
                    'country' => 'United States',
                    'established' => '2010',
                    'categories' => ['Photography', 'Professional Equipment'],
                    'products_count' => 123,
                    'rating' => 4.8,
                    'status' => 'Active',
                    'monthly_revenue' => 87650,
                    'total_orders' => 189,
                    'partnership_since' => '2019-07-25',
                    'logo' => 'https://images.unsplash.com/photo-1606983340126-99ab4feaa64a?w=100&h=100&fit=crop&crop=center'
                ]
            ],
            'performance_metrics' => [
                'top_revenue' => [
                    ['name' => 'VisionTech Display', 'revenue' => 145670],
                    ['name' => 'BrewMaster Corp', 'revenue' => 123450],
                    ['name' => 'ComfortSeating Ltd', 'revenue' => 98760],
                    ['name' => 'TechSound Inc.', 'revenue' => 89560],
                    ['name' => 'PhotoPro Equipment', 'revenue' => 87650]
                ],
                'top_orders' => [
                    ['name' => 'TechSound Inc.', 'orders' => 1567],
                    ['name' => 'FitTech Solutions', 'orders' => 987],
                    ['name' => 'ComfortSeating Ltd', 'orders' => 789],
                    ['name' => 'BrewMaster Corp', 'orders' => 567],
                    ['name' => 'SoundWave Technologies', 'orders' => 456]
                ]
            ]
        ];

        return view('admin.manufacturers', compact('data'));
    }

    public function orders()
    {
        $data = [
            'stats' => [
                'total_orders' => 1523,
                'pending_orders' => 23,
                'processing_orders' => 67,
                'shipped_orders' => 189,
                'delivered_orders' => 1244,
                'cancelled_orders' => 45,
                'avg_order_value' => 156.78,
                'monthly_revenue' => 238950
            ],
            'orders' => [
                ['id' => '#ORD-001', 'customer' => 'John Smith', 'amount' => '$299.99', 'status' => 'Pending', 'date' => '2024-01-15'],
                ['id' => '#ORD-002', 'customer' => 'Sarah Johnson', 'amount' => '$156.50', 'status' => 'Shipped', 'date' => '2024-01-15'],
                ['id' => '#ORD-003', 'customer' => 'Mike Wilson', 'amount' => '$89.99', 'status' => 'Delivered', 'date' => '2024-01-14']
            ]
        ];

        return view('admin.orders', compact('data'));
    }

    public function customers()
    {
        return view('admin.customers');
    }

    public function inventory()
    {
        return view('admin.inventory');
    }

    public function categories()
    {
        return view('admin.categories');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function reports()
    {
        return view('admin.reports');
    }
}