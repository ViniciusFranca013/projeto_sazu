<?php

namespace App\Http\Controllers;

use App\Models\Cidadao;
use App\Models\Ocorrencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OcorrenciaController extends Controller
{
    public function index()
    {
        $ocorrencias = Ocorrencia::latest()->paginate(10);
        return view('cidadaos.index', compact('ocorrencias'));
    }

    public function create()
    {
        return view('ocorrencias.create');
    }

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
            'prioridade_problema' => 'required|max:255',
            'bairro' => 'required|max:255',
            'data_ocorrencia' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'latitude.required' => 'Selecione o local do mapa.',
            'longitude.required' => 'Selecione o local do mapa.',
        ]);

        $nomeArquivo = rand(0, 9999) . '-' . $request->file('foto')->getClientOriginalName();
        $path = $request->file('foto')->storeAs('uploads', $nomeArquivo, 'public');

        $validatedData['foto'] = $path;
        $validatedData['situação'] = 'Em análise';

        $user = auth()->user();
        $cidadao = Cidadao::where('fk_usuario', $user->id)->first();
        $validatedData['FK_CIDADAO_Id_cidadao'] = $cidadao?->Id_cidadao;

        Ocorrencia::create($validatedData);

        return redirect()->route('cidadaos.index')
            ->with('success', 'Ocorrencia registrada com sucesso.');
    }

    public function show(Ocorrencia $ocorrencia)
    {
        return view('ocorrencias.show', compact('ocorrencia'));
    }

    public function imagem(Ocorrencia $ocorrencia)
    {
        if (!$ocorrencia->foto) {
            abort(404);
        }

        if (Storage::disk('public')->exists($ocorrencia->foto)) {
            $disk = Storage::disk('public');
        } elseif (Storage::disk()->exists($ocorrencia->foto)) {
            $disk = Storage::disk();
        } else {
            abort(404);
        }

        return response($disk->get($ocorrencia->foto))
            ->header('Content-Type', $disk->mimeType($ocorrencia->foto))
            ->header('Cache-Control', 'private, no-store');
    }

    public function edit(Ocorrencia $ocorrencia)
    {
        return view('ocorrencias.edit', compact('ocorrencia'));
    }

    public function editAdmin(Ocorrencia $ocorrencia)
    {
        return view('ocorrencias.edit_admin', compact('ocorrencia'));
    }

    public function update(Request $request, Ocorrencia $ocorrencia)
    {
        $validatedData = $request->validate([
            'Tipo_ocorrencia' => 'required|max:255',
            'Rua' => 'required|max:255',
            'Numero' => 'required|max:255',
            'Cidade' => 'required|max:255',
            'CEP' => 'required|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'descricao_problema' => 'required|max:255',
            'prioridade_problema' => 'required|max:255',
            'bairro' => 'required|max:255',
            'situação' => 'required|max:255',
            'data_ocorrencia' => 'required|date',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $fotoAntiga = $ocorrencia->foto;

        if ($request->hasFile('foto')) {
            $nomeFoto = uniqid() . '.' . $request->file('foto')->getClientOriginalExtension();
            $caminhoNovo = $request->file('foto')->storeAs('uploads', $nomeFoto, 'public');
            $validatedData['foto'] = $caminhoNovo;
        }

        $ocorrencia->update($validatedData);

        if ($request->hasFile('foto') && $fotoAntiga) {
            Storage::disk('public')->delete($fotoAntiga);
            Storage::delete($fotoAntiga);
        }

        return redirect()->route('cidadaos.index')
            ->with('success', 'Ocorrencia atualizada com sucesso.');
    }

    public function destroy(Ocorrencia $ocorrencia)
    {
        $ocorrencia->delete();

        return redirect()->route('cidadaos.index')->with('success', 'Ocorrência deletada com sucesso.');
    }
}