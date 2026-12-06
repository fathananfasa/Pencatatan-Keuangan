<div class="hidden border-b border-slate-200/80 bg-white/90 shadow-[0_1px_0_rgba(15,118,110,0.04)] backdrop-blur md:block">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[4.5rem] items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-teal-700 text-lg font-bold text-white shadow-lg shadow-teal-900/15 transition group-hover:-rotate-3">M</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">Moneyflow</span>
                </a>
                <div class="flex items-center gap-1">
                    @foreach([
                        ['route' => 'dashboard', 'label' => 'Bulan ini'],
                        ['route' => 'transactions.index', 'label' => 'Transaksi'],
                        ['route' => 'reports.index', 'label' => 'Laporan'],
                        ['route' => 'categories.index', 'label' => 'Kategori'],
                    ] as $item)
                        <a href="{{ route($item['route']) }}" class="rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs($item['route']) || ($item['route'] !== 'dashboard' && request()->routeIs(str_replace('.index', '.*', $item['route']))) ? 'bg-teal-50 text-teal-800' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden text-sm text-slate-500 lg:block">{{ Auth::user()->name }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger"><button class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-sm font-bold text-teal-800 transition hover:bg-teal-100 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2" aria-label="Buka menu pengguna">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</button></x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="block w-full px-4 py-2 text-start text-sm leading-5 text-slate-700 transition hover:bg-slate-100 focus:bg-slate-100 focus:outline-none">Keluar</button></form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</div>

<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur md:hidden" aria-label="Navigasi utama">
    @foreach([
        ['route' => 'dashboard', 'label' => 'Bulan ini', 'icon' => '⌂', 'pattern' => 'dashboard'],
        ['route' => 'transactions.index', 'label' => 'Transaksi', 'icon' => '＋', 'pattern' => 'transactions.*'],
        ['route' => 'reports.index', 'label' => 'Laporan', 'icon' => '◔', 'pattern' => 'reports.*'],
        ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => '≡', 'pattern' => 'categories.*'],
        ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '◯', 'pattern' => 'profile.*'],
    ] as $item)
        <a href="{{ route($item['route']) }}" class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs($item['pattern']) ? 'text-teal-700' : 'text-slate-400 hover:text-teal-600' }}"><span class="text-xl leading-none" aria-hidden="true">{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span></a>
    @endforeach
</nav>
