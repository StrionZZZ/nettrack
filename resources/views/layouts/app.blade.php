<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <title>NetTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Dark mode setup -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#1E40AF', // biru tua
                        secondary: '#64748B',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-900 text-gray-100 min-h-screen">

    <!-- Navbar -->
    @include('layouts.navbar')

    <!-- Main Content -->
    <main class="py-10 px-4 md:px-8 max-w-5xl mx-auto">
        @yield('content')
    </main>

</body>
</html>
