<nav class="bg-gray-800 shadow-md px-6 py-3">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div class="space-x-4">
            <a href="{{ route('computers.index') }}" class="text-gray-200 hover:text-white transition duration-200 font-semibold">Komputer</a>
            <a href="{{ route('usages.index') }}" class="text-gray-200 hover:text-white transition duration-200 font-semibold">Penggunaan</a>
        </div>

        <div class="space-x-4">
            @auth
                <span class="text-gray-300">Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 font-semibold transition duration-200">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-semibold transition duration-200">Login</a>
            @endguest
        </div>
    </div>
</nav>
