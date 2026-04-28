<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Jinlong Rental' }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'forest-deep': '#20363B',
                        'sidebar-dark': '#14272C',
                        'sidebar-green': '#1C2F2F',
                        'moss-green': '#7A9A63',
                        'sage-light': '#DDE5D8',
                        'bg-soft': '#F3F4F5',
                        'border-soft': '#E5E7EB',
                        'text-dark': '#1F2937',
                        'text-muted': '#6B7280',
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            .nav-item {
                @apply flex items-center gap-4 px-6 py-3 text-gray-400 transition-all duration-200 hover:text-white;
            }
            .nav-item-active {
                @apply bg-sidebar-green text-white rounded-l-full ml-4 shadow-sm;
            }
            .content-card {
                @apply bg-white rounded-[32px] border border-border-soft shadow-sm p-8;
            }
            .stat-card {
                @apply bg-white rounded-2xl p-6 flex flex-col justify-between;
            }
        }
    </style>
</head>
<body class="bg-bg-soft text-text-dark font-sans flex min-h-screen">

    <aside class="w-72 bg-sidebar-dark text-white flex flex-col py-8 sticky top-0 h-screen">
        <div class="px-8 mb-12">
            <h2 class="text-xs font-bold uppercase tracking-widest leading-tight">
                Rental Home<br>Management
            </h2>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="{{ route('tenantdashboard') }}" 
               class="nav-item {{ request()->routeIs('tenantdashboard') ? 'nav-item-active' : '' }}">
                <i class="fa-solid fa-table-columns w-5"></i>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a href="{{ route('properties') }}" 
               class="nav-item {{ request()->routeIs('properties') ? 'nav-item-active' : '' }}">
                <i class="fa-solid fa-building w-5"></i>
                <span class="text-sm font-medium">Properties</span>
            </a>

            <a href="{{ route('lease') }}" 
               class="nav-item {{ request()->routeIs('lease') ? 'nav-item-active' : '' }}">
                <i class="fa-solid fa-file-lines w-5"></i>
                <span class="text-sm font-medium">Leases</span>
            </a>

            <a href="{{ route('paymenthistory') }}" 
               class="nav-item {{ request()->routeIs('paymenthistory') ? 'nav-item-active' : '' }}">
                <i class="fa-solid fa-wallet w-5"></i>
                <span class="text-sm font-medium">Payments</span>
            </a>

            <a href="{{ route('maintenance') }}" 
               class="nav-item {{ request()->routeIs('maintenance') ? 'nav-item-active' : '' }}">
                <i class="fa-solid fa-wrench w-5"></i>
                <span class="text-sm font-medium">Maintenance</span>
            </a>
        </nav>

        <div class="px-8 mt-auto opacity-40">
            <i class="fa-brands fa-linux text-3xl"></i>
        </div>
    </aside>

    <main class="flex-1 p-12 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>