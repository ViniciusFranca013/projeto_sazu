
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SAZU — Painel do Administrador</title>

    <!-- Fonte Institucional -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #071D41;
        }

        #mapa-ocorrencias {
            height: 400px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #CBD5E1;
            z-index: 1;
        }

        .card-ocorrencia {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-ocorrencia:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(7, 29, 65, 0.10);
        }

        .imagem-card {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .imagem-modal img {
            width: 300px;
            max-width: 100%;
            height: 200px;
            object-fit: contain;
            border-radius: 8px;
            display: block;
            margin: 0 auto;
        }

        .palavra {
            color: #B91C1C;
            font-weight: 700;
        }

        .modal {
            z-index: 1060;
        }

        .leaflet-popup-content {
            margin: 0;
            width: 260px !important;
        }

        .leaflet-popup-content-wrapper {
            padding: 0;
            overflow: hidden;
            border-radius: 10px;
        }

        .leaflet-popup-content p {
            margin: 5px 0;
        }

        .botao-paginacao:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-[#071D41] font-sans min-h-screen flex flex-col">

    <!-- Faixa Superior Institucional -->
    <div class="h-1.5 w-full bg-gradient-to-r from-[#071D41] via-[#1351B4] to-[#168821]"></div>


    <!-- Cabeçalho -->
    <header class="bg-[#071D41] text-white border-b border-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-3">

            <div>
                <a href="{{ url('/') }}"
                   class="text-2xl font-extrabold tracking-tight text-white block leading-none text-decoration-none">
                    SAZU
                </a>

                <span class="text-xs text-slate-300 block mt-1">
                    Sistema de Auxílio à Zeladoria Urbana — Área Administrativa
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf

                <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-md bg-white/10 hover:bg-red-700 text-white text-sm font-semibold transition cursor-pointer">
                    Sair da página
                </button>
            </form>

        </div>

    </header>


    <!-- Conteúdo Principal -->
    <main class="flex-grow py-8 px-4 sm:px-6 lg:px-8">

        <div class="max-w-7xl mx-auto space-y-8">


            <!-- Mensagens de Sessão -->
            @if (Session::has('success'))

                <div class="bg-green-50 border border-green-300 text-green-900 font-semibold px-4 py-3 rounded-lg text-sm">
                    {{ Session::get('success') }}
                </div>

            @endif


            @if (Session::has('fail'))

                <div class="bg-red-50 border border-red-300 text-red-900 font-semibold px-4 py-3 rounded-lg text-sm">
                    {{ Session::get('fail') }}
                </div>

            @endif



            <!-- Cards de Métricas -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">


                <!-- Total de Ocorrências -->
                <article class="bg-white border border-slate-200 border-t-4 border-t-[#1351B4] rounded-xl p-5 shadow-sm text-center">

                    <h2 class="text-sm font-bold text-[#071D41] mb-1">
                        Total de Ocorrências
                    </h2>

                    <p class="text-3xl font-extrabold text-[#1351B4] my-1">
                        {{ $ocorrencias_aberto }}
                    </p>

                    <span class="text-xs font-semibold text-slate-600 block">
                        Problemas Registrados
                    </span>

                </article>


                <!-- Ocorrências em Análise -->
                <article class="bg-white border border-slate-200 border-t-4 border-t-[#FFCD07] rounded-xl p-5 shadow-sm text-center">

                    <h2 class="text-sm font-bold text-[#071D41] mb-1">
                        Ocorrências em Análise
                    </h2>

                    <p class="text-3xl font-extrabold text-[#071D41] my-1">
                        {{ $ocorrencias_analise }}
                    </p>

                    <span class="text-xs font-semibold text-slate-600 block">
                        Pendentes de Auditoria
                    </span>

                </article>


                <!-- Obras em Andamento -->
                <article class="bg-white border border-slate-200 border-t-4 border-t-[#071D41] rounded-xl p-5 shadow-sm text-center">

                    <h2 class="text-sm font-bold text-[#071D41] mb-1">
                        Obras em Andamento
                    </h2>

                    <p class="text-3xl font-extrabold text-[#071D41] my-1">
                        {{ $ocorrencias_deferido }}
                    </p>

                    <span class="text-xs font-semibold text-slate-600 block">
                        Equipes em Campo
                    </span>

                </article>


                <!-- Ocorrências Resolvidas -->
                <article class="bg-white border border-slate-200 border-t-4 border-t-[#168821] rounded-xl p-5 shadow-sm text-center">

                    <h2 class="text-sm font-bold text-[#071D41] mb-1">
                        Ocorrências Resolvidas
                    </h2>

                    <p class="text-3xl font-extrabold text-[#168821] my-1">
                        {{ $ocorrencias_resolvido }}
                    </p>

                    <span class="text-xs font-semibold text-slate-600 block">
                        Problemas Solucionados
                    </span>

                </article>

            </section>



            <!-- Mapa de Ocorrências -->
            <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">

                <div class="mb-4">

                    <h2 class="text-lg font-extrabold text-[#071D41] mb-0.5">
                        Mapa de Ocorrências
                    </h2>

                    <p class="text-sm text-slate-700 font-medium mb-0">
                        Clique em um marcador para visualizar os detalhes e acessar a edição da ocorrência.
                    </p>

                </div>

                <div id="mapa-ocorrencias"></div>

            </section>



            <!-- Relação de Ocorrências -->
            <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">

                <div class="mb-5">

                    <h2 class="text-lg font-extrabold text-[#071D41] mb-0.5">
                        Relação de Ocorrências
                    </h2>

                    <p class="text-sm text-slate-700 font-medium mb-0">
                        Acompanhe os registros, suas situações, prioridades e informações.
                    </p>

                </div>


                @if (count($ocorrencias_admin) > 0)


                    <!-- Grade de Ocorrências -->
                    <div id="grade-ocorrencias"
                         class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">


                        @foreach ($ocorrencias_admin as $ocorrencia)

                            <article class="card-ocorrencia bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm"
                                     data-ocorrencia>


                                <!-- Foto da Ocorrência -->
                                <div class="h-48 bg-slate-100 flex items-center justify-center overflow-hidden">

                                    <img
                                        src="{{ route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) }}"
                                        alt="Foto da ocorrência"
                                        class="imagem-card"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="hidden w-full h-full items-center justify-center text-slate-500 font-semibold">
                                        Foto não disponível
                                    </div>

                                </div>


                                <!-- Informações da Ocorrência -->
                                <div class="p-5">


                                    <!-- Identificação e Prioridade -->
                                    <div class="flex justify-between items-center mb-3 gap-2">

                                        <span class="text-xs font-bold text-slate-500">
                                            OCORRÊNCIA #{{ $ocorrencia->Id_reclamacao }}
                                        </span>

                                        @php
                                            $prioridade = mb_strtolower($ocorrencia->prioridade_problema ?? '');

                                            $classePrioridade = 'bg-slate-100 text-slate-700';

                                            if (str_contains($prioridade, 'alta')) {
                                                $classePrioridade = 'bg-red-100 text-red-700';
                                            } elseif (str_contains($prioridade, 'media')) {
                                                $classePrioridade = 'bg-yellow-100 text-yellow-800';
                                            } elseif (str_contains($prioridade, 'baixa')) {
                                                $classePrioridade = 'bg-blue-100 text-blue-700';
                                            }
                                        @endphp

                                        <span class="text-xs font-bold px-3 py-1 rounded-full {{ $classePrioridade }}">
                                            {{ $ocorrencia->prioridade_problema ?? 'Não informada' }}
                                        </span>

                                    </div>


                                    <!-- Tipo -->
                                    <h3 class="text-base font-extrabold text-[#071D41] mb-3">
                                        {{ $ocorrencia->Tipo_ocorrencia }}
                                    </h3>


                                    <!-- Dados -->
                                    <div class="space-y-2 text-sm text-slate-700">

                                        <p>
                                            <strong>Situação:</strong>
                                            {{ $ocorrencia->situação ?? 'Não informada' }}
                                        </p>

                                        <p>
                                            <strong>Rua:</strong>
                                            {{ $ocorrencia->Rua ?? 'Não informada' }}
                                        </p>

                                        <p>
                                            <strong>Número:</strong>
                                            {{ $ocorrencia->Numero ?? 'Não informado' }}
                                        </p>

                                        <p>
                                            <strong>Bairro:</strong>
                                            {{ $ocorrencia->bairro ?? 'Não informado' }}
                                        </p>

                                        <p>
                                            <strong>Cidade:</strong>
                                            {{ $ocorrencia->Cidade ?? 'Não informada' }}
                                        </p>

                                        <p>
                                            <strong>Data:</strong>

                                            {{ $ocorrencia->data_ocorrencia
                                                ? \Carbon\Carbon::parse($ocorrencia->data_ocorrencia)->format('d/m/Y')
                                                : 'Não informada' }}

                                        </p>

                                    </div>


                                    <!-- Ações -->
                                    <div class="mt-5 pt-4 border-t border-slate-200 flex flex-col gap-2">


                                        <!-- Mais Informações -->
                                        <a href="{{ route('ocorrencias.edit_admin', $ocorrencia->Id_reclamacao) }}"
                                           class="block w-full text-center bg-[#1351B4] hover:bg-[#071D41] text-white font-bold text-sm py-2.5 px-4 rounded-lg transition text-decoration-none">

                                            Mais informações

                                        </a>


                                        <!-- Excluir -->
                                        <button type="button"
                                                class="w-full bg-red-50 hover:bg-red-100 text-red-700 font-bold text-sm py-2.5 px-4 rounded-lg transition"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalExcluir{{ $ocorrencia->Id_reclamacao }}">

                                            Excluir ocorrência

                                        </button>

                                    </div>

                                </div>

                            </article>



                            <!-- Modal de Exclusão -->
                            <div class="modal fade"
                                 id="modalExcluir{{ $ocorrencia->Id_reclamacao }}"
                                 tabindex="-1"
                                 aria-labelledby="modalLabel{{ $ocorrencia->Id_reclamacao }}"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content border-0 shadow">


                                        <div class="modal-header bg-red-50 text-red-800 border-bottom">

                                            <h3 class="modal-title fs-5 fw-bold"
                                                id="modalLabel{{ $ocorrencia->Id_reclamacao }}">

                                                Confirmar Exclusão

                                            </h3>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Fechar">
                                            </button>

                                        </div>


                                        <div class="modal-body py-4">

                                            <div class="imagem-modal text-center mb-3">

                                                <img
                                                    src="{{ route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) }}"
                                                    alt="Imagem da ocorrência"
                                                >

                                            </div>


                                            <div class="text-center text-slate-900">

                                                <p class="fw-semibold mb-1">
                                                    Você tem certeza que deseja excluir a ocorrência:
                                                </p>

                                                <span class="palavra">
                                                    {{ $ocorrencia->Tipo_ocorrencia }}
                                                </span>?

                                            </div>

                                        </div>


                                        <div class="modal-footer bg-light">

                                            <button type="button"
                                                    class="btn btn-secondary fw-semibold"
                                                    data-bs-dismiss="modal">

                                                Cancelar

                                            </button>


                                            <form action="{{ route('ocorrencias.destroy', $ocorrencia->Id_reclamacao) }}"
                                                  method="POST"
                                                  class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger fw-bold">

                                                    Excluir

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                            </div>


                        @endforeach

                    </div>



                    <!-- Paginação -->
                    <div id="paginacao-ocorrencias"
                         class="flex flex-wrap items-center justify-between gap-3 mt-7 pt-5 border-t border-slate-200">


                        <span id="contador-ocorrencias"
                              class="text-sm font-semibold text-slate-600">
                        </span>


                        <div class="flex gap-2">

                            <button id="pagina-anterior"
                                    type="button"
                                    class="botao-paginacao px-4 py-2 rounded-lg border border-slate-300 text-sm font-bold text-[#071D41] hover:bg-slate-100">

                                Anterior

                            </button>


                            <button id="pagina-proxima"
                                    type="button"
                                    class="botao-paginacao px-4 py-2 rounded-lg bg-[#1351B4] text-white text-sm font-bold hover:bg-[#071D41]">

                                Próximas ocorrências

                            </button>

                        </div>

                    </div>


                @else

                    <div class="text-center py-10 text-slate-600 font-semibold">

                        Nenhuma ocorrência encontrada.

                    </div>

                @endif

            </section>

        </div>

    </main>



    <!-- Rodapé Institucional -->
    <footer class="bg-[#071D41] text-white text-xs py-4 px-4 text-center">

        <p class="font-semibold mb-0.5">
            SAZU — Sistema de Auxílio à Zeladoria Urbana
        </p>

        <p class="text-slate-300 mb-0">
            Projeto Integrador de Engenharia da Computação — UNISO
        </p>

    </footer>



    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>



    <script>

        document.addEventListener('DOMContentLoaded', function () {


            // =====================================================
            // PAGINAÇÃO DAS OCORRÊNCIAS
            // =====================================================

            const cards = Array.from(
                document.querySelectorAll('[data-ocorrencia]')
            );

            const porPagina = 10;

            let paginaAtual = 1;

            const botaoAnterior = document.getElementById('pagina-anterior');

            const botaoProxima = document.getElementById('pagina-proxima');

            const contador = document.getElementById('contador-ocorrencias');


            function atualizarPaginacao() {

                if (!cards.length || !botaoAnterior || !botaoProxima) {
                    return;
                }

                const totalPaginas = Math.ceil(cards.length / porPagina);

                const inicio = (paginaAtual - 1) * porPagina;

                const fim = inicio + porPagina;


                cards.forEach(function (card, indice) {

                    card.style.display =
                        indice >= inicio && indice < fim ? '' : 'none';

                });


                botaoAnterior.disabled = paginaAtual === 1;

                botaoProxima.disabled = paginaAtual === totalPaginas;


                contador.textContent =
                    `Exibindo ${inicio + 1} a ${Math.min(fim, cards.length)} de ${cards.length} ocorrências`;

            }


            if (botaoAnterior && botaoProxima) {

                botaoAnterior.addEventListener('click', function () {

                    if (paginaAtual > 1) {

                        paginaAtual--;

                        atualizarPaginacao();

                        document.getElementById('grade-ocorrencias')
                            .scrollIntoView({ behavior: 'smooth', block: 'start' });

                    }

                });


                botaoProxima.addEventListener('click', function () {

                    const totalPaginas = Math.ceil(cards.length / porPagina);

                    if (paginaAtual < totalPaginas) {

                        paginaAtual++;

                        atualizarPaginacao();

                        document.getElementById('grade-ocorrencias')
                            .scrollIntoView({ behavior: 'smooth', block: 'start' });

                    }

                });


                atualizarPaginacao();

            }



            // =====================================================
            // MAPA DE OCORRÊNCIAS
            // =====================================================

            const elementoMapa = document.getElementById('mapa-ocorrencias');


            if (!elementoMapa || typeof L === 'undefined') {
                return;
            }


            const mapa = L.map('mapa-ocorrencias').setView(
                [-23.5015, -47.4526],
                12
            );


            // Mapa OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',

                maxZoom: 19

            }).addTo(mapa);



            // Ocorrências enviadas pelo Laravel
            const ocorrencias = @json($ocorrenciasMapa ?? []);



            // Proteção de conteúdo HTML
            function escaparHTML(valor) {

                return String(valor ?? 'Não informado').replace(/[&<>"']/g, function (caractere) {

                    return {

                        '&': '&amp;',

                        '<': '&lt;',

                        '>': '&gt;',

                        '"': '&quot;',

                        "'": '&#039;'

                    }[caractere];

                });

            }



            // Marcadores
            ocorrencias.forEach(function (ocorrencia) {


                const idOcorrencia =
                    ocorrencia.id_reclamacao ?? ocorrencia.Id_reclamacao;


                const latitude = Number(ocorrencia.latitude);

                const longitude = Number(ocorrencia.longitude);



                // Verificação das coordenadas
                if (

                    !idOcorrencia ||

                    !Number.isFinite(latitude) ||

                    !Number.isFinite(longitude) ||

                    latitude < -90 || latitude > 90 ||

                    longitude < -180 || longitude > 180 ||

                    (latitude === 0 && longitude === 0)

                ) {

                    return;

                }



                // Identificação da prioridade
                const prioridade = String(ocorrencia.prioridade_problema ?? '')

                    .normalize('NFD')

                    .replace(/[\u0300-\u036f]/g, '')

                    .trim()

                    .toLowerCase();



                let corPonto = 'gray';


                if (prioridade.includes('alta')) {

                    corPonto = 'red';

                } else if (prioridade.includes('media')) {

                    corPonto = 'gold';

                } else if (prioridade.includes('baixa')) {

                    corPonto = 'blue';

                }



                // Criação do marcador
                const marcador = L.marker([latitude, longitude], {

                    icon: L.icon({

                        iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${corPonto}.png`,

                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',

                        iconSize: [25, 41],

                        iconAnchor: [12, 41],

                        popupAnchor: [1, -34],

                        shadowSize: [41, 41]

                    })

                }).addTo(mapa);



                // Caminho da imagem
                const urlImagem =
                    `/ocorrencias/${encodeURIComponent(idOcorrencia)}/imagem`;



                // Foto da ocorrência
                const fotoHTML = ocorrencia.foto

                    ? `

                        <img

                            src="${urlImagem}"

                            alt="Foto da ocorrência"

                            style="width:100%;height:130px;object-fit:cover;display:block;border-radius:8px 8px 0 0;"

                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"

                        >

                        <div

                            style="display:none;height:100px;align-items:center;justify-content:center;background:#f1f5f9;color:#334155;font-weight:600;">

                            Foto não disponível

                        </div>

                    `

                    : `

                        <div

                            style="height:100px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;color:#334155;font-weight:600;">

                            Foto não disponível

                        </div>

                    `;



                // Formatação da data
                let dataFormatada = 'Não informada';


                if (ocorrencia.data_ocorrencia) {

                    const data = String(ocorrencia.data_ocorrencia).split(' ')[0];

                    const partes = data.split('-');


                    if (partes.length === 3) {

                        dataFormatada =
                            `${partes[2]}/${partes[1]}/${partes[0]}`;

                    } else {

                        dataFormatada = data;

                    }

                }



                // Card de informações do marcador
                const card = `

                    <a

                        href="/ocorrencias/${encodeURIComponent(idOcorrencia)}/edit-admin"

                        style="display:block;width:260px;max-width:100%;color:#0f172a;text-decoration:none;font-family:'Public Sans',Arial,sans-serif;"

                    >

                        ${fotoHTML}


                        <div style="padding:12px;">

                            <p style="margin:5px 0;">

                                <strong>ID:</strong>

                                ${escaparHTML(idOcorrencia)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Tipo:</strong>

                                ${escaparHTML(ocorrencia.Tipo_ocorrencia)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Rua:</strong>

                                ${escaparHTML(ocorrencia.Rua)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Número:</strong>

                                ${escaparHTML(ocorrencia.Numero)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Bairro:</strong>

                                ${escaparHTML(ocorrencia.bairro)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Cidade:</strong>

                                ${escaparHTML(ocorrencia.Cidade)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Prioridade:</strong>

                                ${escaparHTML(ocorrencia.prioridade_problema)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Situação:</strong>

                                ${escaparHTML(ocorrencia.situação)}

                            </p>


                            <p style="margin:5px 0;">

                                <strong>Data:</strong>

                                ${escaparHTML(dataFormatada)}

                            </p>


                            <div style="margin-top:12px;padding:9px;background:#1351B4;color:white;text-align:center;border-radius:6px;font-weight:700;">

                                Mais informações

                            </div>

                        </div>

                    </a>

                `;



                // Vincula o card ao marcador
                marcador.bindPopup(card, {

                    maxWidth: 280,

                    minWidth: 220

                });


            });



            // Atualiza o tamanho do mapa
            setTimeout(function () {

                mapa.invalidateSize();

            }, 200);


        });

    </script>

</body>
</html>
