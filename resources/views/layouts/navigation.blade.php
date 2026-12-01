<nav x-data="{ open: false }" class="bg-[#071D41] border-b-4 border-[#1351B4] text-white">
    <!-- Menu Principal de Navegação -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Marca / Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="block h-8 w-auto fill-current text-[#FFCD07]" />
                        <span class="font-extrabold text-lg tracking-tight text-white">
                            SAZU
                        </span>
                    </a>
                </div>

                <!-- Links de Navegação (Desktop) -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-[#1351B4] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        Painel
                    </a>

                    @if (\Illuminate\Support\Facades\Route::has('cidadaos.index'))
                        <a href="{{ route('cidadaos.index') }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-semibold transition {{ request()->routeIs('cidadaos.*') ? 'bg-[#1351B4] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                            Perfil do Cidadão
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('ocorrencias.create'))
                        <a href="{{ route('ocorrencias.create') }}"
                           class="inline-flex items-center px-3 py-1.5 rounded-md text-sm font-bold bg-[#FFCD07] text-[#071D41] hover:bg-yellow-300 transition">
                            + Registrar ocorrência
                        </a>
                    @endif
                </div>
            </div>

            <!-- Menu Suspenso do Usuário -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3.5 py-2 border border-white/20 text-sm leading-4 font-semibold rounded-md text-white bg-[#1351B4]/40 hover:bg-[#1351B4] focus:outline-none transition ease-in-out duration-150 cursor-pointer">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1.5">
                                <svg class="fill-current h-4 w-4 text-slate-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-white text-slate-900 py-1">
                            <x-dropdown-link :href="route('profile.edit')" class="text-slate-900 hover:bg-slate-100 font-medium">
                                Perfil
                            </x-dropdown-link>

                            <!-- Sair -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        class="text-red-700 hover:bg-red-50 font-semibold"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    Sair
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Botão Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 transition duration-150 ease-in-out cursor-pointer">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Responsivo de Navegação -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0C326F] border-t border-white/15">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#1351B4] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                Painel
            </a>

            @if (\Illuminate\Support\Facades\Route::has('cidadaos.index'))
                <a href="{{ route('cidadaos.index') }}"
                   class="block px-3 py-2 rounded-md text-base font-semibold {{ request()->routeIs('cidadaos.*') ? 'bg-[#1351B4] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    Perfil do Cidadão
                </a>
            @endif

            @if (\Illuminate\Support\Facades\Route::has('ocorrencias.create'))
                <a href="{{ route('ocorrencias.create') }}"
                   class="block px-3 py-2 rounded-md text-base font-bold bg-[#FFCD07] text-[#071D41] hover:bg-yellow-300">
                    + Registrar ocorrência
                </a>
            @endif
        </div>

        <!-- Opções Responsivas do Usuário -->
        <div class="pt-4 pb-3 border-t border-white/15">
            <div class="px-4">
                <div class="font-bold text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <a href="{{ route('profile.edit') }}"
                   class="block px-3 py-2 rounded-md text-base font-medium text-slate-200 hover:bg-white/10 hover:text-white">
                    Perfil
                </a>

                <!-- Sair -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="{{ route('logout') }}"
                       class="block px-3 py-2 rounded-md text-base font-semibold text-red-200 hover:bg-red-900/40 hover:text-white"
                       onclick="event.preventDefault();
                                   this.closest('form').submit();">
                        Sair
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>