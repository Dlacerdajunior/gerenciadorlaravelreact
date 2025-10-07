<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arquivo;
use App\Models\Conta;
use Illuminate\Support\Facades\Validator;

class ArquivoController extends Controller
{
    public function index(Request $request)
    {
        $arquivos = Arquivo::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->with('conta')->get();

        return response()->json($arquivos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idConta' => 'required|string|exists:contas,idConta',
            'idDocumento' => 'required|string|max:100',
            'tipoArquivo' => 'required|string|in:PDF,TXT,HTML',
            'statusCertidao' => 'required|in:0,1,2,3,4',
            'statusMensagem' => 'nullable|string|max:255',
            'excluido' => 'sometimes|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verifica se a conta pertence ao usuário
        $conta = Conta::where('idConta', $request->idConta)
                      ->where('idUsuario', $request->user()->id)
                      ->first();

        if (!$conta) {
            return response()->json(['error' => 'Conta não pertence ao usuário'], 403);
        }

        $arquivo = Arquivo::create($request->all());

        return response()->json($arquivo, 201);
    }

    public function show(Request $request, $id)
    {
        $arquivo = Arquivo::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->with('conta')->find($id);

        if (!$arquivo) {
            return response()->json(['error' => 'Arquivo não encontrado'], 404);
        }

        return response()->json($arquivo);
    }

    public function update(Request $request, $id)
    {
        $arquivo = Arquivo::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->find($id);

        if (!$arquivo) {
            return response()->json(['error' => 'Arquivo não encontrado ou acesso negado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'statusCertidao' => 'sometimes|required|in:0,1,2,3,4',
            'statusMensagem' => 'nullable|string|max:255',
            'excluido' => 'sometimes|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $arquivo->update($request->all());

        return response()->json($arquivo);
    }

    public function destroy(Request $request, $id)
    {
        $arquivo = Arquivo::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->find($id);

        if (!$arquivo) {
            return response()->json(['error' => 'Arquivo não encontrado ou acesso negado'], 404);
        }

        $arquivo->delete();

        return response()->json(['message' => 'Arquivo deletado com sucesso']);
    }
}