@php
    $links = [
        ['label' => 'Activities', 'route' => 'home', 'active' => request()->routeIs('home', 'tfa.show')],
        ['label' => 'About', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Customers', 'route' => 'customers.index', 'active' => request()->routeIs('customers.*')],
        ['label' => 'Users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')],
    ];
@endphp
<div class="contents" x-data="{ open: false }" @keydown.escape.window="open = false" x-effect="document.body.classList.toggle('overflow-hidden', open)">
    <header class="nav">
        <div class="wrap flex h-[52px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[17px] font-semibold tracking-[-.02em] text-ink no-underline hover:no-underline" aria-label="IT0049 POS home">
                <x-application-logo />
                <span>IT0049 POS</span>
            </a>

            <nav class="hidden items-center gap-7 md:flex" aria-label="Main">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}" @class(['nav-link', 'is-active' => $link['active']]) @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
                <a href="{{ route('customers.create') }}" class="btn btn-sm">New customer</a>
            </nav>

            <button type="button" class="relative -mr-2.5 h-11 w-11 rounded-xl text-ink md:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" :aria-label="open ? 'Close menu' : 'Open menu'">
                <span class="absolute left-[13px] h-[1.5px] w-[18px] rounded bg-current transition-all duration-500 ease-apple" :class="open ? 'top-[21.5px] rotate-45' : 'top-[18px]'"></span>
                <span class="absolute left-[13px] h-[1.5px] w-[18px] rounded bg-current transition-all duration-500 ease-apple" :class="open ? 'top-[21.5px] -rotate-45' : 'top-[25px]'"></span>
            </button>
        </div>
    </header>

    {{-- Phone menu: full-screen sheet with links that slide in --}}
    <div id="mobile-menu" x-cloak x-show="open" x-transition.opacity.duration.300ms
         class="fixed inset-x-0 bottom-0 top-[52px] z-40 overflow-y-auto bg-paper px-4 pb-12 pt-5 md:hidden">
        <p class="mb-1.5 text-xs text-graphite">Menu</p>
        @foreach ($links as $i => $link)
            <a href="{{ route($link['route']) }}" class="block py-1.5 font-display text-[26px] font-semibold tracking-[-.025em] text-ink no-underline transition duration-500 ease-apple"
               x-bind:style="open ? 'opacity:1;transform:none;transition-delay:{{ 60 + $i * 40 }}ms' : 'opacity:0;transform:translateY(-10px)'">{{ $link['label'] }}</a>
        @endforeach
        <div class="mt-7">
            <p class="mb-1.5 text-xs text-graphite">Add a record</p>
            <a href="{{ route('customers.create') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">New customer</a>
            <a href="{{ route('users.create') }}" class="block py-1.5 text-[19px] font-medium text-ink no-underline">New user</a>
        </div>
    </div>
</div>
