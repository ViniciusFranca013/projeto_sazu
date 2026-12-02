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
             margin: 0 auto 20px;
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
                <div class="mb-4">
                    <h2 class="text-lg font-extrabold text-[#071D41] mb-0.5">Mapa de Ocorrências</h2>
                    <p class="text-sm text-slate-700 font-medium mb-0">
                        Clique em um marcador para visualizar os detalhes e acessar a edição da ocorrência.
                    </p>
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
            <section class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-lg font-extrabold text-[#071D41] mb-0.5">Relação de Ocorrências</h2>
                    <p class="text-sm text-slate-700 font-medium mb-0">
                        Acompanhe o status, a prioridade, a foto e as ações disponíveis para cada registro.
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 text-sm">
                        <thead class="table-light text-[#071D41]">
                            <tr>
                                <th class="fw-bold">ID</th>
                                <th class="fw-bold">Ocorrência</th>
                                <th class="fw-bold">Situação</th>
                                <th class="fw-bold">Prioridade</th>
                                <th class="fw-bold">Foto</th>
                                <th class="fw-bold">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($ocorrencias_admin) > 0)
                                @foreach ($ocorrencias_admin as $ocorrencia)
                                    <tr>
                                        <td class="fw-bold text-slate-900">
                                            {{ $ocorrencia->Id_reclamacao }}
                                        </td>
                                        <td class="fw-semibold text-slate-900">
                                            {{ $ocorrencia->Tipo_ocorrencia }}
                                        </td>
                                        <td class="fw-medium text-slate-800">
                                            {{ $ocorrencia->situação }}
                                        </td>
                                        <td class="fw-medium text-slate-800">
                                            {{ $ocorrencia->prioridade_problema }}
                                        </td>
                                        <td>
                                            <img
                                                src="{{ route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) }}"
                                                alt="Imagem da ocorrência"
                                                class="thumb-ocorrencia"
                                            >
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('ocorrencias.edit_admin', $ocorrencia->Id_reclamacao) }}"
                                                   class="btn btn-primary btn-sm fw-semibold">
                                                    Mais informações
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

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

                                                    <div class="fonte-modal text-center text-slate-900">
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
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-slate-700 font-semibold">
                                        Nenhuma ocorrência encontrada.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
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

                let corPonto = 'gray';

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
                    <a href="/ocorrencias/${encodeURIComponent(idOcorrencia)}/edit-admin"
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

            let corPonto = 'gray';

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
                                href="/ocorrencias/${encodeURIComponent(idOcorrencia)}/edit-admin"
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