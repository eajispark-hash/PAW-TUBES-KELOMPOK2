@php
    $isCompact = $compact ?? false;
    $btnText = $isCompact ? 'text-xs' : 'text-xs md:text-sm';
    $padBtn = $isCompact ? 'px-3.5 py-1.5' : 'px-4 py-1.5';
@endphp

@guest
    <div class="hidden sm:inline-flex items-center gap-1.5">
        <a href="{{ route('login') }}"
           class="{{ $btnText }} {{ $padBtn }} rounded-full border border-sejahtera text-sejahtera hover:bg-sejahtera hover:text-white font-semibold transition">
            Login
        </a>
        <a href="{{ route('signup') }}"
           class="{{ $btnText }} {{ $padBtn }} rounded-full bg-sejahtera hover:bg-sejahtera-dark text-white font-semibold transition shadow-sm">
            Sign Up
        </a>
    </div>
@else
    @php
        $user = auth()->user();
    @endphp
    <div class="hidden sm:inline-flex items-center gap-2">
        @if ($user->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="{{ $btnText }} px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold hover:bg-sejahtera hover:text-white transition">
                Page Admin
            </a>
        @elseif ($user->role === 'owner')
            <a href="{{ route('owner.dashboard') }}"
               class="{{ $btnText }} px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold hover:bg-sejahtera hover:text-white transition">
                Page Owner
            </a>
        @else
            <span class="{{ $btnText }} px-3 py-1 rounded-full bg-sejahtera/10 text-sejahtera font-sans font-bold">
                {{ $user->name }}
            </span>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit"
                    class="{{ $btnText }} px-3 py-1.5 rounded-full border border-red-700/40 text-red-700 hover:bg-red-700 hover:text-white font-semibold transition">
                Logout
            </button>
        </form>
    </div>
@endguest
