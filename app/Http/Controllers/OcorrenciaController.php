<?php

namespace App\Http\Controllers;

use App\Models\Ocorrencia;
use Illuminate\Support\Facades\Storage;
use App\Models\Cidadao;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OcorrenciaController extends Controller
{
    /**
 * Verifica se a ocorrência pertence ao cidadão autenticado.
 */
private function verificarPropriedade(Ocorrencia $ocorrencia)
{
    $user = Auth::user();

    // Administradores podem acessar todas as ocorrências
    if ($user->usertype === 'admin') {
        return;
    }

    // Busca o cidadão vinculado ao usuário logado
    $cidadao = Cidadao::where('fk_usuario', $user->id)->first();

    // Impede o acesso se não existir vínculo ou se a ocorrência for de outra pessoa
    abort_unless(
        $cidadao &&
        (int) $ocorrencia->FK_CIDADAO_Id_cidadao === (int) $cidadao->Id_cidadao,
        403,
        'Você não tem autorização para acessar esta ocorrência.'
    );
}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ocorrencias = Ocorrencia::latest()->paginate(10);
        return view('cidadaos.index', compact('cidadaos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ocorrencias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'Tipo_ocorrencia' => 'required|max:255',
            'Rua' => 'required|max:255',
            'Numero' => 'required|max:255',
            'Cidade' => 'required|max:255',
            'CEP' => 'required|max:255',
           'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'descricao_problema' => 'required|max:255',
            'bairro'=> 'required|max:255',
            'data_ocorrencia' => 'now()->toDateString()|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
                'latitude.required' => 'Selecione o local do mapa.',
                'longitude.required' => 'Selecione o local do mapa.',
            ]);

        
        // Salva a foto no disco padrão configurado pelo Laravel Cloud
        $foto = rand(0,9999) . '-' . $request->file('foto')->getClientOriginalName();

        $path = $request->file('foto')->storeAs('uploads', $foto);

        $validatedData['foto'] = $path;

        $validatedData['situação'] = 'Em análise'; // ALTERADO
        $validatedData['prioridade_problema'] = 'A definir'; // ALTERADO
            $validatedData['data_ocorrencia'] = now()->toDateString();

        $user = auth()->user();
        $id_usuario = $user->id;
        $cidadao = Cidadao::where('fk_usuario', $id_usuario)->first();
        $validatedData['FK_CIDADAO_Id_cidadao'] = $cidadao->Id_cidadao;
        Ocorrencia::create($validatedData);
        return redirect()->route('cidadaos.index')->with('success', 'Ocorrencia registrada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ocorrencia $ocorrencia)
    {
        return view('ocorrencias.show', compact('ocorrencia'));
    }

    public function imagem(Ocorrencia $ocorrencia)
{
    // Recupera a imagem do Bucket privado
    $disk = Storage::disk();

    abort_unless($disk->exists($ocorrencia->foto), 404);

    return response($disk->get($ocorrencia->foto))
        ->header('Content-Type', $disk->mimeType($ocorrencia->foto))
        ->header('Cache-Control', 'private, no-store');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ocorrencia $ocorrencia)
    {
        $this->verificarPropriedade($ocorrencia);
        return view('ocorrencias.edit', compact('ocorrencia'));
    }

   public function editAdmin(Ocorrencia $ocorrencia)
{
    $this->verificarPropriedade($ocorrencia);
    // Busca os dados do cidadão que registrou a ocorrência
    $cidadao = Cidadao::find($ocorrencia->FK_CIDADAO_Id_cidadao);

    return view('ocorrencias.edit_admin', compact('ocorrencia', 'cidadao'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Ocorrencia $ocorrencia)
{
    $this->verificarPropriedade($ocorrencia);
    $validatedData = $request->validate([
        'Tipo_ocorrencia' => 'required|max:255',
        'Rua' => 'required|max:255',
        'Numero' => 'required|max:255',
        'Cidade' => 'required|max:255',
        'CEP' => 'required|max:255',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20048',
        'descricao_problema' => 'required|max:255',
        'prioridade_problema' => 'required|max:255',
        'bairro' => 'required|max:255',
        'situação' =>'required|max:255',
        'data_ocorrencia' => 'required|date',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
    ]);

    // Guarda o caminho da foto antiga
    $fotoAntiga = $ocorrencia->foto;

    // Verifica se foi selecionada uma nova foto
    if ($request->hasFile('foto')) {

        // Cria um nome para a nova foto
        $nomeFoto = uniqid() . '.' .
            $request->file('foto')->getClientOriginalExtension();

        // Salva no disco padrão do ambiente
        $caminhoNovo = $request->file('foto')->storeAs(
            'uploads',
            $nomeFoto
        );

        // Atualiza o caminho da foto no banco
        $validatedData['foto'] = $caminhoNovo;
    }

    // Atualiza os dados da ocorrência
    $ocorrencia->update($validatedData);

    // Exclui a foto antiga se uma nova foi enviada
    if ($request->hasFile('foto') && $fotoAntiga) {
        Storage::delete($fotoAntiga);
    }

    return redirect()->route('cidadaos.index')
        ->with('success', 'Ocorrencia atualizada com sucesso.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ocorrencia $ocorrencia)
    {
        $this->verificarPropriedade($ocorrencia);
        $ocorrencia->delete();

        return redirect()->route('cidadaos.index')->with('success', 'Ocorrência deletada com sucesso.');
    }
}
