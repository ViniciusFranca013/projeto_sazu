
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAZU — Cadastro do Cidadão</title>

    <!-- Fonte Institucional (Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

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

            <a href="{{ route('posts.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-md bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition">
                &larr; Voltar
            </a>

        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="flex-grow py-8 px-4 sm:px-6">

        <div class="max-w-2xl mx-auto bg-white border border-slate-200 p-6 sm:p-8 rounded-xl shadow-md">

            <div class="border-b border-slate-200 pb-4 mb-6">
                <h1 class="text-2xl font-extrabold text-[#071D41]">
                    Faça seu cadastro
                </h1>

                <p class="text-sm text-slate-700 mt-1">
                    Preencha seus dados pessoais e de endereço para concluir seu cadastro no SAZU.
                </p>
            </div>

            <!-- Erros de validação do Laravel -->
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
            <form id="formulario" action="{{ route('cidadaos.store') }}" method="POST" class="space-y-6">

                @csrf

                <!-- Dados Pessoais -->
                <div class="space-y-4">

                    <h2 class="text-base font-bold text-[#071D41]">
                        Dados Pessoais
                    </h2>

                    <!-- Nome -->
                    <div>
                        <label for="nome" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Nome completo
                        </label>

                        <input type="text"
                               id="nome"
                               name="nome"
                               value="{{ old('nome') }}"
                               required
                               maxlength="60"
                               minlength="5"
                               class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                    </div>

                    <!-- CPF e Data de nascimento -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="cpf" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                CPF
                            </label>

                            <input type="text"
                                   id="cpf"
                                   name="CPF"
                                   value="{{ old('CPF') }}"
                                   placeholder="000.000.000-00"
                                   maxlength="14"
                                   minlength="14"
                                   required
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium placeholder:text-slate-400 border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="data_nascimento" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Data de nascimento
                            </label>

                            <input type="date"
                                   id="data_nascimento"
                                   name="data_nascimento"
                                   value="{{ old('data_nascimento') }}"
                                   required
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                    </div>

                    <!-- Telefone e E-mail -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="telefone" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Telefone
                            </label>

                            <input type="tel"
                                   id="telefone"
                                   name="telefone"
                                   value="{{ old('telefone') }}"
                                   placeholder="(15) 99999-9999"
                                   maxlength="15"
                                   minlength="15"
                                   required
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                E-mail
                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   maxlength="40"
                                   minlength="15"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                    </div>

                </div>

                <!-- Endereço -->
                <div class="border-t border-slate-200 pt-5 space-y-4">

                    <h2 class="text-base font-bold text-[#071D41]">
                        Endereço
                    </h2>

                    <!-- CEP e Número -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="cep" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                CEP
                            </label>

                            <input type="text"
                                   id="cep"
                                   name="cep"
                                   value="{{ old('cep') }}"
                                   placeholder="00000-000"
                                   maxlength="9"
                                   minlength="9"
                                   required
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium placeholder:text-slate-400 border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="numero" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Número
                            </label>

                            <input type="text"
                                   id="numero"
                                   name="numero"
                                   value="{{ old('numero') }}"
                                   required
                                   maxlength="7"
                                   minlength="1"
                                   class="w-full px-3.5 py-2.5 bg-white text-slate-900 font-medium border border-slate-300 rounded-md focus:ring-2 focus:ring-[#1351B4]/20 focus:border-[#1351B4] outline-none transition text-sm">
                        </div>

                    </div>

                    <!-- Rua -->
                    <div>
                        <label for="rua" class="block text-sm font-bold text-[#071D41] mb-1.5">
                            Rua
                        </label>

                        <input type="text"
                               id="rua"
                               name="rua"
                               value="{{ old('rua') }}"
                               required
                               readonly
                               class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none transition text-sm">
                    </div>

                    <!-- Bairro e Cidade -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div>
                            <label for="bairro" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Bairro
                            </label>

                            <input type="text"
                                   id="bairro"
                                   name="Bairro"
                                   value="{{ old('Bairro') }}"
                                   required
                                   readonly
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none transition text-sm">
                        </div>

                        <div>
                            <label for="cidade" class="block text-sm font-bold text-[#071D41] mb-1.5">
                                Cidade
                            </label>

                            <input type="text"
                                   id="cidade"
                                   name="Cidade"
                                   value="{{ old('Cidade') }}"
                                   required
                                   readonly
                                   class="w-full px-3.5 py-2.5 bg-slate-100 text-slate-900 font-medium border border-slate-300 rounded-md outline-none transition text-sm">
                        </div>

                    </div>

                </div>

                <!-- Envio -->
                <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row justify-end gap-3">

                    <a href="{{ route('posts.index') }}"
                       class="inline-flex justify-center items-center px-5 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-semibold text-sm transition">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="inline-flex justify-center items-center bg-[#168821] hover:bg-[#126E1A] text-white font-bold py-2.5 px-6 rounded-md transition duration-200 shadow-sm text-sm cursor-pointer">
                        Completar meu cadastro
                    </button>

                </div>

            </form>

        </div>

    </main>

    <!-- Rodapé Institucional -->
    <footer class="bg-[#071D41] text-white text-xs py-4 px-4 text-center">

        <p class="font-semibold">
            SAZU — Sistema de Auxílio à Zeladoria Urbana
        </p>

        <p class="text-slate-300 mt-0.5">
            Projeto Integrador de Engenharia da Computação — UNISO
        </p>

    </footer>

    <!-- Scripts -->
    <script>

        // CAMPOS DO FORMULÁRIO
        const formulario = document.getElementById("formulario");
        const inputNome = document.getElementById("nome");
        const inputCPF = document.getElementById("cpf");
        const inputTelefone = document.getElementById("telefone");
        const inputCEP = document.getElementById("cep");

        const inputRua = document.getElementById("rua");
        const inputBairro = document.getElementById("bairro");
        const inputCidade = document.getElementById("cidade");


        // IMPEDIR NÚMEROS NO NOME
        inputNome.addEventListener("input", function() {
            this.value = this.value.replace(/[0-9]/g, "");
        });


        // VALIDAÇÃO DO CPF
        function validarCPF() {

            const quantidade = inputCPF.value.replace(/\D/g, "").length;

            if (quantidade > 0 && quantidade < 11) {
                inputCPF.setCustomValidity("Complete o campo");
            } else {
                inputCPF.setCustomValidity("");
            }

        }


        // FORMATAÇÃO DO CPF
        inputCPF.addEventListener("input", function() {

            let cpf = this.value.replace(/\D/g, "").substring(0, 11);

            cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2");
            cpf = cpf.replace(/(\d{3})(\d)/, "$1.$2");
            cpf = cpf.replace(/(\d{3})(\d{1,2})$/, "$1-$2");

            this.value = cpf;

            validarCPF();

        });


        // VALIDAÇÃO DO TELEFONE
        function validarTelefone() {

            const quantidade = inputTelefone.value.replace(/\D/g, "").length;

            if (quantidade > 0 && quantidade < 11) {
                inputTelefone.setCustomValidity("Complete o campo");
            } else {
                inputTelefone.setCustomValidity("");
            }

        }


        // FORMATAÇÃO DO TELEFONE
        inputTelefone.addEventListener("input", function() {

            let telefone = this.value.replace(/\D/g, "").substring(0, 11);

            telefone = telefone.replace(/^(\d{2})(\d)/, "($1) $2");
            telefone = telefone.replace(/(\d{5})(\d)/, "$1-$2");

            this.value = telefone;

            validarTelefone();

        });


        // FORMATAÇÃO DO CEP
        inputCEP.addEventListener("input", function() {

            let cep = this.value.replace(/\D/g, "").substring(0, 8);

            this.setCustomValidity("");

            cep = cep.replace(/^(\d{5})(\d)/, "$1-$2");

            this.value = cep;

        });


        // CONSULTA DO CEP PELO VIACEP
        async function consultarCEP() {

            const cep = inputCEP.value.replace(/\D/g, "");

            inputCEP.setCustomValidity("");

            if (cep.length === 0) {
                return false;
            }

            if (cep.length < 8) {
                inputCEP.setCustomValidity("Complete o campo");
                inputCEP.reportValidity();
                return false;
            }

            try {

                const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
                const dados = await resposta.json();

                if (dados.erro) {

                    inputCEP.setCustomValidity("CEP NÃO ENCONTRADO");
                    inputCEP.reportValidity();

                    return false;
                }

                inputCEP.setCustomValidity("");

                inputRua.value = dados.logradouro || "";
                inputBairro.value = dados.bairro || "";
                inputCidade.value = dados.localidade || "";

                return true;

            } catch (erro) {

                alert("Erro ao consultar o CEP. Tente novamente.");

                return false;

            }

        }


        // CONSULTA O CEP QUANDO O USUÁRIO SAI DO CAMPO
        inputCEP.addEventListener("blur", function() {

            consultarCEP();

        });


        // VALIDAÇÃO ANTES DE ENVIAR O FORMULÁRIO
        formulario.addEventListener("submit", async function(e) {

            e.preventDefault();

            validarCPF();
            validarTelefone();

            const quantidadeCEP = inputCEP.value.replace(/\D/g, "").length;

            if (quantidadeCEP > 0 && quantidadeCEP < 8) {
                inputCEP.setCustomValidity("Complete o campo");
            } else {
                inputCEP.setCustomValidity("");
            }

            if (!formulario.checkValidity()) {

                formulario.reportValidity();

                return;
            }

            // Confere o CEP antes de permitir o envio
            const cepValido = await consultarCEP();

            if (!cepValido) {
                return;
            }

            // Envia o formulário após todas as validações
            formulario.submit();

        });

    </script>

</body>
</html>
