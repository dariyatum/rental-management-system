<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Home Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --forest-deep: #1B2B2B; --moss-green: #6B7B5E; --clay-warm: #BBA58F;
            --linen: #F7F3EE; --sage-light: #E8F0E5; --terracotta: #C47A5A;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F0F4EF; color: var(--forest-deep); }
        .sidebar { background: linear-gradient(180deg, var(--forest-deep) 0%, #2A3D3D 100%); }
        .sidebar-item.active { background: rgba(255, 255, 255, 0.1); color: #FFFFFF; box-shadow: inset 4px 0 0 0 var(--clay-warm); }
        .data-table-container { background: white; border-radius: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); overflow: hidden; }
        .badge-available { background: #E8F5E9; color: #2E7D32; padding: 0.4rem 0.8rem; border-radius: 12px; font-size: 0.75rem; font-weight: 700; }
        .btn-main { background: var(--forest-deep); color: white; padding: 0.8rem 1.5rem; border-radius: 14px; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem; }
    </style>
</head>
<body>
    <div class="min-h-screen flex">
        @include('components.sidebar')

        <main class="lg:ml-64 flex-1 p-4 md:p-10">
            @yield('content')
        </main>
    </div>
</body>
</html>