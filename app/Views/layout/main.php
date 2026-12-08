<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Admin - STAI DDI Majene') ?></title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js (Dropdown/Toggle Sidebar) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        kampus: {
                            navy: '#0f172a',
                            sidebar: '#064e3b', // Hijau tua DDI untuk sidebar (atau '#0f172a' jika ingin tetap gelap netral)
                            sidebarHover: '#065f46', // Hover hijau DDI (atau '#1e293b' jika sidebar gelap netral)
                            primary: '#047857', // Emerald 700
                            light: '#10b981', // Emerald 500
                            gold: '#f59e0b', // Aksen emas
                            red: '#dc2626'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-slate-100 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Include Sidebar -->
        <?= $this->include('layout/sidebar') ?>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Include Header -->
            <?= $this->include('layout/header') ?>

            <!-- Main Content Area -->
            <main class="flex-1 p-6 md:p-8">
                <?= $this->renderSection('content') ?>
            </main>

            <!-- Include Footer -->
            <?= $this->include('layout/footer') ?>
        </div>
    </div>

</body>

</html>