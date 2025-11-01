<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Management Dashboard</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-[#0f0f0f] text-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-black p-6 hidden md:block">
            <div class="mb-10">
                <img src="{{ asset('images/logo.png') }}" alt="TJS Fitness Logo" class="w-25 h-auto">
            </div>
            <nav class="space-y-4">
                <a href="/" class="block py-2 px-3 rounded hover:bg-gray-800">Home</a>
                <a href="{{ route('dashboard.analytics') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-800">Analytics</a>
                <a href="#" class="block py-2 px-3 rounded hover:bg-gray-800">Trainer</a>
                <a href="{{ url('payments') }}" class="block py-2 px-3 rounded hover:bg-gray-800">Membership</a>
                <a href="{{ url('expenses') }}" class="block py-2 px-3 rounded hover:bg-gray-800">Expenses</a>
            </nav>
        </aside>



        <!-- Main content -->
        <main class="flex-1 p-6">
            <header class="flex justify-between items-center mb-8">
                {{-- <h2 class="text-2xl font-semibold">Manage your <span class="text-green-400">Fitness</span> business</h2> --}}
                <div class="flex items-center space-x-4">
                    {{-- <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">+ New Member</button> --}}
                    {{-- <img src="https://i.pravatar.cc/40" class="rounded-full w-10 h-10 border-2 border-green-400" alt="User"> --}}
                </div>
            </header>
            <section>
                @yield('content')
            </section>
        </main>
    </div>
</body>

</html>
