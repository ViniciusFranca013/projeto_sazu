
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body class="bg-gray-100 text-gray-800 font-sans p-6">

    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Início do card -->
    <div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-lg shadow-md">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">REGISTRAR OCORRÊNCIA</h1>

            <a href="{{ route('cidadaos.index') }}"
               class="text-gray-600 hover:text-gray-900 underline text-sm transition">
                Voltar a página
            </a>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside text-sm">
                    @foreach(array_unique($errors->all()) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-ocorrencia"
              action="{{ route('ocorrencias.store') }}"
              method="POST"
              class="space-y-6"
              enctype="multipart/form-data">

            @csrf

            <div id="erro-localizacao"
                 class="hidden bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-md">
                Por favor, selecione a localização da ocorrência no mapa antes de enviar.
            </div>

            <!-- Tipo de ocorrência -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                    Tipo Ocorrência
                </label>

                <select id="title"
                        name="Tipo_ocorrencia"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">

                    <option value="">Selecione uma opção</option>

                    <option value="Buraco na via" {{ old('Tipo_ocorrencia') == 'Buraco na via' ? 'selected' : '' }}>
                        Buraco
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

            <!-- Descrição -->
            <div>
                <label for="descricao_problema" class="block text-sm font-medium text-gray-700 mb-1">
                    Descrição
                </label>

                <textarea
                    id="descricao_problema"
                    name="descricao_problema"
                    required
                    maxlength="139"
                    rows="2"
                    placeholder="Descreva o problema encontrado..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-y"
                >{{ old('descricao_problema') }}</textarea>

                <p id="contador-descricao" class="text-xs text-gray-500 mt-1">
                    0/139 caracteres
                </p>
            </div>

            <!-- CEP -->
            <div>
                <label for="CEP" class="block text-sm font-medium text-gray-700 mb-1">
                    CEP
                </label>

                <input
                    type="text"
                    id="CEP"
                    name="CEP"
                    value="{{ old('CEP') }}"
                    required
                    maxlength="9"
                    inputmode="numeric"
                    placeholder="00000-000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>

            <!-- Rua -->
            <div>
                <label for="logradouro" class="block text-sm font-medium text-gray-700 mb-1">
                    Rua
                </label>

                <input
                    type="text"
                    id="logradouro"
                    name="Rua"
                    value="{{ old('Rua') }}"
                    required
                    readonly
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>

            <!-- Número -->
            <div>
                <label for="Numero" class="block text-sm font-medium text-gray-700 mb-1">
                    Número
                </label>

                <input
                    type="text"
                    id="Numero"
                    name="Numero"
                    value="{{ old('Numero') }}"
                    required
                    maxlength="5"
                    inputmode="numeric"
                    placeholder="Ex.: 120"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>

            <!-- Bairro -->
            <div>
                <label for="bairro" class="block text-sm font-medium text-gray-700 mb-1">
                    Bairro
                </label>

                <input
                    type="text"
                    id="bairro"
                    name="bairro"
                    value="{{ old('bairro') }}"
                    required
                    readonly
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>

            <!-- Cidade -->
            <div>
                <label for="localidade" class="block text-sm font-medium text-gray-700 mb-1">
                    Cidade
                </label>

                <input
                    type="text"
                    id="localidade"
                    name="Cidade"
                    value="{{ old('Cidade') }}"
                    required
                    readonly
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>

            <!-- Localização GPS -->
            <div class="mb-4">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Localização da ocorrência
                </label>

                <button
                    type="button"
                    id="btn-localizar"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition"
                >
                    Obter minha localização pelo GPS
                </button>

                <p id="status-localizacao" class="mt-2 text-sm text-gray-600">
                    Clique no botão para informar a localização.
                </p>

                <input type="hidden"
                       name="latitude"
                       id="latitude"
                       value="{{ old('latitude') }}">

                <input type="hidden"
                       name="longitude"
                       id="longitude"
                       value="{{ old('longitude') }}">

            </div>

            <!-- Mapa -->
            <div
                id="mapa-cadastro-ocorrencia"
                style="height: 350px; width: 100%; border-radius: 8px; margin-top: 15px;"
            ></div>

            <p class="mt-2 text-sm text-gray-600">
                Arraste o marcador ou clique no mapa para ajustar o local da ocorrência.
            </p>

            <!-- Foto -->
            <div>
                <label for="FOTO" class="block text-sm font-medium text-gray-700 mb-1">
                    FOTO
                </label>

                <input
                    type="file"
                    id="FOTO"
                    name="foto"
                    required
                    accept=".jfif,.jpg,.jpeg,.png,.webp,image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >

                <p id="status-foto" class="text-xs text-gray-500 mt-1">
                    Formatos aceitos: JPG, JPEG, PNG, WEBP ou JFIF.
                </p>

                <!-- Pré-visualização -->
                <div class="mt-3">
                    <img
                        id="preview-foto"
                        src=""
                        alt="Pré-visualização da foto selecionada"
                        class="hidden w-64 h-48 object-cover rounded-lg border border-gray-300 shadow-sm"
                    >
                </div>
            </div>

            <!-- Enviar -->
            <div class="pt-2 flex justify-end">
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition duration-200 shadow-sm"
                >
                    Enviar
                </button>
            </div>

        </form>
    </div>
    <!-- Fim do card -->


<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // CAMPOS DO FORMULÁRIO
    // =====================================================

    const formulario = document.getElementById('form-ocorrencia');

    const inputFoto = document.getElementById('FOTO');
    const previewFoto = document.getElementById('preview-foto');
    const statusFoto = document.getElementById('status-foto');

    const campoCep = document.getElementById('CEP');
    const campoNumero = document.getElementById('Numero');
    const campoLogradouro = document.getElementById('logradouro');
    const campoBairro = document.getElementById('bairro');
    const campoLocalidade = document.getElementById('localidade');

    const descricao = document.getElementById('descricao_problema');
    const contadorDescricao = document.getElementById('contador-descricao');

    const campoLatitude = document.getElementById('latitude');
    const campoLongitude = document.getElementById('longitude');

    const botao = document.getElementById('btn-localizar');
    const status = document.getElementById('status-localizacao');
    const erroLocalizacao = document.getElementById('erro-localizacao');

    // =====================================================
    // FORMATAÇÃO DO CEP
    // =====================================================

    function formatarCep(valor) {

        const digitos = String(valor || '')
            .replace(/\D/g, '')
            .slice(0, 8);

        if (digitos.length <= 5) {
            return digitos;
        }

        return digitos.slice(0, 5) + '-' + digitos.slice(5);
    }

    let ultimoCepConsultado = '';
    let dadosUltimoCep = null;
    let consultaCepEmAndamento = false;

    campoCep.addEventListener('input', function () {

        const digitos = this.value.replace(/\D/g, '').slice(0, 8);

        this.value = formatarCep(digitos);

        // Limpa mensagens de validação anteriores
        this.setCustomValidity('');

        // Se o CEP mudou, descarta a consulta anterior
        if (digitos !== ultimoCepConsultado) {
            ultimoCepConsultado = '';
            dadosUltimoCep = null;
        }
    });

    // =====================================================
    // CONSULTA E VALIDAÇÃO DO CEP
    // =====================================================

    async function consultarCep() {

        const cep = campoCep.value.replace(/\D/g, '');

        if (cep.length === 0) {
            campoCep.setCustomValidity('');
            return false;
        }

        if (cep.length !== 8) {
            campoCep.setCustomValidity('CEP INVÁLIDO. COMPLETE OS 8 NÚMEROS.');
            campoCep.reportValidity();
            return false;
        }

        if (cep === ultimoCepConsultado && dadosUltimoCep) {
            return true;
        }

        if (consultaCepEmAndamento) {
            return false;
        }

        consultaCepEmAndamento = true;

        campoCep.setCustomValidity('Aguarde a validação do CEP.');

        try {

            const resposta = await fetch(
                `https://viacep.com.br/ws/${cep}/json/`
            );

            if (!resposta.ok) {
                throw new Error('Falha na consulta');
            }

            const dados = await resposta.json();

            if (dados.erro) {

                campoCep.setCustomValidity('CEP INVÁLIDO. VERIFIQUE OS NÚMEROS.');

                campoLogradouro.value = '';
                campoBairro.value = '';
                campoLocalidade.value = '';

                ultimoCepConsultado = '';
                dadosUltimoCep = null;

                campoCep.reportValidity();

                return false;
            }

            // CEP válido
            campoCep.setCustomValidity('');

            ultimoCepConsultado = cep;
            dadosUltimoCep = dados;

            campoLogradouro.value = dados.logradouro || '';
            campoBairro.value = dados.bairro || '';
            campoLocalidade.value = dados.localidade || '';

            return true;

        } catch (erro) {

            campoCep.setCustomValidity('NÃO FOI POSSÍVEL CONSULTAR O CEP. VERIFIQUE SUA CONEXÃO.');
            campoCep.reportValidity();

            return false;

        } finally {
            consultaCepEmAndamento = false;
        }
    }

    campoCep.addEventListener('blur', consultarCep);

    // =====================================================
    // FORMATAÇÃO DO CAMPO NÚMERO
    // =====================================================

    campoNumero.addEventListener('input', function () {

        this.value = this.value
            .replace(/\D/g, '')
            .slice(0, 5);

        this.setCustomValidity('');
    });

    campoNumero.addEventListener('blur', function () {

        if (this.value.trim() === '') {
            this.setCustomValidity('PREENCHA O NÚMERO.');
        } else {
            this.setCustomValidity('');
        }
    });

    // =====================================================
    // CONTADOR DA DESCRIÇÃO
    // =====================================================

    function atualizarContadorDescricao() {

        const quantidade = descricao.value.length;

        contadorDescricao.textContent = `${quantidade}/139 caracteres`;
    }

    descricao.addEventListener('input', atualizarContadorDescricao);

    atualizarContadorDescricao();

    // =====================================================
    // PRÉ-VISUALIZAÇÃO DA FOTO
    // =====================================================

    inputFoto.addEventListener('change', function (event) {

        const arquivo = event.target.files[0];

        if (!arquivo) {
            previewFoto.src = '';
            previewFoto.classList.add('hidden');
            statusFoto.textContent = 'Formatos aceitos: JPG, JPEG, PNG, WEBP ou JFIF.';
            return;
        }

        if (!arquivo.type.startsWith('image/')) {

            inputFoto.setCustomValidity('SELECIONE UM ARQUIVO DE IMAGEM VÁLIDO.');
            inputFoto.reportValidity();

            inputFoto.value = '';

            previewFoto.src = '';
            previewFoto.classList.add('hidden');

            return;
        }

        inputFoto.setCustomValidity('');

        previewFoto.src = URL.createObjectURL(arquivo);
        previewFoto.classList.remove('hidden');

        statusFoto.textContent = `Arquivo selecionado: ${arquivo.name}`;
    });

    // =====================================================
    // INICIALIZAÇÃO DO MAPA
    // =====================================================

    const elementoMapa = document.getElementById('mapa-cadastro-ocorrencia');

    if (typeof L === 'undefined' || !elementoMapa) {

        status.textContent = 'Não foi possível carregar o mapa. Verifique sua conexão.';

        return;
    }

    const mapa = L.map(elementoMapa).setView([-23.5015, -47.4526], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);

    let marcador = null;

    // =====================================================
    // DEFINIR LOCALIZAÇÃO
    // =====================================================

    function definirLocalizacao(lat, lng) {

        campoLatitude.value = Number(lat).toFixed(7);
        campoLongitude.value = Number(lng).toFixed(7);

        if (marcador) {

            marcador.setLatLng([lat, lng]);

        } else {

            marcador = L.marker([lat, lng], {
                draggable: true
            }).addTo(mapa);

            marcador.on('dragend', function () {

                const ponto = marcador.getLatLng();

                campoLatitude.value = ponto.lat.toFixed(7);
                campoLongitude.value = ponto.lng.toFixed(7);

                status.textContent = 'Local ajustado. Confira o ponto antes de cadastrar.';

                erroLocalizacao.classList.add('hidden');
            });
        }

        status.textContent = 'Local selecionado. Você pode arrastar o marcador ou clicar no mapa para ajustar.';

        erroLocalizacao.classList.add('hidden');

        mapa.panTo([lat, lng]);
    }

    // =====================================================
    // CLIQUE NO MAPA
    // =====================================================

    mapa.on('click', function (evento) {

        definirLocalizacao(
            evento.latlng.lat,
            evento.latlng.lng
        );
    });

    // =====================================================
    // LOCALIZAÇÃO PELO GPS
    // =====================================================

    if (botao) {

        botao.addEventListener('click', function () {

            if (!navigator.geolocation) {

                status.textContent = 'Seu navegador não oferece suporte à localização.';

                return;
            }

            status.textContent = 'Buscando sua localização mais precisa...';

            botao.disabled = true;

            let melhorPrecisao = Infinity;
            let leiturasRecebidas = 0;
            let observadorGPS = null;
            let finalizado = false;

            function encerrarBusca(mensagem) {

                if (finalizado) return;

                finalizado = true;

                if (observadorGPS !== null) {
                    navigator.geolocation.clearWatch(observadorGPS);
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

                        definirLocalizacao(latitude, longitude);

                        mapa.setView([latitude, longitude], 17);

                        status.textContent = 'Localização encontrada com sucesso.';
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

            setTimeout(function () {

                if (finalizado) return;

                if (leiturasRecebidas > 0 && melhorPrecisao < Infinity) {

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

    // =====================================================
    // VALIDAÇÃO ANTES DE ENVIAR
    // =====================================================

    formulario.addEventListener('submit', function (evento) {

        // Verifica o CEP
        const cep = campoCep.value.replace(/\D/g, '');

        if (cep.length !== 8) {

            evento.preventDefault();

            campoCep.setCustomValidity('CEP INVÁLIDO. INFORME OS 8 NÚMEROS.');
            campoCep.reportValidity();

            campoCep.focus();

            return;
        }

        // Verifica a localização
        if (
            campoLatitude.value.trim() === '' ||
            campoLongitude.value.trim() === ''
        ) {

            evento.preventDefault();

            erroLocalizacao.classList.remove('hidden');

            erroLocalizacao.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            status.textContent =
                'Selecione a localização da ocorrência no mapa antes de continuar.';

            return;
        }

        erroLocalizacao.classList.add('hidden');
    });

    // =====================================================
    // RECUPERAR LOCALIZAÇÃO ANTIGA APÓS ERRO DO FORMULÁRIO
    // =====================================================

    if (campoLatitude.value && campoLongitude.value) {

        definirLocalizacao(
            parseFloat(campoLatitude.value),
            parseFloat(campoLongitude.value)
        );

    }

    // Corrigir renderização do mapa
    setTimeout(function () {
        mapa.invalidateSize();
    }, 200);

});
</script>

</body>
</html>
