<header class="bg-white/95 backdrop-blur-sm border-b border-zinc-200/80 px-6 py-4 flex items-center justify-between sticky top-0 z-20 shadow-sm/5">
    <div>
        <div class="flex items-center gap-3">
            <button @click="showSidebar = !showSidebar" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-zinc-500 hover:text-zinc-700 hover:bg-zinc-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 5h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2z" clip-rule="evenodd"/></svg>
            </button>
            <h1 class="text-lg font-bold text-zinc-800 tracking-tight">@yield('page-title', 'Dashboard')</h1>
        </div>
        <p class="text-xs text-zinc-400 font-medium mt-0.5">@yield('breadcrumb', '')</p>
    </div>

    <div class="flex items-center gap-4">
        {{-- Notification Icon --}}
        <button class="text-zinc-400 hover:text-zinc-600 transition-colors relative">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118.6 14.6L18 14m-6 6v-2m0-4v-6m0 0L9 7m6 0l3 0"/></svg>
            <span class="absolute top-0 right-0 block h-1.5 w-1.5 rounded-full bg-indigo-500 ring-2 ring-white"></span>
        </button>

        <div class="h-6 border-l border-zinc-200"></div>

        {{-- Profile Dropdown --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 focus:outline-none hover:bg-zinc-50 p-1.5 rounded-lg transition-colors">
                <div class="text-sm font-semibold text-zinc-700">{{ auth()->user()->name ?? 'Guest' }}</div>
                @php $role = auth()->user()->role ?? 'GUEST'; @endphp
                @if(strtolower($role) === 'admin')
                    <div class="bg-zinc-900 text-white text-xs px-2.5 py-0.5 rounded-md font-medium tracking-wide border border-zinc-800">Admin</div>
                @elseif(strtolower($role) === 'mahasiswa')
                    <div class="bg-indigo-50 text-indigo-700 text-xs px-2.5 py-0.5 rounded-md font-bold border border-indigo-100">Mahasiswa</div>
                @else
                    <div class="bg-zinc-50 text-zinc-500 text-xs px-2.5 py-0.5 rounded-md font-medium border border-zinc-200">Guest</div>
                @endif
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>

            {{-- Dropdown Menu --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-zinc-100 py-1 z-50" style="display: none;">
                @if(strtolower($role) === 'mahasiswa')
                    <a href="{{ route('mahasiswa.settings') }}" class="block px-4 py-2.5 text-sm text-zinc-700 hover:bg-zinc-50 hover:text-indigo-600 transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Pengaturan Profil
                    </a>
                    <div class="h-px bg-zinc-100 my-1"></div>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

