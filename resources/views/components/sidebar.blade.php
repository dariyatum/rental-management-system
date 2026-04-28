<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Management</title>
    </head>
<body class="bg-gray-100">

    <aside class="sidebar fixed inset-y-0 left-0 z-50 w-64 hidden lg:block bg-forest-deep">
        <div class="p-8">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-clay-warm rounded-xl flex items-center justify-center text-forest-deep shadow-lg">
                    <i class="fas fa-house-chimney-window text-xl"></i>
                </div>
                <h1 class="text-white font-bold leading-tight text-sm tracking-wide uppercase">
                    Rental Home<br/><span class="text-clay-warm">Management</span>
                </h1>
            </div>
            
            <nav class="space-y-2">
                @php
                    $navItems = [
                        ['path' => 'admin', 'icon' => 'grid-2', 'label' => 'Dashboard'],
                        ['path' => 'admin/properties', 'icon' => 'building', 'label' => 'Properties'],
                        ['path' => 'admin/units', 'icon' => 'door-closed', 'label' => 'Units'],
                        ['path' => 'admin/tenants', 'icon' => 'users', 'label' => 'Tenants'],
                        ['path' => 'admin/leases', 'icon' => 'file-contract', 'label' => 'Leases'],
                        ['path' => 'admin/payments', 'icon' => 'wallet', 'label' => 'Payments'],
                        ['path' => 'admin/maintenance', 'icon' => 'wrench', 'label' => 'Maintenance'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ url($item['path']) }}" 
                       class="flex items-center gap-4 px-4 py-3 rounded-xl font-medium transition-all 
                       {{ Request::is($item['path']) ? 'bg-white/10 text-white' : 'text-[#A9B7B7] hover:text-white' }}">
                        <i class="fas fa-{{ $item['icon'] }} w-5"></i>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>



</body>
</html>