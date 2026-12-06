@php
    $navigation = [
        ['route' => 'dashboard', 'label' => 'Bulan ini', 'icon' => 'home', 'pattern' => 'dashboard'],
        ['route' => 'transactions.index', 'label' => 'Transaksi', 'icon' => 'receipt', 'pattern' => 'transactions.*'],
        ['route' => 'reports.index', 'label' => 'Laporan', 'icon' => 'chart', 'pattern' => 'reports.*'],
        ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => 'tags', 'pattern' => 'categories.*'],
    ];
@endphp

<header class="sticky top-0 z-30 border-b border-line bg-surface/95 backdrop-blur">
    <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-8">
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2.5 rounded-[12px]">
                <span class="grid h-9 w-9 place-items-center rounded-[12px] bg-primary-soft font-display text-base font-semibold text-[#5F4D96]">M</span>
                <span class="font-display text-lg font-semibold tracking-tight text-ink">Moneyflow</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                @foreach($navigation as $item)
                    @php($isActive = request()->routeIs($item['pattern']))
                    <a href="{{ route($item['route']) }}" @if($isActive) aria-current="page" @endif class="nav-pill {{ $isActive ? 'nav-pill-active' : 'nav-pill-idle' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>

        <div class="flex shrink-0 items-center gap-3">
            <span class="hidden text-sm font-semibold text-ink-muted lg:block">{{ Auth::user()->name }}</span>
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="grid h-10 w-10 place-items-center rounded-[12px] bg-primary-soft font-display text-sm font-semibold text-[#5F4D96] transition hover:bg-lavender focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2" aria-label="Buka menu pengguna">
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </button>
                </x-slot>
                <x-slot name="content">
                    <div class="border-b border-line px-4 py-3 lg:hidden">
                        <p class="truncate font-display text-sm font-semibold text-ink">{{ Auth::user()->name }}</p>
                        <p class="mt-0.5 truncate text-xs text-ink-muted">{{ Auth::user()->email }}</p>
                    </div>
                    <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2.5"><x-icon name="user" class="h-4 w-4" /> Profil</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2 text-start text-sm leading-5 text-ink transition hover:bg-surface-muted focus:bg-surface-muted focus:outline-none">
                            <x-icon name="logout" class="h-4 w-4" /> Keluar
                        </button>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</header>

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 shadow-[0_-12px_40px_-24px_rgba(72,68,81,0.45)] backdrop-blur md:hidden" aria-label="Navigasi utama">
    <div class="mx-auto grid max-w-md grid-cols-4 gap-1 px-2 pb-[calc(env(safe-area-inset-bottom)+0.35rem)] pt-1.5">
        @foreach($navigation as $item)
            @php($isActive = request()->routeIs($item['pattern']))
            <a href="{{ route($item['route']) }}" @if($isActive) aria-current="page" @endif class="flex min-h-[52px] flex-col items-center justify-center gap-1 rounded-[14px] text-[11px] transition">
                <span class="grid h-8 w-12 place-items-center rounded-full transition {{ $isActive ? 'bg-primary-soft text-[#5F4D96]' : 'text-ink-muted' }}">
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                </span>
                <span class="{{ $isActive ? 'font-semibold text-[#5F4D96]' : 'font-medium text-ink-muted' }}">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
