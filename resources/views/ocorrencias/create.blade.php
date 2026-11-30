```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAZU — Registrar Ocorrência</title>

    <!-- Fonte Institucional -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind e Leaflet -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #071D41;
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
                <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-white block leading-none">
                    SAZU
                </a>

                <span class="text-xs text-slate-300 block mt-1">
                    Sistema de Auxílio à Zeladoria Urbana
                </span>
            </div>

            <a href="{{ route('cidadaos.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-md bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition">
                &larr; Voltar para o painel
            </a>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="flex-grow py-8 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto bg-white border border-slate-200 p-6 sm:p-8 rounded-xl shadow-md">

            <div class="border-b border-slate-200 pb-4 mb-6">
                <h1 class="text-2xl font-extrabold text-[#071D41]">
                    Registrar Ocorrência
                </h1>

                <p class="text-sm text-slate-700 mt-1">
                    Preencha as informações do problema urbano, informe o CEP ou marque no mapa e anexe a foto.
                </p>
            </div>

            <!-- Mensagens de erro do Laravel -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6">
                    <p class="font-bold text-sm mb-1">
                        Verifique os campos abaixo antes de continuar:
                    </p>

                    <ul class="list-disc list-inside text-sm font-medium space-y-0.5">
                        @foreach(array_unique($errors->all()) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulário -->
            <form id="form-ocorrencia"
                  action="{{ route('ocorrencias.store') }}"
                  method="POST"
                  class="space-y-6"
                  enctype="multipart/form-data">

                @csrf

                <div id="erro-localizacao"
                     class="hidden bg-red-50 border border-red-300 text-red-800 font-semibold px-4 py-3 rounded-lg text-sm">
                    Por favor, selecione ou confirme a localização da ocorrência no mapa antes de enviar.
                </div>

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

                            <option value="Buraco na via" {{ old('Tipo_ocorrencia') == 'Buraco na via' ? 'selected' : '' }}>
                                Buraco na via
                            </option>

                            <option value="Queda de árvore" {{ old('Tipo_ocorrencia') == 'Queda de árvore' ? 'selected' : '' }}>
                                Queda de árvore
                            </option>

                            <option value="Luz do poste queimada" {{ old('Tipo_ocorrencia') == 'Luz do poste queimada' ? 'selected' : '' }}>
                                Luz do poste queimada
                            </option>

                            <option value="Acumulo de Lixo" {{ old('Tipo_ocorrencia') == 'Acumulo de Lixo' ? 'selected' : '' }}>
                                Acúmulo de lixo
                            </option>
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

                            <option value="Baixa" {{ old('prioridade_problema') == 'Baixa' ? 'selected' : '' }}>
                                Baixa
                            </option>

                            <option value="Media" {{ old('prioridade_problema') == 'Media' ? 'selected' : '' }}>
                                Média
                            </option>

                            <option value="Alta" {{ old('prioridade_problema') == 'Alta' ? 'selected' : '' }}>
                                Alta
                            </option>
                        </select>
                    </div>

                </div>

                <!-- Descrição -->
                <div>
                    <label for="descricao_problema" class="block text-sm font-bold text-[#071D41] mb-1.5">
                        Descrição
                    </label>

                    <textarea id="descricao_problema"
                              name="descricao_problema"
                              required
                              maxlength="139"
                              rows="3"
                              placeholder="Descreva o problema encontrado (até 139 caracteres)..."
                              class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium placeholder:text-slate-400 border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition resize-y text-sm">{{ old('descricao_problema') }}</textarea>
                </div>

                <!-- Endereço -->
                <div class="border-t border-slate-200 pt-5 space-y-4">

                    <h2 class="text-base font-bold text-[#071D41]">
                        Endereço da Ocorrência
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- CEP -->
                        <div>
                            <label for="CEP" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                CEP
                            </label>

                            <input type="text"
                                   id="CEP"
                                   name="CEP"
                                   value="{{ old('CEP') }}"
                                   required
                                   maxlength="9"
                                   inputmode="numeric"
                                   placeholder="00000-000"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium placeholder:text-slate-400 border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                        <!-- Número -->
                        <div>
                            <label for="Numero" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Número
                            </label>

                            <input type="text"
                                   id="Numero"
                                   name="Numero"
                                   value="{{ old('Numero') }}"
                                   required
                                   maxlength="5"
                                   placeholder="Ex.: 120"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium placeholder:text-slate-400 border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                    </div>

                    <!-- Rua -->
                    <div>
                        <label for="logradouro" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Rua
                        </label>

                        <input type="text"
                               id="logradouro"
                               name="Rua"
                               value="{{ old('Rua') }}"
                               required
                               readonly
                               placeholder="Preenchido automaticamente pelo CEP ou mapa"
                               class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium placeholder:text-slate-500 border border-slate-300 rounded-md outline-none text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- Bairro -->
                        <div>
                            <label for="bairro" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Bairro
                            </label>

                            <input type="text"
                                   id="bairro"
                                   name="bairro"
                                   value="{{ old('bairro') }}"
                                   required
                                   readonly
                                   placeholder="Preenchido automaticamente pelo CEP ou mapa"
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium placeholder:text-slate-500 border border-slate-300 rounded-md outline-none text-sm">
                        </div>

                        <!-- Cidade -->
                        <div>
                            <label for="localidade" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Cidade
                            </label>

                            <input type="text"
                                   id="localidade"
                                   name="Cidade"
                                   value="{{ old('Cidade') }}"
                                   required
                                   readonly
                                   placeholder="Preenchido automaticamente pelo CEP ou mapa"
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium placeholder:text-slate-500 border border-slate-300 rounded-md outline-none text-sm">
                        </div>

                    </div>
                </div>

                <!-- Localização GPS e Mapa -->
                <div class="border-t border-slate-200 pt-5">

                    <label class="block text-sm font-bold text-[#071D41] mb-2">
                        Localização no mapa
                    </label>

                    <button type="button"
                            id="btn-localizar"
                            class="px-4 py-2.5 bg-[#1351B4] hover:bg-[#0C326F] text-white font-semibold rounded-md transition text-sm shadow-xs cursor-pointer">
                        Obter minha localização pelo GPS
                    </button>

                    <p id="status-localizacao" class="mt-2 text-sm font-medium text-slate-700">
                        Informe o CEP, clique no botão de GPS ou toque no mapa para definir a localização e preencher o CEP.
                    </p>

                    <input type="hidden"
                           name="latitude"
                           id="latitude"
                           value="{{ old('latitude') }}">

                    <input type="hidden"
                           name="longitude"
                           id="longitude"
                           value="{{ old('longitude') }}">

                    <div id="mapa-cadastro-ocorrencia"
                         class="w-full rounded-lg border border-slate-300 mt-3 z-10"
                         style="height: 350px;">
                    </div>

                    <p class="mt-2 text-xs sm:text-sm text-slate-600 font-medium">
                        Ao consultar o CEP, o mapa se ajusta ao endereço; ao clicar ou arrastar no mapa ou usar o GPS, o CEP e o endereço são preenchidos automaticamente.
                    </p>

                </div>

                <!-- Foto e Data -->
                <div class="border-t border-slate-200 pt-5 space-y-5">

                    <!-- Foto -->
                    <div>
                        <label for="FOTO" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Foto da ocorrência
                        </label>

                        <input type="file"
                               id="FOTO"
                               name="foto"
                               required
                               accept=".jfif,.jpg,.jpeg,.png,.webp,image/*"
                               class="w-full px-3.5 py-2 bg-white text-slate-900 font-medium border border-slate-300 rounded-md file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#1351B4] hover:file:bg-blue-100 focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">

                        <p id="status-foto" class="mt-1.5 text-xs font-medium text-slate-600">
                            Formatos aceitos: JPG, JPEG, PNG, WEBP ou JFIF.
                        </p>

                        <div class="mt-3">
                            <img id="preview-foto"
                                 src=""
                                 alt="Pré-visualização da foto selecionada"
                                 class="hidden w-64 h-48 object-cover rounded-lg border border-slate-300 shadow-sm">
                        </div>
                    </div>

                    <!-- Data -->
                    <div>
                        <label for="data_ocorrencia" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Data da ocorrência
                        </label>

                        <input type="date"
                               id="data_ocorrencia"
                               name="data_ocorrencia"
                               value="{{ old('data_ocorrencia') }}"
                               required
                               class="w-full sm:w-64 px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                    </div>

                </div>

                <!-- Botões -->
                <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a href="{{ route('cidadaos.index') }}"
                       class="inline-flex justify-center items-center px-5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-semibold text-sm transition">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="inline-flex justify-center items-center bg-[#168821] hover:bg-[#126E1A] text-white font-bold py-2.5 px-6 rounded-md transition duration-200 shadow-sm text-sm cursor-pointer">
                        Enviar ocorrência
                    </button>

                </div>

            </form>
        </div>
    </main>

    <!-- Rodapé -->
    <footer class="bg-[#071D41] text-white text-xs py-4 px-4 text-center">
        <p class="font-semibold">
            SAZU — Sistema de Auxílio à Zeladoria Urbana
        </p>

        <p class="text-slate-300 mt-0.5">
            Projeto Integrador de Engenharia da Computação — UNISO
        </p>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Preparação e pré-visualização da imagem -->
    <script>
        async function prepararImagemParaUpload(arquivo) {

            if (!arquivo) return null;

            const nomeLower = (arquivo.name || '').toLowerCase();

            const ehImagemCompativel =
                ['image/jpeg', 'image/png', 'image/webp'].includes(arquivo.type) &&
                !nomeLower.endsWith('.jfif') &&
                arquivo.size <= 1.8 * 1024 * 1024;

            if (ehImagemCompativel) {
                return arquivo;
            }

            return new Promise(function (resolve) {

                const reader = new FileReader();

                reader.onload = function (evento) {

                    const img = new Image();

                    img.onload = function () {

                        const maxLado = 1600;

                        let largura = img.width;
                        let altura = img.height;

                        if (largura > maxLado || altura > maxLado) {

                            if (largura > altura) {
                                altura = Math.round((altura * maxLado) / largura);
                                largura = maxLado;
                            } else {
                                largura = Math.round((largura * maxLado) / altura);
                                altura = maxLado;
                            }
                        }

                        const canvas = document.createElement('canvas');

                        canvas.width = largura;
                        canvas.height = altura;

                        const contexto = canvas.getContext('2d');

                        contexto.drawImage(img, 0, 0, largura, altura);

                        canvas.toBlob(function (blob) {

                            if (!blob) {
                                resolve(arquivo);
                                return;
                            }

                            const baseNome = (arquivo.name || 'ocorrencia')
                                .replace(/\.[^/.]+$/, '');

                            const arquivoConvertido = new File(
                                [blob],
                                `${baseNome}.jpg`,
                                {
                                    type: 'image/jpeg',
                                    lastModified: Date.now()
                                }
                            );

                            resolve(arquivoConvertido);

                        }, 'image/jpeg', 0.85);
                    };

                    img.onerror = function () {
                        resolve(arquivo);
                    };

                    img.src = evento.target.result;
                };

                reader.onerror = function () {
                    resolve(arquivo);
                };

                reader.readAsDataURL(arquivo);
            });
        }

        document.getElementById('FOTO').addEventListener('change', async function (evento) {

            const inputFoto = evento.target;
            const arquivoOriginal = inputFoto.files[0];

            const preview = document.getElementById('preview-foto');
            const statusFoto = document.getElementById('status-foto');

            if (!arquivoOriginal) {

                preview.src = '';
                preview.classList.add('hidden');

                if (preview.dataset.objectUrl) {
                    URL.revokeObjectURL(preview.dataset.objectUrl);
                    delete preview.dataset.objectUrl;
                }

                statusFoto.textContent = 'Formatos aceitos: JPG, JPEG, PNG, WEBP ou JFIF.';

                return;
            }

            if (!arquivoOriginal.type.startsWith('image/')) {

                inputFoto.value = '';

                preview.src = '';
                preview.classList.add('hidden');

                statusFoto.textContent = 'Selecione um arquivo de imagem válido.';

                return;
            }

            statusFoto.textContent = 'Processando imagem para envio...';

            const arquivoPronto = await prepararImagemParaUpload(arquivoOriginal);

            if (!arquivoPronto) {
                statusFoto.textContent = 'Não foi possível processar a imagem.';
                return;
            }

            if (arquivoPronto !== arquivoOriginal && typeof DataTransfer !== 'undefined') {

                const transferencia = new DataTransfer();

                transferencia.items.add(arquivoPronto);

                inputFoto.files = transferencia.files;
            }

            if (preview.dataset.objectUrl) {
                URL.revokeObjectURL(preview.dataset.objectUrl);
            }

            const novaUrl = URL.createObjectURL(arquivoPronto);

            preview.dataset.objectUrl = novaUrl;
            preview.src = novaUrl;
            preview.classList.remove('hidden');

            const tamanhoKB = Math.round(arquivoPronto.size / 1024);

            statusFoto.textContent =
                `Imagem pronta (${arquivoPronto.name} — ${tamanhoKB} KB).`;
        });
    </script>

    <!-- Mapa, GPS e CEP -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const botao = document.getElementById('btn-localizar');
            const status = document.getElementById('status-localizacao');

            const campoLatitude = document.getElementById('latitude');
            const campoLongitude = document.getElementById('longitude');

            const campoCep = document.getElementById('CEP');
            const campoNumero = document.getElementById('Numero');

            const campoLogradouro = document.getElementById('logradouro');
            const campoBairro = document.getElementById('bairro');
            const campoLocalidade = document.getElementById('localidade');

            const elementoMapa = document.getElementById('mapa-cadastro-ocorrencia');

            const formulario = document.getElementById('form-ocorrencia');
            const erroLocalizacao = document.getElementById('erro-localizacao');

            if (!elementoMapa || typeof L === 'undefined') {

                if (status) {
                    status.textContent =
                        'Não foi possível carregar o mapa. Verifique sua conexão.';
                }

                return;
            }

            const mapa = L.map(elementoMapa).setView([-23.5015, -47.4526], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(mapa);

            let marcador = null;

            let ultimoCepConsultado = '';
            let dadosUltimoCep = null;

            let bloqueioBuscaCepPorMapa = false;
            let debounceReversa = null;

            // Formatação do CEP
            function formatarCep(valor) {

                const digitos = String(valor || '')
                    .replace(/\D/g, '')
                    .slice(0, 8);

                if (digitos.length <= 5) {
                    return digitos;
                }

                return `${digitos.slice(0, 5)}-${digitos.slice(5)}`;
            }

            // Preenche endereço usando as coordenadas do mapa
            async function preencherEnderecoPorCoordenadas(lat, lng) {

                clearTimeout(debounceReversa);

                debounceReversa = setTimeout(async function () {

                    try {

                        const url =
                            `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&addressdetails=1`;

                        const resposta = await fetch(url, {
                            headers: {
                                'Accept-Language': 'pt-BR'
                            }
                        });

                        if (!resposta.ok) {
                            throw new Error('Falha na consulta de localização.');
                        }

                        const dados = await resposta.json();

                        const endereco = (dados && dados.address) || {};

                        const ruaDetectada =
                            endereco.road ||
                            endereco.pedestrian ||
                            endereco.residential ||
                            endereco.footway ||
                            '';

                        const bairroDetectado =
                            endereco.suburb ||
                            endereco.neighbourhood ||
                            endereco.city_district ||
                            '';

                        const cidadeDetectada =
                            endereco.city ||
                            endereco.town ||
                            endereco.village ||
                            endereco.municipality ||
                            '';

                        const numeroDetectado = endereco.house_number || '';

                        let cepDetectado = String(endereco.postcode || '')
                            .replace(/\D/g, '')
                            .slice(0, 8);

                        // Busca CEP pelo endereço caso o mapa não retorne um CEP
                        if (!cepDetectado && ruaDetectada && cidadeDetectada) {

                            const ufDetectada =
                                (endereco.state_code || 'SP').toUpperCase().slice(0, 2);

                            const respostaViaCep = await fetch(
                                `https://viacep.com.br/ws/${encodeURIComponent(ufDetectada)}/${encodeURIComponent(cidadeDetectada)}/${encodeURIComponent(ruaDetectada)}/json/`
                            );

                            const listaCep = await respostaViaCep.json();

                            if (
                                Array.isArray(listaCep) &&
                                listaCep.length > 0 &&
                                listaCep[0].cep
                            ) {
                                cepDetectado = String(listaCep[0].cep)
                                    .replace(/\D/g, '')
                                    .slice(0, 8);
                            }
                        }

                        bloqueioBuscaCepPorMapa = true;

                        if (cepDetectado.length === 8) {

                            campoCep.value = formatarCep(cepDetectado);
                            campoCep.setCustomValidity('');

                            ultimoCepConsultado = cepDetectado;

                            try {

                                const respostaDetalhe = await fetch(
                                    `https://viacep.com.br/ws/${cepDetectado}/json/`
                                );

                                const dadosViaCep = await respostaDetalhe.json();

                                if (!dadosViaCep.erro) {

                                    dadosUltimoCep = dadosViaCep;

                                    campoLogradouro.value =
                                        dadosViaCep.logradouro || ruaDetectada || campoLogradouro.value;

                                    campoBairro.value =
                                        dadosViaCep.bairro || bairroDetectado || campoBairro.value;

                                    campoLocalidade.value =
                                        dadosViaCep.localidade || cidadeDetectada || campoLocalidade.value;

                                } else {

                                    if (ruaDetectada) campoLogradouro.value = ruaDetectada;
                                    if (bairroDetectado) campoBairro.value = bairroDetectado;
                                    if (cidadeDetectada) campoLocalidade.value = cidadeDetectada;
                                }

                            } catch (erro) {

                                if (ruaDetectada) campoLogradouro.value = ruaDetectada;
                                if (bairroDetectado) campoBairro.value = bairroDetectado;
                                if (cidadeDetectada) campoLocalidade.value = cidadeDetectada;
                            }

                        } else {

                            if (ruaDetectada) campoLogradouro.value = ruaDetectada;
                            if (bairroDetectado) campoBairro.value = bairroDetectado;
                            if (cidadeDetectada) campoLocalidade.value = cidadeDetectada;
                        }

                        if (campoNumero && !campoNumero.value.trim() && numeroDetectado) {
                            campoNumero.value = String(numeroDetectado).slice(0, 5);
                        }

                        if (cepDetectado.length === 8) {

                            status.textContent =
                                `Localização definida e CEP ${formatarCep(cepDetectado)} preenchido automaticamente.`;

                        } else if (ruaDetectada) {

                            status.textContent =
                                `Localização definida (${ruaDetectada}). Confira o CEP se necessário.`;
                        }

                    } catch (erro) {

                        // A localização continua válida mesmo se a busca do endereço falhar.

                    } finally {

                        setTimeout(function () {
                            bloqueioBuscaCepPorMapa = false;
                        }, 300);
                    }

                }, 250);
            }

            // Define o ponto no mapa
            function definirLocalizacao(
                lat,
                lng,
                zoom = null,
                mensagemCustomizada = null,
                buscarCepReverso = true
            ) {

                const latNum = Number(lat);
                const lngNum = Number(lng);

                if (!Number.isFinite(latNum) || !Number.isFinite(lngNum)) {
                    return;
                }

                campoLatitude.value = latNum.toFixed(7);
                campoLongitude.value = lngNum.toFixed(7);

                if (marcador) {

                    marcador.setLatLng([latNum, lngNum]);

                } else {

                    marcador = L.marker([latNum, lngNum], {
                        draggable: true
                    }).addTo(mapa);

                    marcador.on('dragend', function () {

                        const ponto = marcador.getLatLng();

                        campoLatitude.value = ponto.lat.toFixed(7);
                        campoLongitude.value = ponto.lng.toFixed(7);

                        status.textContent =
                            'Local ajustado. Buscando CEP automaticamente...';

                        preencherEnderecoPorCoordenadas(ponto.lat, ponto.lng);
                    });
                }

                if (erroLocalizacao) {
                    erroLocalizacao.classList.add('hidden');
                }

                status.textContent =
                    mensagemCustomizada || 'Local selecionado. Buscando CEP...';

                if (typeof zoom === 'number') {

                    mapa.setView([latNum, lngNum], zoom);

                } else {

                    mapa.panTo([latNum, lngNum]);
                }

                if (buscarCepReverso) {
                    preencherEnderecoPorCoordenadas(latNum, lngNum);
                }
            }

            // Procura as coordenadas a partir do endereço do CEP
            async function buscarCoordenadasPorEndereco(dadosCep, cepLimpo) {

                const rua =
                    (dadosCep.logradouro || campoLogradouro.value || '').trim();

                const bairro =
                    (dadosCep.bairro || campoBairro.value || '').trim();

                const cidade =
                    (dadosCep.localidade || campoLocalidade.value || '').trim();

                const uf = (dadosCep.uf || 'SP').trim();

                const numero =
                    (campoNumero ? campoNumero.value : '').trim();

                const tentativas = [];

                if (rua && numero && cidade) {
                    tentativas.push(`${rua}, ${numero}, ${cidade}, ${uf}, Brasil`);
                }

                if (rua && cidade) {
                    tentativas.push(`${rua}, ${cidade}, ${uf}, Brasil`);
                }

                if (bairro && cidade) {
                    tentativas.push(`${bairro}, ${cidade}, ${uf}, Brasil`);
                }

                if (cepLimpo) {
                    tentativas.push(`${formatarCep(cepLimpo)}, ${cidade || 'Brasil'}`);
                }

                for (const consulta of tentativas) {

                    try {

                        const url =
                            `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=br&q=${encodeURIComponent(consulta)}`;

                        const resposta = await fetch(url, {
                            headers: {
                                'Accept-Language': 'pt-BR'
                            }
                        });

                        const resultados = await resposta.json();

                        if (Array.isArray(resultados) && resultados.length > 0) {

                            const lat = parseFloat(resultados[0].lat);
                            const lon = parseFloat(resultados[0].lon);

                            if (Number.isFinite(lat) && Number.isFinite(lon)) {

                                const zoomNivel =
                                    (rua && numero) ? 17 : (rua ? 16 : 14);

                                definirLocalizacao(
                                    lat,
                                    lon,
                                    zoomNivel,
                                    'Localização posicionada automaticamente pelo CEP. Ajuste no mapa se necessário.',
                                    false
                                );

                                return true;
                            }
                        }

                    } catch (erro) {

                        // Tenta a próxima consulta de endereço.
                    }
                }

                status.textContent =
                    'Endereço preenchido pelo CEP. Clique no mapa ou use o GPS para marcar o ponto exato.';

                return false;
            }

            // Consulta e valida o CEP
            async function processarCep(forcarBusca = false) {

                if (!campoCep || bloqueioBuscaCepPorMapa) {
                    return;
                }

                const cep = campoCep.value.replace(/\D/g, '');

                if (cep.length === 0) {
                    campoCep.setCustomValidity('');
                    return;
                }

                if (cep.length < 8) {

                    campoCep.setCustomValidity('COMPLETE O CAMPO');
                    campoCep.reportValidity();

                    return;
                }

                if (cep.length !== 8) {
                    return;
                }

                if (
                    !forcarBusca &&
                    cep === ultimoCepConsultado &&
                    dadosUltimoCep
                ) {

                    campoCep.setCustomValidity('');

                    await buscarCoordenadasPorEndereco(dadosUltimoCep, cep);

                    return;
                }

                status.textContent =
                    'Buscando endereço pelo CEP e posicionando no mapa...';

                try {

                    const resposta = await fetch(
                        `https://viacep.com.br/ws/${cep}/json/`
                    );

                    if (!resposta.ok) {
                        throw new Error('Falha ao consultar o CEP.');
                    }

                    const dados = await resposta.json();

                    if (dados.erro) {

                        campoCep.setCustomValidity('CEP NÃO ENCONTRADO');
                        campoCep.reportValidity();

                        status.textContent =
                            'CEP não encontrado. Tente novamente ou marque o local no mapa.';

                        return;
                    }

                    campoCep.setCustomValidity('');

                    ultimoCepConsultado = cep;
                    dadosUltimoCep = dados;

                    campoLogradouro.value = dados.logradouro || '';
                    campoBairro.value = dados.bairro || '';
                    campoLocalidade.value = dados.localidade || '';

                    await buscarCoordenadasPorEndereco(dados, cep);

                } catch (erro) {

                    status.textContent =
                        'Não foi possível consultar o CEP. Verifique sua conexão ou marque o local no mapa.';

                    campoCep.setCustomValidity('ERRO AO CONSULTAR O CEP');
                    campoCep.reportValidity();
                }
            }

            // Máscara do CEP e validação ao sair do campo
            if (campoCep) {

                campoCep.addEventListener('input', function () {

                    if (bloqueioBuscaCepPorMapa) {
                        return;
                    }

                    const digitos = this.value
                        .replace(/\D/g, '')
                        .substring(0, 8);

                    this.value = formatarCep(digitos);

                    this.setCustomValidity('');
                });

                campoCep.addEventListener('blur', function () {

                    const quantidade = this.value.replace(/\D/g, '').length;

                    if (quantidade === 0) {
                        this.setCustomValidity('');
                        return;
                    }

                    if (quantidade < 8) {

                        this.setCustomValidity('COMPLETE O CAMPO');
                        this.reportValidity();

                        return;
                    }

                    this.setCustomValidity('');

                    processarCep(false);
                });
            }

            // Atualiza a localização ao alterar o número
            if (campoNumero) {

                campoNumero.addEventListener('blur', function () {

                    const cep = campoCep
                        ? campoCep.value.replace(/\D/g, '')
                        : '';

                    if (
                        cep.length === 8 &&
                        (campoLogradouro.value || campoLocalidade.value)
                    ) {

                        buscarCoordenadasPorEndereco(
                            dadosUltimoCep || {},
                            cep
                        );
                    }
                });
            }

            // Clique no mapa
            mapa.on('click', function (evento) {

                definirLocalizacao(
                    evento.latlng.lat,
                    evento.latlng.lng,
                    null,
                    'Local selecionado no mapa. Buscando CEP...',
                    true
                );
            });

            // Localização pelo GPS
            if (botao) {

                botao.addEventListener('click', function () {

                    if (!navigator.geolocation) {

                        status.textContent =
                            'Seu navegador não oferece suporte à localização.';

                        return;
                    }

                    status.textContent =
                        'Buscando sua localização mais precisa...';

                    botao.disabled = true;

                    let melhorPrecisao = Infinity;
                    let leiturasRecebidas = 0;
                    let observadorGPS = null;
                    let finalizado = false;
                    let temporizadorGPS = null;

                    function encerrarBusca(mensagem) {

                        if (finalizado) return;

                        finalizado = true;

                        if (observadorGPS !== null) {
                            navigator.geolocation.clearWatch(observadorGPS);
                        }

                        if (temporizadorGPS !== null) {
                            clearTimeout(temporizadorGPS);
                        }

                        status.textContent = mensagem;
                        botao.disabled = false;
                    }

                    observadorGPS = navigator.geolocation.watchPosition(

                        function (posicao) {

                            const latitude = posicao.coords.latitude;
                            const longitude = posicao.coords.longitude;
                            const precisao = posicao.coords.accuracy;

                            leiturasRecebidas++;

                            if (precisao < melhorPrecisao) {

                                melhorPrecisao = precisao;

                                definirLocalizacao(
                                    latitude,
                                    longitude,
                                    17,
                                    'Localização encontrada. Buscando CEP...',
                                    true
                                );
                            }

                            if (precisao <= 20) {

                                encerrarBusca(
                                    `Localização obtida! Precisão estimada: ${Math.round(precisao)} metros.`
                                );

                            } else if (leiturasRecebidas >= 8) {

                                encerrarBusca(
                                    `Localização obtida com precisão estimada de ${Math.round(melhorPrecisao)} metros. Se necessário, ajuste o marcador manualmente.`
                                );
                            }
                        },

                        function (erro) {

                            const mensagens = {
                                1: 'Permissão negada. Autorize a localização no navegador.',
                                2: 'Não foi possível determinar a localização.',
                                3: 'Tempo esgotado. Tente novamente.'
                            };

                            encerrarBusca(
                                mensagens[erro.code] || 'Erro ao obter a localização.'
                            );
                        },

                        {
                            enableHighAccuracy: true,
                            timeout: 30000,
                            maximumAge: 0
                        }
                    );

                    temporizadorGPS = setTimeout(function () {

                        if (finalizado) return;

                        if (
                            leiturasRecebidas > 0 &&
                            melhorPrecisao < Infinity
                        ) {

                            encerrarBusca(
                                `Busca finalizada. Precisão estimada: ${Math.round(melhorPrecisao)} metros.`
                            );

                        } else {

                            encerrarBusca(
                                'Não foi possível obter a localização a tempo. Tente novamente.'
                            );
                        }

                    }, 30000);
                });
            }

            // Impede envio sem localização
            if (formulario) {

                formulario.addEventListener('submit', function (evento) {

                    const latitude = campoLatitude.value.trim();
                    const longitude = campoLongitude.value.trim();

                    if (latitude === '' || longitude === '') {

                        evento.preventDefault();

                        if (erroLocalizacao) {

                            erroLocalizacao.classList.remove('hidden');

                            erroLocalizacao.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }

                        status.textContent =
                            'Selecione ou aguarde a localização da ocorrência no mapa antes de continuar.';
                    }
                });
            }

            // Restaura localização anterior após erro de validação
            if (campoLatitude.value && campoLongitude.value) {

                definirLocalizacao(
                    campoLatitude.value,
                    campoLongitude.value,
                    16,
                    null,
                    false
                );
            }

            // Ajusta o tamanho do mapa
            setTimeout(function () {
                mapa.invalidateSize();
            }, 200);

        });
    </script>

</body>
</html>
```