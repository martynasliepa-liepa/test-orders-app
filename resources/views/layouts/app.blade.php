<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Užsakymų Sistema</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    
    <nav class="bg-white shadow mb-6">
        <div class="container mx-auto px-4 py-4">
            <span class="font-bold text-lg text-gray-800">Admin Panelė</span>
        </div>
    </nav>

    <main>
        @yield('content') {{-- Čia bus įterpiamas tavo paketo index.blade.php turinys --}}
    </main>

</body>
</html>