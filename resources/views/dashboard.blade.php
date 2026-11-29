<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-[#071D41] leading-tight">
                    Painel Administrativo — SAZU
                </h2>
                <p class="text-xs text-slate-700 font-medium mt-0.5">
                    Sistema de Auxílio à Zeladoria Urbana
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('cidadaos.index'))
                    <a href="{{ route('cidadaos.index') }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-md bg-white border border-slate-300 hover:bg-slate-50 text-[#071D41] text-xs font-bold transition">
                        Perfil do Cidadão
                    </a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('ocorrencias.create'))
                    <a href="{{ route('ocorrencias.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-md bg-[#1351B4] hover:bg-[#0C326F] text-white text-xs font-bold transition shadow-xs">
                        + Registrar ocorrência
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F8FAFC] min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border border-slate-200 overflow-hidden shadow-sm rounded-xl">
                <div class="border-l-4 border-[#168821] p-6">
                    <h3 class="text-base font-bold text-[#071D41]">
                        Sessão iniciada com sucesso
                    </h3>
                    <p class="text-sm text-slate-800 font-medium mt-1">
                        Você está autenticado no SAZU. Utilize os atalhos acima ou o menu de navegação para gerenciar os registros.
                    </p>
                </div>
            </div>

            <!-- Cards de Métricas Rápidas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-slate-200 border-t-4 border-t-[#1351B4] rounded-xl p-5 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600 block">
                        Total de Chamados
                    </span>
                    <strong class="text-2xl font-extrabold text-[#071D41] block mt-2">
                        {{ $totalOcorrencias ?? 0 }}
                    </strong>
                </div>

                <div class="bg-white border border-slate-200 border-t-4 border-t-[#FFCD07] rounded-xl p-5 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600 block">
                        Pendentes
                    </span>
                    <strong class="text-2xl font-extrabold text-[#071D41] block mt-2">
                        {{ $pendentes ?? 0 }}
                    </strong>
                </div>

                <div class="bg-white border border-slate-200 border-t-4 border-t-[#071D41] rounded-xl p-5 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600 block">
                        Em Atendimento
                    </span>
                    <strong class="text-2xl font-extrabold text-[#071D41] block mt-2">
                        {{ $emAtendimento ?? 0 }}
                    </strong>
                </div>

                <div class="bg-white border border-slate-200 border-t-4 border-t-[#168821] rounded-xl p-5 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600 block">
                        Resolvidos
                    </span>
                    <strong class="text-2xl font-extrabold text-[#168821] block mt-2">
                        {{ $resolvidos ?? 0 }}
                    </strong>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>