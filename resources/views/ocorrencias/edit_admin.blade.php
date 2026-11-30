<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAZU — Editar Ocorrência (Administração)</title>

    <!-- Fonte Institucional (Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind, Bootstrap (Modal) & Leaflet -->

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


       .status-analise {
    background-color: #B45309 !important;
    color: #FFFFFF !important;
    font-weight: 700 !important;
}

.status-andamento {
    background-color: #1351B4 !important;
    color: #FFFFFF !important;
    font-weight: 700 !important;
}

   <!-- Início do card -->
<div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-lg shadow-md">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            OCORRÊNCIA # {{ $ocorrencia->Id_reclamacao }}
        </h1>

        <a href="{{ route('cidadaos.index') }}"
           class="text-gray-600 hover:text-gray-900 underline text-sm transition">
            Voltar a página
        </a>
    </div>

    <div>
        <label>Nome:</label>
        <input type="text"
               value="{{ $cidadao->nome ?? 'Não informado' }}"
               readonly>
    </div>

    <div>
        <label>CPF</label>
        <input type="text"
               value="{{ $cidadao->CPF ?? 'Não informado' }}"
               readonly>
    </div>

    <div>
        <label>Telefone</label>
        <input type="text"
               value="{{ $cidadao->telefone ?? 'Não informado' }}"
               readonly>
    </div>

    <!-- Os demais campos da ocorrência continuam abaixo -->



       

.status-realizado {
    background-color: #168821 !important;
    color: #FFFFFF !important;
    font-weight: 700 !important;
}

#situação option {
    background-color: #FFFFFF !important;
    color: #0F172A !important;
    font-weight: 600;
}
<form action="{{ route('ocorrencias.update', $ocorrencia) }}"
      method="POST"
      class="space-y-6"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <!-- 1º FORM: Tipo de ocorrência -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Tipo Ocorrência
        </label>

        <select id="title"
                name="Tipo_ocorrencia"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">

            <option value="">Selecione uma opção</option>

            <option value="Buraco na via" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Buraco na via' ? 'selected' : '' }}>
                Buraco
            </option>

            <option value="Queda de árvore" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Queda de árvore' ? 'selected' : '' }}>
                Queda de árvore
            </option>

            <option value="Luz do poste queimada" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Luz do poste queimada' ? 'selected' : '' }}>
                Luz do poste queimada
            </option>

            <option value="Acumulo de Lixo" {{ old('Tipo_ocorrencia', $ocorrencia->Tipo_ocorrencia) == 'Acumulo de Lixo' ? 'selected' : '' }}>
                Acúmulo de lixo
            </option>
        </select>
    </div>

    <!-- Descrição -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Descrição
        </label>

        <input type="text"
               id="descricao_problema"
               name="descricao_problema"
               value="{{ old('descricao_problema', $ocorrencia->descricao_problema) }}"
               required
               maxlength="50"
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
    </div>

    <!-- Prioridade -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Prioridade
        </label>

        <select id="prioridade_problema"
                name="prioridade_problema"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">

            <option value="">Selecione uma opção</option>

            <option value="Baixa" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Baixa' ? 'selected' : '' }}>
                Baixa
            </option>

            <option value="Media" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Media' ? 'selected' : '' }}>
                Média
            </option>

            <option value="Alta" {{ old('prioridade_problema', $ocorrencia->prioridade_problema) == 'Alta' ? 'selected' : '' }}>
                Alta
            </option>
        </select>
    </div>

    <!-- CEP -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            CEP
        </label>

        <input type="text"
               id="CEP"
               name="CEP"
               value="{{ old('CEP', $ocorrencia->CEP) }}"
               required
               maxlength="9"
               placeholder="00000-000"
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
    </div>

    <!-- 2º FORM: Rua -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Rua
        </label>

        <input type="text"
               id="logradouro"
               name="Rua"
               value="{{ old('Rua', $ocorrencia->Rua) }}"
               required
               readonly
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
    </div>

    <!-- Continue com os demais campos do formulário -->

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

    <!-- Cabeçalho -->
    <header class="bg-[#071D41] text-white border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>

                <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-white block leading-none text-decoration-none">
                    SAZU
                </a>
                <span class="text-xs text-slate-300 block mt-1">
                    Sistema de Auxílio à Zeladoria Urbana — Gestão de Ocorrências
                </span>

                <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                <input type="text" id="localidade" name="Cidade" value="{{ old('Cidade', $ocorrencia->Cidade) }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"readonly>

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
            <div class="border-b border-slate-200 pb-4 mb-6 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#071D41] mb-0">
                        Editar Ocorrência #{{ $ocorrencia->Id_reclamacao }}
                    </h1>
                    <p class="text-sm text-slate-700 mt-1 mb-0">
                        Atualize os dados da ocorrência, a situação do atendimento, a localização no mapa ou a foto.
                    </p>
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

                <!-- Situação do Atendimento -->
                <div class="border-t border-slate-200 pt-5">
                    <label for="situação" class="block text-sm font-bold text-[#071D41] mb-1.5">
                        Situação
                    </label>
                    <select id="situação"
                            name="situação"
                            required
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md status-celula text-sm outline-none transition">
                        <option value="Em análise"
                            @selected(old('situação', $ocorrencia->{'situação'}) == 'Em análise')>
                            Em análise
                        </option>
                        <option value="Reparo em Andamento"
                            @selected(old('situação', $ocorrencia->{'situação'}) == 'Reparo em Andamento')>
                            Reparo em Andamento
                        </option>
                        <option value="Reparo Realizado"
                            @selected(old('situação', $ocorrencia->{'situação'}) == 'Reparo Realizado')>
                            Reparo Realizado
                        </option>
                    </select>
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
                        <label for="FOTO" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Foto da ocorrência
                        </label>
                        <input type="file"
                               id="FOTO"
                               name="foto"
                               accept=".jfif,.jpg,.jpeg,.png,.webp,image/*"
                               class="w-full px-3.5 py-2 bg-white text-slate-900 font-medium border border-slate-300 rounded-md file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#1351B4] hover:file:bg-blue-100 focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">

                        <div class="mt-3">
                            <img
                                id="preview-foto"
                                src="{{ $ocorrencia->foto ? route('ocorrencias.imagem', $ocorrencia->Id_reclamacao) : '' }}"
                                alt="Pré-visualização da foto da ocorrência"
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

                <!-- Ações -->
                <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <button
                        type="button"
                        class="inline-flex justify-center items-center bg-red-700 hover:bg-red-800 text-white font-bold py-2.5 px-5 rounded-md transition duration-200 shadow-sm text-sm cursor-pointer"
                        data-bs-toggle="modal"
                        data-bs-target="#modalExcluir{{ $ocorrencia->Id_reclamacao }}">
                        Excluir ocorrência
                    </button>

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
                                style="width: 320px; max-width: 100%; height: 220px; object-fit: contain; border-radius: 8px; display: block; margin: 0 auto;">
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
        document.getElementById('FOTO').addEventListener('change', function (event) {
            const arquivo = event.target.files[0];
            const preview = document.getElementById('preview-foto');

            if (arquivo && arquivo.type.startsWith('image/')) {
                preview.src = URL.createObjectURL(arquivo);
                preview.classList.remove('hidden');
            }
        });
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

<script>
    // Atualização das cores do campo Situação
    if (inputSituacao) {
        function atualizarCorStatus() {
            const statusTexto = inputSituacao.value.trim();

            inputSituacao.classList.remove(
                "status-analise",
                "status-andamento",
                "status-realizado"
            );

            if (statusTexto === "Em análise") {
                inputSituacao.classList.add("status-analise");
            } else if (statusTexto === "Reparo em Andamento") {
                inputSituacao.classList.add("status-andamento");
            } else if (statusTexto === "Reparo Realizado") {
                inputSituacao.classList.add("status-realizado");
            }
        }

        atualizarCorStatus();
        inputSituacao.addEventListener("change", atualizarCorStatus);
        inputSituacao.addEventListener("input", atualizarCorStatus);
    }
</script>

<!-- Validação e formatação do CEP -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputCEP = document.getElementById('CEP');

    // Verifica se o campo CEP existe
    if (!inputCEP) return;

    // Formatação automática e bloqueio de letras
    inputCEP.addEventListener('input', function () {

        let cep = this.value.replace(/\D/g, '');

        cep = cep.substring(0, 8);

        if (cep.length > 5) {
            cep = cep.substring(0, 5) + '-' + cep.substring(5);
        }

        this.value = cep;

        // Limpa mensagens anteriores
        this.setCustomValidity('');
    });

    // Consulta e validação do CEP
    inputCEP.addEventListener('blur', async function () {

        const cep = this.value.replace(/\D/g, '');

        if (cep.length === 0) {
            this.setCustomValidity('');
            return;
        }

        if (cep.length !== 8) {
            this.setCustomValidity('COMPLETE O CAMPO');
            this.reportValidity();
            return;
        }

        try {

            const resposta = await fetch(
                `https://viacep.com.br/ws/${cep}/json/`
            );

            if (!resposta.ok) {
                throw new Error('Falha na consulta');
            }

            const dados = await resposta.json();

            if (dados.erro) {
                this.setCustomValidity('CEP NÃO ENCONTRADO');
                this.reportValidity();
                return;
            }

            this.setCustomValidity('');

            // Preenche os campos do formulário
            document.getElementById('logradouro').value = dados.logradouro || '';
            document.getElementById('bairro').value = dados.bairro || '';
            document.getElementById('localidade').value = dados.localidade || '';

        } catch (erro) {

            this.setCustomValidity('ERRO AO CONSULTAR O CEP');
            this.reportValidity();

        }

    });

});
</script>

</body>
</html>