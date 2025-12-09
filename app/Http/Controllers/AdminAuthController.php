<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    // Static admin credentials
    private $adminCredentials = [
        [
            'email' => 'admin@madeindia.com',
            'password' => 'admin123',
            'name' => 'Super Admin',
            'role' => 'admin'
        ],
        [
            'email' => 'manager@madeindia.com',
            'password' => 'manager123',
            'name' => 'Platform Manager',
            'role' => 'manager'
        ],
        [
            'email' => 'supervisor@madeindia.com',
            'password' => 'supervisor123',
            'name' => 'Content Supervisor',
            'role' => 'supervisor'
        ]
    ];

    public function showLogin()
    {
        // Check if already logged in
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Check against static credentials
        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                // Create admin session
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $admin
                ]);

                return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
            }
        }

        return redirect()->route('admin.login')->with('error', 'Invalid credentials!');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }
}