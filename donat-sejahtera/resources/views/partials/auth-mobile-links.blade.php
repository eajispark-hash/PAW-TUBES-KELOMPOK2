<div class="pt-2 border-t border-sejahtera/15 flex flex-wrap items-center gap-2">
    @guest
        <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full border border-sejahtera text-sejahtera text-xs font-semibold">Login</a>
        <a href="{{ route('signup') }}" class="px-4 py-1.5 rounded-full bg-sejahtera text-white text-xs font-semibold">Sign Up</a>
    @else
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera text-xs font-sans font-bold">Page Admin</a>
        @elseif (auth()->user()->role === 'owner')
            <a href="{{ route('owner.dashboard') }}" class="px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera text-xs font-sans font-bold">Page Owner</a>
        @else
            <span class="text-xs font-sans font-bold text-sejahtera">{{ auth()->user()->name }}</span>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="px-3 py-1 rounded-full border border-red-700/40 text-red-700 text-xs font-semibold">Logout</button>
        </form>
    @endguest
</div>
