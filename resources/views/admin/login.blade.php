@extends('layouts.app')

@section('title', 'Admin Login - Made in India')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-green-50 flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <!-- Logo and Title -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-flag text-3xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-slate-800 mb-2">Admin Login</h1>
            <p class="text-slate-600">Access Made in India Admin Panel</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-slate-200">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="/admin/login" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-slate-400"></i>Email Address
                    </label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-300"
                           placeholder="Enter your email">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        <i class="fas fa-lock mr-2 text-slate-400"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-300 pr-12"
                               placeholder="Enter your password">
                        <button type="button" onclick="togglePassword()" 
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-orange-600 to-green-600 hover:from-orange-700 hover:to-green-700 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login to Admin Panel
                </button>
            </form>
        </div>

        <!-- Demo Credentials -->
        <div class="mt-8 bg-gradient-to-r from-slate-50 to-slate-100 rounded-2xl p-6 border border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 text-center">
                <i class="fas fa-key mr-2 text-orange-500"></i>Demo Admin Credentials
            </h3>
            
            <div class="space-y-3">
                <div class="bg-white rounded-lg p-4 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-slate-800">Super Admin</p>
                            <p class="text-sm text-slate-600">Full system access</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-mono text-orange-600">admin@madeindia.com</p>
                            <p class="text-sm font-mono text-green-600">admin123</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-4 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-slate-800">Platform Manager</p>
                            <p class="text-sm text-slate-600">Content management</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-mono text-orange-600">manager@madeindia.com</p>
                            <p class="text-sm font-mono text-green-600">manager123</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-4 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-slate-800">Content Supervisor</p>
                            <p class="text-sm text-slate-600">Review and approve</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-mono text-orange-600">supervisor@madeindia.com</p>
                            <p class="text-sm font-mono text-green-600">supervisor123</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-center">
                <p class="text-xs text-slate-500">Click on any credential set to auto-fill the form</p>
            </div>
        </div>

        <!-- Back to Website -->
        <div class="text-center mt-6">
            <a href="/" class="inline-flex items-center text-slate-600 hover:text-slate-800 transition-colors duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Back to Website
            </a>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Auto-fill credentials when clicked
$(document).ready(function() {
    $('.bg-white.rounded-lg.p-4').click(function() {
        const email = $(this).find('.text-orange-600').text();
        const password = $(this).find('.text-green-600').text();
        
        $('#email').val(email);
        $('#password').val(password);
        
        // Visual feedback
        $(this).addClass('ring-2 ring-orange-500');
        setTimeout(() => {
            $(this).removeClass('ring-2 ring-orange-500');
        }, 500);
    });
});
</script>
@endsection