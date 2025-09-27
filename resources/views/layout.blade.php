<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CPI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @include('partials.navbar')

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="w-full lg:w-3/4 mx-auto">
                @if (session('success'))
                    <div class="mb-4 p-4 text-sm text-green-800 bg-green-100 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-4 text-sm text-red-800 bg-red-100 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 text-sm text-red-800 bg-red-100 rounded-lg">
                        Data yang dimasukkan tidak valid. Silakan periksa kembali.
                    </div>
                @endif


                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')

    <footer class="mt-12 py-6 bg-gray-800 text-white text-center">
        <p>© 2023 CPI. All rights reserved.</p>
        <p class="mt-2 text-sm text-gray-400">Designed with Tailwind CSS</p>
    </footer>
</body>