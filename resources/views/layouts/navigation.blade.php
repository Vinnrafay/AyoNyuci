<aside class="hidden md:flex w-64 flex-col bg-white border-r border-slate-200 h-screen sticky top-0">
    <!-- Brand Header -->
    <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-100">
        <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm shadow-blue-500/10">
            <i class="fa-solid fa-shirt text-sm"></i>
        </div>
        <div>
            <h1 class="font-extrabold text-lg text-slate-900 tracking-tight">AyoNyuci</h1>
        </div>
    </div>

    <!-- Main Navigation Menu -->
    <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
        <!-- Dashboard Link -->
        <a href="{{ route('admin.dashboard') }}"
           class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-200 ease-out {{ 
               request()->routeIs('admin.dashboard') 
               ? 'bg-blue-600 text-white font-bold shadow-sm shadow-blue-500/10' 
               : 'text-slate-500 font-semibold hover:bg-slate-50 hover:text-slate-950 hover:translate-x-1' 
           }}">
            <i class="fa-solid fa-chart-line text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-650' }}"></i>
            Dashboard
        </a>

        <!-- Customers Link -->
        <a href="{{ route('admin.customers.index') }}"
           class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-200 ease-out {{ 
               request()->routeIs('admin.customers.*') 
               ? 'bg-blue-600 text-white font-bold shadow-sm shadow-blue-500/10' 
               : 'text-slate-500 font-semibold hover:bg-slate-50 hover:text-slate-950 hover:translate-x-1' 
           }}">
            <i class="fa-solid fa-users text-sm transition-colors {{ request()->routeIs('admin.customers.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-650' }}"></i>
            Customers
        </a>

        <!-- Services Link -->
        <a href="{{ route('admin.services.index') }}"
           class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-200 ease-out {{ 
               request()->routeIs('admin.services.*') 
               ? 'bg-blue-600 text-white font-bold shadow-sm shadow-blue-500/10' 
               : 'text-slate-500 font-semibold hover:bg-slate-50 hover:text-slate-950 hover:translate-x-1' 
           }}">
            <i class="fa-solid fa-soap text-sm transition-colors {{ request()->routeIs('admin.services.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-650' }}"></i>
            Services
        </a>

        <!-- Transactions Link -->
        <a href="{{ route('admin.transactions.index') }}"
           class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-200 ease-out {{ 
               request()->routeIs('admin.transactions.*') 
               ? 'bg-blue-600 text-white font-bold shadow-sm shadow-blue-500/10' 
               : 'text-slate-500 font-semibold hover:bg-slate-50 hover:text-slate-950 hover:translate-x-1' 
           }}">
            <i class="fa-solid fa-receipt text-sm transition-colors {{ request()->routeIs('admin.transactions.*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-650' }}"></i>
            Transactions
        </a>
    </nav>

    <!-- Footer Profile Info -->
    <div class="p-4 border-t border-slate-100">
        @auth
            @php
                $adminName = Auth::user()->name ?? 'Admin';
                $initials = strtoupper(substr($adminName, 0, min(2, strlen($adminName))));
            @endphp
            <div class="flex items-center gap-3 mb-3 px-2">
                <!-- Initials Admin Avatar -->
                <a href="{{ route('admin.profile.edit') }}"
                   class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white font-extrabold text-xs tracking-wide shadow-sm hover:bg-blue-700 transition"
                   title="Edit Profile">
                    {{ $initials }}
                </a>
                <div class="min-w-0 flex-1">
                    <h4 class="text-xs font-bold text-slate-800 truncate leading-none">{{ $adminName }}</h4>
                    <p class="text-[10px] font-semibold text-slate-400 truncate mt-1">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <!-- Profile Link -->
            <a href="{{ route('admin.profile.edit') }}"
               class="flex items-center gap-2 w-full rounded-xl px-3 py-2 mb-2 text-xs font-bold transition-all duration-200 {{ request()->routeIs('admin.profile.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                <i class="fa-regular fa-user text-xs"></i> Edit Profile
            </a>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center justify-center gap-2 w-full rounded-xl bg-rose-50 hover:bg-rose-100/80 text-xs font-bold text-rose-600 py-2.5 transition-all duration-200 active:scale-98">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    Keluar Sesi
                </button>
            </form>
        @endauth
    </div>
</aside>