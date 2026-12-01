<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAZU — Editar Ocorrência</title>

<!-- Título da página -->
<title>Visualizar ocorrência</title>

<!-- Fonte Institucional (Public Sans) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
    }

    .fonte-modal {
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        padding-bottom: 12px;
    }

    .status-analise {
        background-color: #fa7c4a;
        color: #ffffff;
        font-weight: 500;
    }

    .status-andamento {
        background-color: #4a7ffa;
        color: #ffffff;
        font-weight: 500;
    }

    .status-realizado {
        background-color: #69d969;
        color: #ffffff;
        font-weight: 500;
    }

    #situação option {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
</style>

<!-- Tailwind, Bootstrap (Modal) e Leaflet -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

<style>
    .status-analise {
        background-color: #B45309 !important;
        color: #FFFFFF !important;
        font-weight: 700 !important;
    }
</style>

<!-- Início do card -->
<div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-lg shadow-md">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold text-gray-900">
            Visualização Ocorrência
        </h1>

        <a href="{{ route('cidadaos.index') }}"
           class="text-gray-600 hover:text-gray-900 underline text-sm transition">
            Voltar à página
        </a>

    </div>

        .status-andamento {
            background-color: #1351B4 !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }

        .status-realizado {
            background-color: #168821 !important;
            color: #FFFFFF !important;
            font-weight: 700 !important;
        }

        #map {
            height: 350px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            z-index: 1;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-[#071D41] font-sans min-h-screen flex flex-col">

    <!-- Faixa Superior Institucional -->
    <div class="h-1.5 w-full bg-gradient-to-r from-[#071D41] via-[#1351B4] to-[#168821]"></div>

    <form action="{{ route('ocorrencias.update', $ocorrencia) }}"
          method="POST"
          class="space-y-6"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- 1° FORM -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo Ocorrência</label>
            <input type="text" id="Tipo_ocorrencia" name="Tipo_ocorrencia"
                value="{{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) }}"
                required readonly
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
            <input type="text" id="descrição_problema" name="descricao_problema"
                value="{{ old('descricao_problema', $ocorrencia->descricao_problema) }}"
                required readonly
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                maxlength="50">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
            <input type="text" id="prioridade_problema" name="prioridade_problema"
                value="{{ old('prioridade_problema', $ocorrencia->prioridade_problema) }}"
                required readonly
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
            <input type="text" id="CEP" name="CEP"
                value="{{ old('CEP', $ocorrencia->CEP) }}"
                required readonly
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                maxlength="9">
        </div>

        <!-- 2° FORM -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rua</label>
            <input type="text" id="title" name="Rua"
                value="{{ old('Rua', $ocorrencia->Rua) }}"
                required readonly
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
        </div>

    <!-- Cabeçalho -->
    <header class="bg-[#071D41] text-white border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-white block leading-none text-decoration-none">
                    SAZU
                </a>

                <span class="text-xs text-slate-300 block mt-1">
                    Sistema de Auxílio à Zeladoria Urbana
                </span>
            </div>

            <a href="{{ route('cidadaos.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-md bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition text-decoration-none">
                &larr; Voltar para o painel
            </a>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="flex-grow py-8 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto bg-white border border-slate-200 p-6 sm:p-8 rounded-xl shadow-md">

            <div class="border-b border-slate-200 pb-4 mb-6">
                <h1 class="text-2xl font-extrabold text-[#071D41] mb-0">
                    Detalhes e Edição da Ocorrência #{{ $ocorrencia->Id_reclamacao }}
                </h1>

                <p class="text-sm text-slate-700 mt-1 mb-0">
                    Confira os dados da ocorrência, ajuste a localização no mapa se necessário e salve as alterações.
                </p>
            </div>

            <!-- Formulário de atualização -->
            <form action="{{ route('ocorrencias.update', $ocorrencia) }}"
                  method="POST"
                  class="space-y-6"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Mantenha aqui os campos anteriores:
                     Tipo de Ocorrência, Descrição, Prioridade,
                     CEP e Rua. -->

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Numero</label>
                    <input type="text" id="Numero" name="Numero"
                        value="{{ old('Numero', $ocorrencia->Numero) }}"
                        required readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        maxlength="5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                    <input type="text" id="bairro" name="bairro"
                        value="{{ old('bairro', $ocorrencia->bairro) }}"
                        required readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <!-- 3° FORM -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                    <input type="text" id="Cidade" name="Cidade"
                        value="{{ old('Cidade', $ocorrencia->Cidade) }}"
                        required readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Situação</label>
                    <input type="text" id="situação" name="situação"
                        value="{{ old('situação', $ocorrencia->situação) }}"
                        required readonly
                        class="valor w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition status-celula">
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6">
                    <p class="font-bold text-sm mb-1">Verifique os campos abaixo antes de salvar:</p>
                    <ul class="list-disc list-inside text-sm font-medium space-y-0.5 mb-0">
                        @foreach(array_unique($errors->all()) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ocorrencias.update', $ocorrencia) }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Tipo e Prioridade -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="title" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Tipo de ocorrência
                        </label>
                        <select id="title"
                                name="Tipo_ocorrencia"
                                required
                                class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                            <option value="">Selecione uma opção</option>
                            <option value="Buraco na via" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Buraco na via' ? 'selected' : '' }}>Buraco na via</option>
                            <option value="Queda de árvore" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Queda de árvore' ? 'selected' : '' }}>Queda de árvore</option>
                            <option value="Luz do poste queimada" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Luz do poste queimada' ? 'selected' : '' }}>Luz do poste queimada</option>
                            <option value="Acumulo de Lixo" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Acumulo de Lixo' ? 'selected' : '' }}>Acúmulo de lixo</option>
                        </select>
                    </div>

                    <div>
                        <label for="prioridade_problema" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Prioridade
                        </label>
                        <select id="prioridade_problema"
                                name="prioridade_problema"
                                required
                                class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                            <option value="">Selecione uma opção</option>
                            <option value="Baixa" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Baixa' ? 'selected' : '' }}>Baixa</option>
                            <option value="Media" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Media' ? 'selected' : '' }}>Média</option>
                            <option value="Alta" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Alta' ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>
                </div>

                <!-- Descrição -->
                <div>
                    <label for="descrição_problema" class="block text-sm font-bold text-[#071D41] mb-1.5">
                        Descrição
                    </label>
                    <input type="text"
                           id="descrição_problema"
                           name="descricao_problema"
                           value="{{ old('descrição_problema', $ocorrencia->descricao_problema) }}"
                           required
                           maxlength="50"
                           class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                </div>

                <!-- Endereço -->
                <div class="border-t border-slate-200 pt-5 space-y-4">
                    <h2 class="text-base font-bold text-[#071D41] mb-0">Endereço</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="CEP" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                CEP
                            </label>
                            <input type="text"
                                   id="CEP"
                                   name="CEP"
                                   value="{{ old('CEP', $ocorrencia->CEP) }}"
                                   required
                                   maxlength="9"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="Numero" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Número
                            </label>
                            <input type="text"
                                   id="Numero"
                                   name="Numero"
                                   value="{{ old('Numero', $ocorrencia->Numero) }}"
                                   required
                                   maxlength="5"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="rua_campo" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Rua
                        </label>
                        <input type="text"
                               id="rua_campo"
                               name="Rua"
                               value="{{ old('Rua', $ocorrencia->Rua) }}"
                               required
                               readonly
                               class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bairro" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Bairro
                            </label>
                            <input type="text"
                                   id="bairro"
                                   name="bairro"
                                   value="{{ old('bairro', $ocorrencia->bairro) }}"
                                   required
                                   readonly
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none text-sm">
                        </div>

                        <div>
                            <label for="Cidade" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Cidade
                            </label>
                            <input type="text"
                                   id="Cidade"
                                   name="Cidade"
                                   value="{{ old('Cidade', $ocorrencia->Cidade) }}"
                                   required
                                   readonly
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none text-sm">
                        </div>
                    </div>
                </div>

                <!-- Situação -->
                <div class="border-t border-slate-200 pt-5">
                    <label for="situação" class="block text-sm font-bold text-[#071D41] mb-1.5">
                        Situação
                    </label>
                    <input type="text"
                           id="situação"
                           name="situação"
                           value="{{ old('situação', $ocorrencia->{'situação'}) }}"
                           required
                           readonly
                           class="valor w-full px-3.5 py-2.5 border border-slate-300 rounded-md outline-none transition status-celula text-sm">
                </div>

                <!-- Mapa de Localização da Ocorrência -->
                <div class="border-t border-slate-200 pt-5">
                    <label class="block text-sm font-bold text-[#071D41] mb-1">
                        Localização da ocorrência
                    </label>
                    <p class="text-sm text-slate-700 font-medium mb-3">
                        Arraste o marcador para corrigir a localização, se necessário.
                    </p>

                    <div id="map"></div>

                    <input type="hidden" id="latitude" name="latitude"
                           value="{{ old('latitude', $ocorrencia->latitude) }}">
                    <input type="hidden" id="longitude" name="longitude"
                           value="{{ old('longitude', $ocorrencia->longitude) }}">
                </div>

                <!-- Foto e Data -->
                <div class="border-t border-slate-200 pt-5 space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Foto da ocorrência
                        </label>

                        <div class="mt-2">
                            <img
                                id="preview-foto"
                                src="{{ $ocorrencia->foto ? route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) : '' }}"
                                alt="Foto da ocorrência"
                                class="{{ $ocorrencia->foto ? '' : 'hidden' }} w-64 h-48 object-cover rounded-lg border border-slate-300 shadow-sm"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="data_ocorrencia" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Data da ocorrência
                        </label>
                        <input type="date"
                               id="data_ocorrencia"
                               name="data_ocorrencia"
                               value="{{ old('data_ocorrencia', $ocorrencia->data_ocorrencia) }}"
                               required
                               readonly
                               class="w-full sm:w-64 px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none text-sm">
                    </div>
                </div>

                <!-- Envio -->
                <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('cidadaos.index') }}"
                       class="inline-flex justify-center items-center px-5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-semibold text-sm transition text-decoration-none">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="inline-flex justify-center items-center bg-[#1351B4] hover:bg-[#0C326F] text-white font-bold py-2.5 px-6 rounded-md transition duration-200 shadow-sm text-sm cursor-pointer">
                        Atualizar ocorrência
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Rodapé Institucional -->
    <footer class="bg-[#071D41] text-white text-xs py-4 px-4 text-center">
        <p class="font-semibold mb-0.5">SAZU — Sistema de Auxílio à Zeladoria Urbana</p>
        <p class="text-slate-300 mb-0">Projeto Integrador de Engenharia da Computação — UNISO</p>
    </footer>

    <!-- Modal de Confirmação de Exclusão -->
    <div
        class="modal fade"
        id="modalExcluir{{ $ocorrencia->Id_reclamacao }}"
        tabindex="-1"
        aria-labelledby="modalLabel{{ $ocorrencia->Id_reclamacao }}"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-red-50 text-red-800 border-bottom">
                    <h1 class="modal-title fs-5 fw-bold" id="modalLabel{{ $ocorrencia->Id_reclamacao }}">
                        Confirmar exclusão
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body py-4">
                    <div class="text-center mb-3">
                        @if ($ocorrencia->foto)
                            <img
                                src="{{ route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) }}"
                                alt="Foto da ocorrência"
                                style="width: 320px; max-width: 100%; height: 220px; object-fit: contain; border-radius: 8px; display: block; margin: 0 auto;"
                                onerror="this.style.display='none';">
                        @endif
                    </div>

                    <div class="fonte-modal text-center text-slate-900">
                        <p class="fw-semibold mb-1">Tem certeza de que deseja excluir esta ocorrência?</p>
                        <strong class="text-danger fs-6">
                            {{ $ocorrencia->Tipo_ocorrencia }}
                        </strong>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <form action="{{ route('ocorrencias.destroy', $ocorrencia->Id_reclamacao) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger fw-bold">
                            Confirmar exclusão
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const inputFoto = document.getElementById('FOTO');
        if (inputFoto) {
            inputFoto.addEventListener('change', function (event) {
                const arquivo = event.target.files[0];
                const preview = document.getElementById('preview-foto');

                if (arquivo && arquivo.type.startsWith('image/') && preview) {
                    preview.src = URL.createObjectURL(arquivo);
                    preview.classList.remove('hidden');
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const campoLatitude = document.getElementById('latitude');
            const campoLongitude = document.getElementById('longitude');

            const latitudeSalva = parseFloat(campoLatitude.value);
            const longitudeSalva = parseFloat(campoLongitude.value);

            const coordenadasValidas =
                campoLatitude.value.trim() !== '' &&
                campoLongitude.value.trim() !== '' &&
                Number.isFinite(latitudeSalva) &&
                Number.isFinite(longitudeSalva) &&
                latitudeSalva >= -90 && latitudeSalva <= 90 &&
                longitudeSalva >= -180 && longitudeSalva <= 180;

            const latitudeInicial = coordenadasValidas ? latitudeSalva : -23.5015;
            const longitudeInicial = coordenadasValidas ? longitudeSalva : -47.4526;

            const mapa = L.map('map').setView(
                [latitudeInicial, longitudeInicial],
                16
            );

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(mapa);

            const marcador = L.marker(
                [latitudeInicial, longitudeInicial],
                { draggable: true }
            ).addTo(mapa);

            function atualizarCoordenadas(latlng) {
                campoLatitude.value = latlng.lat.toFixed(7);
                campoLongitude.value = latlng.lng.toFixed(7);
            }

            atualizarCoordenadas(marcador.getLatLng());

            marcador.on('dragend', function () {
                atualizarCoordenadas(marcador.getLatLng());
            });

            setTimeout(function () {
                mapa.invalidateSize();
            }, 100);
        });
    </script>

    <script>
        const inputSituacao = document.getElementById("situação");

        if (inputSituacao) {
            function atualizarCorStatus() {
                const statusTexto = inputSituacao.value.trim();

                inputSituacao.classList.remove("status-analise", "status-andamento", "status-realizado");

                if (statusTexto === "Em análise") {
                    inputSituacao.classList.add("status-analise");
                } else if (statusTexto === "Reparo em Andamento") {
                    inputSituacao.classList.add("status-andamento");
                } else if (statusTexto === "Reparo Realizado") {
                    inputSituacao.classList.add("status-realizado");
                }
            }

            atualizarCorStatus();
            inputSituacao.addEventListener("input", atualizarCorStatus);
        }
    </script>
</body>
</html>