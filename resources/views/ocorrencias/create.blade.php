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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!--início do card-->
    <div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">REGISTRAR OCORRÊNCIA</h1>
            <a href="{{ route('cidadaos.index') }}" class="text-gray-600 hover:text-gray-900 underline text-sm transition">Voltar a página</a>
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

        <form action="{{ route('ocorrencias.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
            <div id="erro-localizacao"
                class="hidden bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-md">
                Por favor, selecione a localização da ocorrência no mapa antes de enviar.
            </div>
            @csrf
            <!--1° FORM-->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo Ocorrência</label>
                <select type="text" id="title" name="Tipo_ocorrencia" value="{{ old('Tipo_ocorrencia') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <option value="">Selecione uma opção</option>
                    <option value="Buraco na via" {{ old('Tipo_ocorrencia') == 'Buraco' ? 'selected' : '' }}>Buraco</option>
                    <option value="Queda de árvore" {{ old('Tipo_ocorrencia') == 'Queda de árvore' ? 'selected' : '' }}>Queda de árvore</option>
                    <option value="Luz do poste queimada" {{ old('Tipo_ocorrencia') == 'Luz do poste queimada' ? 'selected' : '' }}>Luz do poste queimada</option>
                    <option value="Acumulo de Lixo" {{ old('Tipo_ocorrencia') == 'Acumulo de Lixo' ? 'selected' : '' }}>Acumulo de lixo</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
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
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                <select type="text" id="prioridade_problema" name="prioridade_problema" value="{{ old('prioridade_problema') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <option value="">Selecione uma opção</option>
                        <option value="Baixa" {{ old('prioridade_problema') == 'Baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="Media" {{ old('prioridade_problema') == 'Media' ? 'selected' : '' }}>Média</option>
                         <option value="Alta" {{ old('prioridade_problema') == 'Alta' ? 'selected' : '' }}>Alta</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
            <input
                    type="text"
                    id="CEP"
                    name="CEP"
                    value="{{ old('CEP') }}"
                    required
                    maxlength="9"
                    placeholder="00000-000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >
            </div>
            

            <!--2° FORM-->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rua</label>
                <input type="text" id="logradouro" name="Rua" value="{{ old('Rua') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"readonly>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Numero</label>
                <input type="text" id="Numero" name="Numero" value="{{ old('Numero') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition" maxlength="5">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition" readonly >
            </div>

            <!--3° FORM-->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                <input type="text" id="localidade" name="Cidade" value="{{ old('Cidade') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition" readonly>
            </div>
            <!--
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Situação</label>
                <input type="text" id="situação" name="situação" value="{{ old('situação') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
            -->

            <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Localização da ocorrência
                    </label>

                <button type="button"
                        id="btn-localizar"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Obter minha localização pelo GPS
                </button>

                <p id="status-localizacao" class="mt-2 text-sm text-gray-600">
                    Clique no botão para informar a localização.
                </p>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

            </div>
                <!-- FIM DA LOCALIZAÇÃO GPS -->
                <!-- MAPA PARA CONFIRMAR A LOCALIZAÇÃO -->

                <div id="mapa-cadastro-ocorrencia"
                    style="height: 350px; width: 100%; border-radius: 8px; margin-top: 15px;">
                </div>

                <p class="mt-2 text-sm text-gray-600">
                    Arraste o marcador ou clique no mapa para ajustar o local da ocorrência.
                </p>

                <input
                    type="text"
                    id="validacao-mapa"
                    required
                    placeholder="Selecione um ponto no mapa"
                    autocomplete="off"
                    class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-md"
                >
            <!-- FIM DO MAPA -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    FOTO
                </label>

                <input
                    type="file"
                    id="FOTO"
                    name="foto"
                    required
                    accept="image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                >

                <!-- ALTERADO: pré-visualização da foto -->
                <div class="mt-3">
                    <img
                        id="preview-foto"
                        src=""
                        alt="Pré-visualização da foto selecionada"
                        class="hidden w-64 h-48 object-cover rounded-lg border border-gray-300 shadow-sm"
                    >
                </div>
            </div>
            
             <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data</label>
                <input type="date" id="data_ocorrencia" name="data_ocorrencia" value="{{ old('data_ocorrencia') }}" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            </div>
             
            <div class="pt-2 flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition duration-200 shadow-sm">
                    Enviar
                </button>
            </div>
        </form>
    </div>
    <!--fim do card-->
   
</body>
</html>

<script>
    document.getElementById('FOTO').addEventListener('change', function(event) {
        const arquivo = event.target.files[0];
        const preview = document.getElementById('preview-foto');

        if (arquivo && arquivo.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(arquivo);
            preview.classList.remove('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
        }
    });
</script>

<script>

const inputCEP = document.getElementById('CEP');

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

    // Se estiver vazio, mantém a validação normal do required
    if (cep.length === 0) {
        this.setCustomValidity('');
        return;
    }

    // Verifica se possui os 8 dígitos
    if (cep.length !== 8) {
        this.setCustomValidity('COMPLETE O CAMPO');
        this.reportValidity();
        return;
    }

    try {
        const resposta = await fetch(
            `https://viacep.com.br/ws/${cep}/json/`
        );

        const dados = await resposta.json();

        // CEP não encontrado
        if (dados.erro) {
            this.setCustomValidity('CEP NÃO ENCONTRADO');
            this.reportValidity();
            return;
        }

        this.setCustomValidity('');

        // Preenche os campos automaticamente
        document.getElementById('logradouro').value = dados.logradouro || '';
        document.getElementById('bairro').value = dados.bairro || '';
        document.getElementById('localidade').value = dados.localidade || '';

    } catch (erro) {
        this.setCustomValidity('ERRO AO CONSULTAR O CEP');
        this.reportValidity();
    }
});

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const campoValidacaoMapa = document.getElementById('validacao-mapa');
    const formulario = document.querySelector('form');
    const botao = document.getElementById('btn-localizar');
    const status = document.getElementById('status-localizacao');
    const campoLatitude = document.getElementById('latitude');
    const campoLongitude = document.getElementById('longitude');
    const elementoMapa = document.getElementById('mapa-cadastro-ocorrencia');

    campoValidacaoMapa.addEventListener('keydown', function(evento) {
            evento.preventDefault();
        });

        campoValidacaoMapa.addEventListener('paste', function(evento) {
            evento.preventDefault();
        });

    if (!elementoMapa || typeof L === 'undefined') {
        if (status) {
            status.textContent = 'Não foi possível carregar o mapa. Verifique sua conexão.';
        }
        return;
    }

    // Centralização inicial: Sorocaba
    const mapa = L.map(elementoMapa).setView([-23.5015, -47.4526], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);

    let marcador = null;

    // Atualiza o marcador e os campos que serão enviados ao Laravel
    function definirLocalizacao(lat, lng) {

    // Preenche as coordenadas
    campoLatitude.value = lat.toFixed(7);
    campoLongitude.value = lng.toFixed(7);

    campoValidacaoMapa.value = 'Localização selecionada';

    // Limpa a mensagem de validação
    campoLatitude.setCustomValidity('');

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
                campoLatitude.setCustomValidity('');

                status.textContent = 'Local ajustado. Confira o ponto antes de cadastrar.';
            });
        }

        status.textContent = 'Local selecionado. Você pode arrastar o marcador ou clicar no mapa para ajustar.';

        mapa.panTo([lat, lng]);
    }

    // Validação para exigir um ponto no mapa
    formulario.addEventListener('submit', function (evento) {
        if (campoLatitude.value === '' || campoLongitude.value === '') {
            evento.preventDefault();

            campoLatitude.setCustomValidity(
                'Selecione a localização da ocorrência no mapa antes de enviar.'
            );

            campoLatitude.reportValidity();
        }
    });

    // Clicar em qualquer lugar do mapa reposiciona o marcador
    mapa.on('click', function (evento) {
        definirLocalizacao(evento.latlng.lat, evento.latlng.lng);
    });

    
    // Solicitar a localização do dispositivo
    if (botao) {
        botao.addEventListener('click', function () {
            if (!navigator.geolocation) {
                status.textContent =
                    'Seu navegador não oferece suporte à localização.';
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

                    // Aceita somente posições melhores que a anterior.
                    if (precisao < melhorPrecisao) {
                        melhorPrecisao = precisao;

                        definirLocalizacao(latitude, longitude);

                        mapa.setView([latitude, longitude], 17);

                       status.textContent = 'Localização encontrada com sucesso';
                    }

                    // Finaliza quando a precisão é boa ou após algumas leituras.
                    if (precisao <= 20) {
                        encerrarBusca(
                            `Localização obtida! Precisão estimada: ${Math.round(precisao)} metros.`
                        );
                    } else if (leiturasRecebidas >= 8) {
                        encerrarBusca(
                            `Localização obtida com precisão estimada de ${Math.round(melhorPrecisao)} metros. ` +
                            'Se necessário, ajuste o marcador manualmente.'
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

            // Evita deixar o GPS ativo indefinidamente.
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


    // Corrige a renderização caso o mapa seja inicializado em um contêiner ainda não visível
    setTimeout(function () {
        mapa.invalidateSize();
    }, 200);
});
</script>
