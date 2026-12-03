<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAZU — Painel do Administrador</title>

    <!-- Fonte Institucional (Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind, Bootstrap (Modal/Tabela) & Leaflet -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #071D41;
        }

        .fonte-modal {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            padding-bottom: 12px;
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

        .thumb-ocorrencia {
            width: 160px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            display: block;
        }

        #mapa-ocorrencias {
            height: 500px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #CBD5E1;
            z-index: 1;
            box-sizing: border-box;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            width: 100%;
            margin: 0 auto 32px;
            padding: 0;
            box-sizing: border-box;
        }

          .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
          }

          .card h3 {
            margin: 0 0 0.35rem;
            color: #1e40af;
             font-weight: bold;
          }

          .card h2 {
            margin: 0 0 0.1rem;
            color: #2e1474;
            font-style: italic;
          }

          .card p {
            margin: 0;
            color: #475569;
            font-size: 1.95rem;
          }

           /* Grade de ocorrências */
            .ocorrencias-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 30px;
                width: 100%;
            }

            /* Card individual */
            .ocorrencia-card {
                display: flex;
                flex-direction: column;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
                min-width: 0;
            }

            /* Foto no topo */
            .ocorrencia-card img {
                width: 100%;
                height: 210px;
                object-fit: cover;
                display: block;
            }

            /* Informações */
            .ocorrencia-card-conteudo {
                display: flex;
                flex-direction: column;
                flex-grow: 1;
                padding: 14px;
            }

            .ocorrencia-card-conteudo p {
                margin: 0 0 8px;
                font-size: 13px;
                color: #475569;
            }

            .ocorrencia-card-conteudo strong {
                color: #071D41;
            }

            /* Botão no final */
            .ocorrencia-card-botao {
                display: block;
                margin-top: auto;
                padding: 10px;
                background: #1351B4;
                color: #ffffff;
                text-align: center;
                text-decoration: none;
                font-size: 13px;
                font-weight: 700;
                border-radius: 7px;
                transition: background 0.2s;
            }

            .ocorrencia-card-botao:hover {
                background: #071D41;
                color: #ffffff;
            }

            /* Responsividade */
            @media (max-width: 900px) {
                .ocorrencias-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 600px) {
                .ocorrencias-grid {
                    grid-template-columns: 1fr;
                }
            }

            /* Cabeçalho e filtros das ocorrências */
.ocorrencias-cabecalho {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 20px;
}

.ocorrencias-titulo {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.ocorrencias-botoes {
    display: flex;
    gap: 8px;
}

.filtro-status {
    padding: 9px 14px;
    border: 1px solid #1351B4;
    border-radius: 7px;
    background: white;
    color: #1351B4;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.filtro-status.ativo {
    background: #1351B4;
    color: white;
}

.ocorrencias-filtros {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
}

.ocorrencias-filtros select,
.ocorrencias-filtros input {
    min-width: 125px;
    padding: 9px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: white;
    color: #071D41;
    font-size: 12px;
}

@media (max-width: 700px) {
    .ocorrencias-cabecalho {
        align-items: flex-start;
        flex-direction: column;
    }

    .ocorrencias-filtros {
        justify-content: flex-start;
        width: 100%;
    }

    .ocorrencias-filtros select,
    .ocorrencias-filtros input {
        flex: 1;
        min-width: 130px;
    }
}

/* Paginação das ocorrências */
.paginacao-ocorrencias {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 30px;
}

.paginacao-ocorrencias button {
    min-width: 38px;
    padding: 9px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: white;
    color: #071D41;
    font-weight: 700;
    cursor: pointer;
}

.paginacao-ocorrencias button.ativo {
    background: #1351B4;
    color: white;
    border-color: #1351B4;
}

.paginacao-ocorrencias button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.paginacao-ocorrencias button {
    min-width: 38px;
    padding: 9px 12px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: white;
    color: #071D41;
    font-weight: 700;
    cursor: pointer;
}

.paginacao-ocorrencias button.ativo {
    background: #1351B4;
    color: white;
    border-color: #1351B4;
}

.paginacao-ocorrencias button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}
}

    </style>
</head>
<body class="bg-[#F8FAFC] text-[#071D41] font-sans min-h-screen flex flex-col">
    <!-- Faixa Superior Institucional -->
    <div class="h-1.5 w-full bg-gradient-to-r from-[#071D41] via-[#1351B4] to-[#168821]"></div>

    <!-- Cabeçalho -->
    @foreach($cidadaos as $item)
        <header class="bg-[#071D41] text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-white block leading-none text-decoration-none">
                        SAZU - PÁGINA DO ADMINISTRADOR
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
    @endforeach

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
            

            <!-- Mapa de Ocorrências -->
            <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                 <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

    <div>
        <h2 class="text-lg font-extrabold text-[#071D41] mb-0.5">
            Mapa de Ocorrências
        </h2>

        <p class="text-sm text-slate-700 font-medium mb-0">
            Clique em um marcador para visualizar os detalhes e acessar a edição da ocorrência.
        </p>
    </div>

    <!-- Legenda das prioridades -->
    <div class="d-flex flex-wrap gap-2 small fw-semibold">

        <span class="badge text-bg-danger">
            Alta prioridade
        </span>

        <span class="badge text-bg-warning text-dark">
            Média prioridade
        </span>

        <span class="badge text-bg-primary">
            Baixa prioridade
        </span>

        <span class="badge text-bg-secondary">
            A definir
        </span>

    </div>

</div>


                <div id="mapa-ocorrencias"></div>
            </section>

            <div class="cards">
                <article class="card">
                    <center><h3>Total de Ocorrências</h3></center>
                     <center><p>0{{ $ocorrencias_aberto }}</p></center>
                    <center><h2>Problemas Registrados</h2></center>
                </article>
                <article class="card">
                    <center><h3>Ocorrências em Análise</h3></center>
                        <center><p>0{{ $ocorrencias_analise }}</p></center>
                    <center><h2>Pendentes de auditoria</h2></center>
                </article>
                <article class="card">
                    <center><h3>Obras em Andameto</h3></center>
                        <center><p>0{{ $ocorrencias_deferido }}</p></center>
                    <center><h2>Equipes em campo</h2></center>
                </article>
                <article class="card">
                    <center><h3>Ocorrências Resolvidas</h3></center>
                      <center><p>0{{ $ocorrencias_resolvido }}</p></center>
                    <center><h2>Problemas solucionados</h2></center>
                </article>
             </div>

            <!-- Tabela de Ocorrências -->
            
            <!-- Relação de Ocorrências -->
            <section class="w-full" style="margin-top: 115px;">

                <div class="ocorrencias-cabecalho">

                        <div class="ocorrencias-titulo">

                            <h2 class="text-lg font-extrabold text-[#071D41] mb-0">
                                Relação de Ocorrências
                            </h2>

                            <div class="ocorrencias-botoes">

                                 <button type="button"
                                        class="filtro-status ativo"
                                        data-status="pendentes">
                                    A RESOLVER
                                </button>

                                <button type="button"
                                        class="filtro-status"
                                        data-status="resolvidas">
                                    RESOLVIDAS
                                </button>

                               

                            </div>

                        </div>

                        <div class="ocorrencias-filtros">

                            <select id="filtro-auditoria">
                                <option value="">Auditoria: Todas</option>
                                <option value="A definir">Primeira Triagem</option>
                            </select>

                            <select id="filtro-prioridade">
                                <option value="">Prioridade: Todas</option>
                                <option value="alta">Alta</option>
                                <option value="media">Média</option>
                                <option value="baixa">Baixa</option>
                            </select>

                            <select id="filtro-bairro">
                                <option value="">Bairro: Todos</option>

                                @foreach(collect($ocorrencias_admin)->pluck('bairro')->filter()->unique()->sort() as $bairro)
                                    <option value="{{ $bairro }}">{{ $bairro }}</option>
                                @endforeach

                            </select>

                            <input type="date" id="filtro-data-inicial" title="Data inicial">

                            <input type="date" id="filtro-data-final" title="Data final">

                            <div class="filtro-grupo">
                                <label for="filtroId">ID da ocorrência</label>
                                <input
                                    type="number"
                                    id="filtroId"
                                    placeholder="Digite o ID..."
                                    min="1"
                                >
                            </div>

                        </div>

                    </div>

                    <p class="text-sm text-slate-700 font-medium mb-4">
                        Acompanhe as ocorrências registradas, suas fotos e informações.
                    </p>

                @if (count($ocorrencias_admin) > 0)

                    <div class="ocorrencias-grid">

                        @foreach ($ocorrencias_admin as $ocorrencia)

                            <article class="ocorrencia-card"
                                data-situacao="{{ $ocorrencia->situação }}"
                                data-prioridade="{{ $ocorrencia->prioridade_problema }}"
                                data-bairro="{{ $ocorrencia->bairro }}"
                                data-data="{{ $ocorrencia->data_ocorrencia ? \Carbon\Carbon::parse($ocorrencia->data_ocorrencia)->format('Y-m-d') : '' }}">

                                <!-- Foto -->
                                <img
                                    src="{{ route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) }}"
                                    alt="Foto da ocorrência"
                                    loading="lazy"
                                >

                                <!-- Informações -->
                                <div class="ocorrencia-card-conteudo">

                                    <p>
                                        <strong>Número:</strong>
                                        {{ $ocorrencia->Id_reclamacao }}
                                    </p>

                                    <p>
                                        <strong>Ocorrência:</strong>
                                        {{ $ocorrencia->Tipo_ocorrencia }}
                                    </p>

                                    <p>
                                        <strong>Situação:</strong>
                                        {{ $ocorrencia->situação }}
                                    </p>

                                    <p>
                                        <strong>Prioridade:</strong>
                                        {{ $ocorrencia->prioridade_problema }}
                                    </p>

                                    <!-- Botão -->
                                    <a
                                        href="{{ route('ocorrencias.edit_admin', $ocorrencia->Id_reclamacao) }}"
                                        class="ocorrencia-card-botao"
                                    >
                                        Visualizar ocorrência
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                    <div id="paginacao-ocorrencias"
                        class="paginacao-ocorrencias">
                    </div>

                    <div id="nenhuma-ocorrencia-filtrada"
                        class="text-center py-5 text-slate-600 font-semibold"
                        style="display: none;">
                        Nenhuma ocorrência encontrada com esses filtros.
                    </div>

                @else

                    <div class="text-center py-5 text-slate-600 font-semibold">
                        Nenhuma ocorrência encontrada.
                    </div>

                @endif

            </section>

        </div>
    </main>

    <!-- Rodapé Institucional -->
    <footer class="bg-[#071D41] text-white text-xs py-4 px-4 text-center">
        <p class="font-semibold mb-0.5">SAZU — Sistema de Auxílio à Zeladoria Urbana</p>
        <p class="text-slate-300 mb-0">Projeto Integrador de Engenharia da Computação — UNISO</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const elementoMapa = document.getElementById('mapa-ocorrencias');

            if (!elementoMapa || typeof L === 'undefined') {
                return;
            }

            const mapa = L.map('mapa-ocorrencias')
                .setView([-23.5015, -47.4526], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(mapa);

            const ocorrencias = @json($ocorrenciasMapa ?? []);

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

            ocorrencias.forEach(function (ocorrencia) {
                const idOcorrencia = ocorrencia.id_reclamacao ?? ocorrencia.Id_reclamacao;
                const latitude = Number(ocorrencia.latitude);
                const longitude = Number(ocorrencia.longitude);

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

                const prioridade = String(ocorrencia.prioridade_problema ?? '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .trim()
                    .toLowerCase();

                let corPonto = 'grey';

                if (prioridade.includes('alta')) {
                    corPonto = 'red';
                } else if (prioridade.includes('media')) {
                    corPonto = 'gold';
                } else if (prioridade.includes('baixa')) {
                    corPonto = 'blue';
                }

                const marcador = L.marker([latitude, longitude], {
                    icon: L.icon({
                        iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${corPonto}.png`, shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png', iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41] }) }).addTo(mapa);  const urlImagem = `/ocorrencias/${encodeURIComponent(idOcorrencia)}/imagem`;
                const fotoHTML = ocorrencia.foto
                    ? `
                        <img
                            src="${urlImagem}"
                            alt="Foto da ocorrência"
                            style="width:100%; height:130px; object-fit:cover; display:block; border-radius:8px 8px 0 0;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div style="display:none; height:100px; align-items:center; justify-content:center; background:#f1f5f9; color:#334155; font-weight:600;">
                            Foto não disponível
                        </div>
                    `
                    : `
                        <div style="height:100px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; color:#334155; font-weight:600;">
                            Foto não disponível
                        </div>
                    `;

                let dataFormatada = 'Não informada';

                if (ocorrencia.data_ocorrencia) {
                    const data = String(ocorrencia.data_ocorrencia).split(' ')[0];
                    const partes = data.split('-');

                    if (partes.length === 3) {
                        dataFormatada = `${partes[2]}/${partes[1]}/${partes[0]}`;
                    } else {
                        dataFormatada = data;
                    }
                }

                const card = `
                    <a href="/admin/ocorrencias/${encodeURIComponent(idOcorrencia)}/edit"
                       style="display:block; width:260px; max-width:100%; color:#0f172a; text-decoration:none; font-family:'Public Sans',Arial,sans-serif;">
                        ${fotoHTML}
                        <div style="padding:12px;">
                            <p style="margin:5px 0;">
                                <strong>Tipo:</strong>
                                ${escaparHTML(ocorrencia.Tipo_ocorrencia)}
                            </p>
                            <p style="margin:5px
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function inicializarMapaAdmin() {
        const elementoMapa = document.getElementById('mapa-ocorrencias');

        if (!elementoMapa || typeof L === 'undefined') {
            return;
        }

        if (elementoMapa._leaflet_id) {
            elementoMapa._leaflet_id = null;
            elementoMapa.innerHTML = '';
        }

        const mapa = L.map('mapa-ocorrencias', {
            center: [-23.5015, -47.4526],
            zoom: 12
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        }).addTo(mapa);

        const ocorrencias = @json($ocorrenciasMapa ?? []);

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

        ocorrencias.forEach(function (ocorrencia) {
            const idOcorrencia = ocorrencia.id_reclamacao ?? ocorrencia.Id_reclamacao;
            const latitude = Number(ocorrencia.latitude);
            const longitude = Number(ocorrencia.longitude);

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

            const prioridade = String(ocorrencia.prioridade_problema ?? '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .trim()
                .toLowerCase();

            let corPonto = 'grey';

            if (prioridade.includes('alta')) {
                corPonto = 'red';
            } else if (prioridade.includes('media')) {
                corPonto = 'gold';
            } else if (prioridade.includes('baixa')) {
                corPonto = 'blue';
            }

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

            const urlImagem = `/ocorrencias/${encodeURIComponent(idOcorrencia)}/imagem`;
            const fotoHTML = ocorrencia.foto
                ? `
                    <img
                        src="${urlImagem}"
                        alt="Foto da ocorrência"
                        style="width:100%; height:130px; object-fit:cover; display:block; border-radius:8px 8px 0 0;"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div style="display:none; height:100px; align-items:center; justify-content:center; background:#f1f5f9; color:#334155; font-weight:600;">
                        Foto não disponível
                    </div>
                `
                : `
                    <div style="height:100px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; color:#334155; font-weight:600;">
                        Foto não disponível
                    </div>
                `;

            let dataFormatada = 'Não informada';

            if (ocorrencia.data_ocorrencia) {
                const data = String(ocorrencia.data_ocorrencia).split(' ')[0];
                const partes = data.split('-');

                if (partes.length === 3) {
                    dataFormatada = `${partes[2]}/${partes[1]}/${partes[0]}`;
                } else {
                    dataFormatada = data;
                }
            }

            
                const card = `
                    <div style="
                        width:260px;
                        max-width:100%;
                        color:#0f172a;
                        font-family:'Public Sans',Arial,sans-serif;
                        background:#ffffff;
                        border-radius:8px;
                        overflow:hidden;
                    ">
                        ${fotoHTML}

                        <div style="padding:12px;">
                            <p style="margin:5px 0;">
                                <strong>Número:</strong>
                                ${escaparHTML(ocorrencia.id_reclamacao)}
                            </p>
                            <p style="margin:5px 0;">
                                <strong>Tipo:</strong>
                                ${escaparHTML(ocorrencia.Tipo_ocorrencia)}
                            </p>

                            <p style="margin:5px 0;">
                                <strong>Prioridade:</strong>
                                ${escaparHTML(ocorrencia.prioridade_problema)}
                            </p>

                            <p style="margin:5px 0;">
                                <strong>Situação:</strong>
                                ${escaparHTML(ocorrencia['situação'])}
                            </p>

                            <p style="margin:5px 0;">
                                <strong>Data:</strong>
                                ${escaparHTML(dataFormatada)}
                            </p>

                            <a
                                href="/admin/ocorrencias/${encodeURIComponent(idOcorrencia)}/edit"
                                style="
                                    display:block;
                                    margin-top:14px;
                                    padding:10px 12px;
                                    background:#1351B4;
                                    color:#ffffff;
                                    text-align:center;
                                    text-decoration:none;
                                    font-size:13px;
                                    font-weight:700;
                                    border-radius:6px;
                                "
                            >
                                Ir à ocorrência →
                            </a>
                        </div>
                    </div>
                `;

                marcador.bindPopup(card, {
                    maxWidth: 260,
                    minWidth: 220
                });


            marcador.bindPopup(card, {
                maxWidth: 260,
                minWidth: 220
            });
        });

        setTimeout(function () {
            mapa.invalidateSize();
        }, 200);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializarMapaAdmin);
    } else {
        inicializarMapaAdmin();
    }

   
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {

    const cards = Array.from(document.querySelectorAll('.ocorrencia-card'));
    const botoesStatus = document.querySelectorAll('.filtro-status');

    const auditoria = document.getElementById('filtro-auditoria');
    const prioridade = document.getElementById('filtro-prioridade');
    const bairro = document.getElementById('filtro-bairro');
    const dataInicial = document.getElementById('filtro-data-inicial');
    const dataFinal = document.getElementById('filtro-data-final');

    const paginacao = document.getElementById('paginacao-ocorrencias');
    const mensagemVazia = document.getElementById('nenhuma-ocorrencia-filtrada');

    const cardsPorPagina = 12;

    let paginaAtual = 1;
    let statusSelecionado = 'pendentes';

    function normalizar(valor) {
        return String(valor || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim()
            .toLowerCase();
    }

    function aplicarFiltros() {

        const cardsFiltrados = cards.filter(function (card) {

            const situacao = normalizar(card.dataset.situacao);
            const prioridadeCard = normalizar(card.dataset.prioridade);
            const bairroCard = normalizar(card.dataset.bairro);
            const dataCard = card.dataset.data || '';

            const resolvida = situacao === 'reparo realizado';

            const correspondeStatus =
                statusSelecionado === 'resolvidas'
                    ? resolvida
                    : !resolvida;

            const correspondeAuditoria =
                !auditoria.value ||
                prioridadeCard === normalizar(auditoria.value);

            const correspondePrioridade =
                !prioridade.value ||
                prioridadeCard === normalizar(prioridade.value);

            const correspondeBairro =
                !bairro.value ||
                bairroCard === normalizar(bairro.value);

            const correspondeDataInicial =
                !dataInicial.value ||
                (dataCard && dataCard >= dataInicial.value);

            const correspondeDataFinal =
                !dataFinal.value ||
                (dataCard && dataCard <= dataFinal.value);

            return correspondeStatus &&
                   correspondeAuditoria &&
                   correspondePrioridade &&
                   correspondeBairro &&
                   correspondeDataInicial &&
                   correspondeDataFinal;

        });

        const totalPaginas = Math.ceil(cardsFiltrados.length / cardsPorPagina);

        if (paginaAtual > totalPaginas) {
            paginaAtual = Math.max(1, totalPaginas);
        }

        const inicio = (paginaAtual - 1) * cardsPorPagina;
        const fim = inicio + cardsPorPagina;

        cards.forEach(function (card) {
            card.style.display = 'none';
        });

        cardsFiltrados.slice(inicio, fim).forEach(function (card) {
            card.style.display = '';
        });

        mensagemVazia.style.display =
            cardsFiltrados.length === 0 ? 'block' : 'none';

        renderizarPaginacao(totalPaginas);
    }

    function renderizarPaginacao(totalPaginas) {

        paginacao.innerHTML = '';

        if (totalPaginas <= 1) {
            return;
        }

        const botaoAnterior = document.createElement('button');
        botaoAnterior.textContent = '‹';
        botaoAnterior.disabled = paginaAtual === 1;

        botaoAnterior.addEventListener('click', function () {
            paginaAtual--;
            aplicarFiltros();
        });

        paginacao.appendChild(botaoAnterior);

        for (let i = 1; i <= totalPaginas; i++) {

            const botao = document.createElement('button');

            botao.textContent = i;

            if (i === paginaAtual) {
                botao.classList.add('ativo');
            }

            botao.addEventListener('click', function () {
                paginaAtual = i;
                aplicarFiltros();
            });

            paginacao.appendChild(botao);
        }

        const botaoProximo = document.createElement('button');
        botaoProximo.textContent = '›';
        botaoProximo.disabled = paginaAtual === totalPaginas;

        botaoProximo.addEventListener('click', function () {
            paginaAtual++;
            aplicarFiltros();
        });

        paginacao.appendChild(botaoProximo);
    }

    botoesStatus.forEach(function (botao) {

        botao.addEventListener('click', function () {

            statusSelecionado = this.dataset.status;
            paginaAtual = 1;

            botoesStatus.forEach(function (item) {
                item.classList.remove('ativo');
            });

            this.classList.add('ativo');

            aplicarFiltros();
        });

    });

    [auditoria, prioridade, bairro, dataInicial, dataFinal]
        .forEach(function (filtro) {

            filtro.addEventListener('change', function () {
                paginaAtual = 1;
                aplicarFiltros();
            });

        });

    aplicarFiltros();

});
</script>