<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conta;
use Illuminate\Support\Facades\Validator;

class ContaController extends Controller
{
    public function index(Request $request)
    {
        // Cliente só vê suas próprias contas
        $contas = Conta::where('idUsuario', $request->user()->id)->get();
        return response()->json($contas);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idConta' => 'required|string|size:14|unique:contas',
            'tipoDocumento' => 'required|in:1,2',
            'nome' => 'required|string|max:255',
            'fantasia' => 'required|string|max:255',
            'recebimentoEmail' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $conta = Conta::create(array_merge($request->all(), [
            'idUsuario' => $request->user()->id,
            'ativo' => true,
        ]));

        return response()->json($conta, 201);
    }

    public function show(Request $request, $idConta)
    {
        $conta = Conta::where('idConta', $idConta)
                      ->where('idUsuario', $request->user()->id)
                      ->first();

        if (!$conta) {
            return response()->json(['error' => 'Conta não encontrada ou acesso negado'], 404);
        }

        return response()->json($conta);
    }

    public function update(Request $request, $idConta)
    {
        $conta = Conta::where('idConta', $idConta)
                      ->where('idUsuario', $request->user()->id)
                      ->first();

        if (!$conta) {
            return response()->json(['error' => 'Conta não encontrada ou acesso negado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipoDocumento' => 'sometimes|required|in:1,2',
            'nome' => 'sometimes|required|string|max:255',
            'fantasia' => 'sometimes|required|string|max:255',
            'recebimentoEmail' => 'sometimes|required|email',
            'ativo' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $conta->update($request->all());

        return response()->json($conta);
    }

    public function destroy(Request $request, $idConta)
    {
        $conta = Conta::where('idConta', $idConta)
                      ->where('idUsuario', $request->user()->id)
                      ->first();

        if (!$conta) {
            return response()->json(['error' => 'Conta não encontrada ou acesso negado'], 404);
        }

        $conta->delete();

        return response()->json(['message' => 'Conta deletada com sucesso']);
    }
}