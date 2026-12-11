<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col lg:flex-row">

    @include('pengguna.partials.sidebar')

    <main class="flex-1 p-5 md:p-8 space-y-6 max-w-6xl w-full mx-auto">
        <div id="toast-banner" class="hidden bg-[#0A3323] text-[#F7F4D5] px-4 py-3 rounded-xl text-sm">
            <span id="toast-message"></span>
        </div>

        @if (session('success'))
            <p class="bg-green-100 text-green-800 px-4 py-3 rounded-xl text-sm">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <p class="bg-red-100 text-red-700 px-4 py-3 rounded-xl text-sm">{{ $errors->first() }}</p>
        @endif

        @yield('content')
    </main>

    <script>
        function showToast(msg) {
            document.getElementById('toast-message').textContent = msg;
            document.getElementById('toast-banner').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function handleReport(event, message) {
            event.preventDefault();
            event.target.reset();
            showToast(message);
        }
    </script>
    @stack('scripts')
</body>
</html>