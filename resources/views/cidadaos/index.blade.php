
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SAZU — Perfil do Cidadão</title>

    <!-- Fonte Institucional (Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #071D41;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Cabeçalho institucional */
        .sazu-topbar {
            background-color: #071D41;
            border-bottom: 4px solid #1351B4;
            color: #FFFFFF;
        }

        .sazu-brand-title {
            color: #FFFFFF;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .sazu-brand-sub {
            color: #CBD5E1;
            font-size: 0.75rem;
        }

        /* Cards */
        .sazu-card {
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(7, 29, 65, 0.05);
        }

        /* Botão principal */
        .sazu-btn-primary {
            background-color: #1351B4;
            border-color: #1351B4;
            color: #FFFFFF;
            font-weight: 600;
        }

        .sazu-btn-primary:hover,
        .sazu-btn-primary:focus {
            background-color: #0C326F;
            border-color: #0C326F;
            color: #FFFFFF;
        }

        /* Imagem da tabela */
        .ocorrencia-thumb {
            width: 120px;
            height: 84px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #CBD5E1;
        }

        /* Imagem do modal */
        .modal-img-preview {
            max-width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
        }

        /* Mapa */
        #mapa-ocorrencias {
            height: 380px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            z-index: 1;
        }

        /* Texto dos modais */
        .fonte-modal {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
        }

        /* Responsividade da tabela */
        @media (max-width: 700px) {
            .ocorrencia-thumb {
                width: 90px;
                height: 68px;
            }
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
    background: #ffffff;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(7, 29, 65, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    transform: scale(0.97);
    transform-origin: center;
}

.ocorrencia-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 14px rgba(7, 29, 65, 0.12);
}

/* Imagem */
.ocorrencia-card img {
    width: 100%;
    height: 255px;
    object-fit: cover;
    display: block;
}

/* Conteúdo */
.ocorrencia-card-conteudo {
    padding: 14px;
    font-size: 13px;
    color: #334155;
}

.ocorrencia-card-conteudo p {
    margin-bottom: 9px;
}

.ocorrencia-card-conteudo strong {
    color: #071D41;
}

/* Botões */
.ocorrencia-card-acoes {
    display: flex;
    gap: 8px;
    margin-top: 14px;
}

.ocorrencia-card-acoes a,
.ocorrencia-card-acoes button {
    flex: 1;
    text-align: center;
    padding: 10px 8px;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.btn-card-info {
    background: #1351B4;
    color: #ffffff;
}

.btn-card-info:hover {
    background: #0C326F;
    color: #ffffff;
}

.btn-card-excluir {
    background: #FEE2E2;
    color: #B91C1C;
}

.btn-card-excluir:hover {
    background: #FECACA;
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

/* Paginação das ocorrências */
.paginacao-ocorrencias {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 30px;
    margin-bottom: 25px;
    flex-wrap: wrap;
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

    </style>
</head>

<body>

    <!-- Barra Superior Institucional -->
    <header class="sazu-topbar py-3">

        <div class="container-fluid px-4 px-lg-5 d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- Logo e identificação -->
            <div class="d-flex flex-column">
               
                <a href="{{ url('/') }}" class="text-decoration-none">
                    <span class="sazu-brand-title fs-4 d-block">
                        SAZU
                    </span>

                     @foreach($cidadaos as $item)

                    <span class="badge bg-light text-dark fw-semibold">
                        Olá, {{ $item->nome }}
                    </span>

                @endforeach

                    
                </a>

                

            </div>

            <!-- Botões do cabeçalho -->
            <div class="d-flex align-items-center flex-wrap gap-2">

               <a href="{{ route('ocorrencias.create') }}"
                class="btn btn-sm btn-warning fw-bold text-dark d-none d-md-inline-block">
                    + Registrar ocorrência
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf

                    <button class="btn btn-sm btn-outline-light fw-semibold" type="submit">
                        Sair da página
                    </button>
                </form>

            </div>

        </div>

    </header>

    <!-- Conteúdo Principal -->
    <main class="container py-4 flex-grow-1">

        <!-- Alertas de Sessão -->
        @if (Session::has('success'))

            <div class="alert alert-success fw-semibold mb-4" role="alert">
                {{ Session::get('success') }}
            </div>

        @endif

        @if (Session::has('fail'))

            <div class="alert alert-danger fw-semibold mb-4" role="alert">
                {{ Session::get('fail') }}
            </div>

        @endif

        <!-- Mapa de Ocorrências -->
        <section class="sazu-card p-4 mb-5">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                <div>

                    <h2 class="h5 fw-bold mb-1" style="color: #071D41;">
                        Mapa de Ocorrências
                    </h2>

                    <p class="text-secondary small mb-0">
                        Visualize os registros georreferenciados e clique nos marcadores para ver os detalhes.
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

                </div>

            </div>

            <div id="mapa-ocorrencias"></div>

        </section>

        <!-- Tabela de Ocorrências do Cidadão -->
        <section class="sazu-card overflow-hidden">

            <!-- Cabeçalho da tabela -->
            <div class="p-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>

                    <h2 class="h5 fw-bold mb-0" style="color: #071D41;">
                        Minhas Ocorrências
                    </h2>

                    <p class="text-secondary small mb-0 mt-1">
                        Acompanhe o status e os detalhes das solicitações registradas.
                    </p>

                </div>

                <a href="{{ route('ocorrencias.create') }}"
                   class="btn sazu-btn-primary btn-sm px-3 py-2">
                    Registrar ocorrência
                </a>

            </div>

            <!-- Tabela responsiva -->
            
<div class="ocorrencias-grid">

    @forelse($ocorrencias as $ocorrencia)

        @php
            $temImagemRota = \Illuminate\Support\Facades\Route::has('ocorrencias.imagem');

            $urlImagem = $temImagemRota
                ? route('ocorrencias.imagem', $ocorrencia->Id_reclamacao)
                : (!empty($ocorrencia->foto)
                    ? asset('storage/' . $ocorrencia->foto)
                    : null);
        @endphp

        <article class="ocorrencia-card">

            {{-- Foto --}}
            @if($urlImagem)
                <img
                    src="{{ $urlImagem }}"
                    alt="Foto da ocorrência"
                >
            @else
                <div style="height:185px; display:flex; align-items:center; justify-content:center; background:#F1F5F9; color:#64748B;">
                    Foto não disponível
                </div>
            @endif

            {{-- Informações --}}
            <div class="ocorrencia-card-conteudo">

                <p>
                    <strong>ID:</strong>
                    #{{ $ocorrencia->Id_reclamacao }}
                </p>

                <p>
                    <strong>Ocorrência:</strong>
                    {{ $ocorrencia->Tipo_ocorrencia }}
                </p>

                <p>
                    <strong>Situação:</strong>
                  {{ $ocorrencia->{'situação'} }}
                </p>

                <p>
                    <strong>Prioridade:</strong>
                    {{ $ocorrencia->prioridade_problema }}
                </p>

                <p>
                    <strong>Data:</strong>
                    {{ $ocorrencia->data_ocorrencia
                        ? \Carbon\Carbon::parse($ocorrencia->data_ocorrencia)->format('d/m/Y')
                        : 'Não informada' }}
                </p>

                {{-- Ações --}}
                <div class="ocorrencia-card-acoes">

                    <a
                        href="{{ route('ocorrencias.edit', $ocorrencia->Id_reclamacao) }}"
                        class="btn-card-info"
                    >
                        Mais informações
                    </a>

                    

                </div>

            </div>
        </article>

        {{-- Modal de exclusão --}}
        <div
            class="modal fade"
            id="modalExcluir{{ $ocorrencia->Id_reclamacao }}"
            tabindex="-1"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Excluir ocorrência
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>

                    <div class="modal-body">
                        Tem certeza de que deseja excluir esta ocorrência?
                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancelar
                        </button>

                        <form
                            action="{{ route('ocorrencias.destroy', $ocorrencia->Id_reclamacao) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Confirmar exclusão
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    @empty

        <div class="text-center py-5" style="grid-column: 1 / -1;">
            <h5>Nenhuma ocorrência encontrada</h5>
            <p class="text-muted">
                Você ainda não registrou nenhuma ocorrência.
            </p>
        </div>

    @endforelse

</div>

<div id="paginacao-ocorrencias"
     class="paginacao-ocorrencias">
</div>

<div id="nenhuma-ocorrencia-filtrada"
     class="text-center py-5 text-secondary fw-semibold"
     style="display: none;">
    Nenhuma ocorrência encontrada.
</div>


        </section>

    </main>

    <!-- Rodapé Institucional -->
    <footer class="py-3 px-4 text-center text-light small" style="background-color: #071D41;">

        <div class="container">

            <span class="fw-bold">
                SAZU — Sistema de Auxílio à Zeladoria Urbana
            </span>

            <span class="mx-2 text-secondary">|</span>

            <span class="text-secondary">
                Projeto Integrador de Engenharia da Computação — UNISO
            </span>

        </div>

    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Mapa de Ocorrências -->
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

            // Ocorrências recebidas do Controller
            const ocorrencias = @json($ocorrenciasMapa ?? []);

            // Rota de exibição das imagens
            const rotaImagemBase = @json(
                \Illuminate\Support\Facades\Route::has('ocorrencias.imagem')
                    ? route('ocorrencias.imagem', ['ocorrencia' => '__ID__'])
                    : ''
            );

            // Proteção dos textos apresentados nos cards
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

            // Percorre as ocorrências
            ocorrencias.forEach(function (ocorrencia) {

                const latitude = Number(ocorrencia.latitude);
                const longitude = Number(ocorrencia.longitude);

                // Ignora coordenadas inválidas
                if (
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude) ||
                    latitude < -90 || latitude > 90 ||
                    longitude < -180 || longitude > 180 ||
                    (latitude === 0 && longitude === 0)
                ) {
                    return;
                }

                // Identifica a prioridade
                // Identifica a prioridade
const prioridade = String(
    ocorrencia.prioridade_problema ?? ''
)
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .trim()
    .toLowerCase();

// Identifica a situação
const situacao = String(
    ocorrencia['situação'] ?? ''
)
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .trim()
    .toLowerCase();

// Define a cor padrão do marcador
let corPonto = 'grey';

// Define a cor conforme a prioridade
if (prioridade === 'a definir' || situacao === 'a definir') {

    corPonto = 'grey';

} else if (prioridade.includes('alta')) {

    corPonto = 'red';

} else if (prioridade.includes('media')) {

    corPonto = 'gold';

} else if (prioridade.includes('baixa')) {

    corPonto = 'blue';

}
                // Marcador Leaflet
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

                // Identificador da ocorrência
                const idOcorrencia =
                    ocorrencia.id_reclamacao ??
                    ocorrencia.Id_reclamacao;

                // Foto da ocorrência
                let fotoHTML = '';

                if (ocorrencia.foto && idOcorrencia && rotaImagemBase) {

                    const caminhoFoto = rotaImagemBase.replace(
                        '__ID__',
                        encodeURIComponent(idOcorrencia)
                    );

                    fotoHTML = `
                        <img
                            src="${escaparHTML(caminhoFoto)}"
                            alt="Foto da ocorrência"
                            style="
                                width:100%;
                                height:130px;
                                object-fit:cover;
                                display:block;
                                border-radius:8px 8px 0 0;
                            "
                            onerror="this.style.display='none';"
                        >
                    `;

                } else {

                    fotoHTML = `
                        <div style="
                            height:90px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            background:#F1F5F9;
                            color:#475569;
                            font-size:12px;
                            font-weight:600;
                        ">
                            Foto não disponível
                        </div>
                    `;

                }

                // Formatação da data
                let dataFormatada = 'Não informada';

                if (ocorrencia.data_ocorrencia) {

                    const data = String(ocorrencia.data_ocorrencia).split(' ')[0];

                    const partes = data.split('-');

                    dataFormatada = partes.length === 3
                        ? `${partes[2]}/${partes[1]}/${partes[0]}`
                        : data;

                }

                // Card do marcador
                const card = `

                    <div style="
                        display:block;
                        width:240px;
                        max-width:100%;
                        color:#0F172A;
                        font-family:'Public Sans',Arial,sans-serif;
                    ">

                        ${fotoHTML}

                        <div style="padding:10px 12px; font-size:13px;">

                            <p style="margin:4px 0;">
                                <strong>Tipo:</strong>
                                ${escaparHTML(ocorrencia.Tipo_ocorrencia)}
                            </p>

                            <p style="margin:4px 0;">
                                <strong>Prioridade:</strong>
                                ${escaparHTML(ocorrencia.prioridade_problema)}
                            </p>

                            <p style="margin:4px 0;">
                                <strong>Situação:</strong>
                                ${escaparHTML(ocorrencia['situação'])}
                            </p>

                            <p style="margin:4px 0;">
                                <strong>Data:</strong>
                                ${escaparHTML(dataFormatada)}
                            </p>

                        </div>

                    </div>

                `;

                // Abre o card ao clicar no marcador
                marcador.bindPopup(card, {

                    maxWidth: 250,

                    minWidth: 220

                });

            });

            // Corrige o tamanho do mapa após a renderização
            setTimeout(function () {
                mapa.invalidateSize();
            }, 100);

        });


document.addEventListener('DOMContentLoaded', function () {

    const cards = Array.from(
        document.querySelectorAll('.ocorrencia-card')
    );

    const paginacao = document.getElementById('paginacao-ocorrencias');
    const mensagemVazia = document.getElementById('nenhuma-ocorrencia-filtrada');

    const cardsPorPagina = 6;

    let paginaAtual = 1;

    function aplicarPaginacao() {

        const totalPaginas = Math.ceil(cards.length / cardsPorPagina);

        const inicio = (paginaAtual - 1) * cardsPorPagina;
        const fim = inicio + cardsPorPagina;

        cards.forEach(function (card) {
            card.style.display = 'none';
        });

        cards.slice(inicio, fim).forEach(function (card) {
            card.style.display = '';
        });

        mensagemVazia.style.display =
            cards.length === 0 ? 'block' : 'none';

        renderizarPaginacao(totalPaginas);
    }

    function renderizarPaginacao(totalPaginas) {

        paginacao.innerHTML = '';

        if (totalPaginas <= 1) {
            return;
        }

        // Botão anterior
        const botaoAnterior = document.createElement('button');

        botaoAnterior.textContent = '‹';
        botaoAnterior.disabled = paginaAtual === 1;

        botaoAnterior.addEventListener('click', function () {
            paginaAtual--;
            aplicarPaginacao();
        });

        paginacao.appendChild(botaoAnterior);

        // Números das páginas
        for (let i = 1; i <= totalPaginas; i++) {

            const botao = document.createElement('button');

            botao.textContent = i;

            if (i === paginaAtual) {
                botao.classList.add('ativo');
            }

            botao.addEventListener('click', function () {
                paginaAtual = i;
                aplicarPaginacao();
            });

            paginacao.appendChild(botao);
        }

        // Botão próximo
        const botaoProximo = document.createElement('button');

        botaoProximo.textContent = '›';
        botaoProximo.disabled = paginaAtual === totalPaginas;

        botaoProximo.addEventListener('click', function () {
            paginaAtual++;
            aplicarPaginacao();
        });

        paginacao.appendChild(botaoProximo);
    }

    aplicarPaginacao();

});


    </script>

</body>
</html>
