<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dental Clinic Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 text-white">
            <div class="p-4">
                <h1 class="text-2xl font-bold"><i class="fas fa-tooth mr-2"></i>Dental Clinic</h1>
            </div>
            <nav class="mt-8">
                <a href="{{ route('dashboard') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="{{ route('patients.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('patients.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-users mr-3"></i>Patients
                </a>
                <a href="{{ route('appointments.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('appointments.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-calendar-alt mr-3"></i>Appointments
                </a>
                <a href="{{ route('calendar') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('calendar') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-calendar mr-3"></i>Calendar
                </a>
                
                <!-- Phase 2 Modules -->
                <div class="px-4 py-2 text-sm text-blue-200 font-semibold mt-6 border-t border-blue-700">
                    DENTAL MODULES
                </div>
                
                <!-- Treatments -->
                <a href="{{ route('treatments.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('treatments.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-stethoscope mr-3"></i>Treatments
                </a>
                
                <!-- Patient Records -->
                <a href="{{ route('patient-records.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('patient-records.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-file-medical mr-3"></i>Patient Records
                </a>
                
                <!-- Billing -->
                <a href="{{ route('invoices.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('invoices.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-receipt mr-3"></i>Billing & Invoices
                </a>
                
                <!-- Queue Management -->
                <a href="{{ route('queue.index') }}" class="block py-3 px-4 hover:bg-blue-700 {{ request()->routeIs('queue.*') ? 'bg-blue-700' : '' }}">
                    <i class="fas fa-list-ol mr-3"></i>Queue Management
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="flex justify-between items-center px-6 py-4">
                    <div>
                        <h2 class="text-xl font-semibold">@yield('title', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700"><i class="fas fa-user-circle mr-2"></i>{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-sign-out-alt mr-1"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>