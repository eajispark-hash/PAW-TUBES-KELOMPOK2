<header class="bg-cream/95 backdrop-blur-sm sticky top-0 z-50 border-b border-sejahtera/15">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 flex items-center justify-between">
        <div class="flex items-center gap-6 md:gap-12">
            <a href="{{ route('home') }}" class="shrink-0">
                <img src="{{ asset('assets/images/logo-sejahtera.png') }}" alt="Sejahtera Doughnut Logo" class="h-10 w-auto object-contain">
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm md:text-base font-bold text-sejahtera">
                <a href="{{ route('home') }}" class="hover:opacity-75 transition">Home</a>
                <a href="{{ route('menu') }}" class="hover:opacity-75 transition">Menu</a>
                <span class="underline underline-offset-4 decoration-2">{{ $pageTitle }}</span>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs md:text-sm font-sans font-bold px-3.5 py-1.5 rounded-full bg-sejahtera/10 text-sejahtera">
                {{ auth()->user()->name }} ({{ $roleLabel }})
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="text-xs md:text-sm px-4 py-1.5 rounded-full border border-red-700/40 text-red-700 hover:bg-red-700 hover:text-white font-semibold transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>
