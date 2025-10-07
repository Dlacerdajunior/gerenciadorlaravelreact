<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArquivoConfiguracao;
use App\Models\Conta;
use App\Models\Robo;
use Illuminate\Support\Facades\Validator;

class ArquivoConfiguracaoController extends Controller
{
    public function index(Request $request)
    {
        $configs = ArquivoConfiguracao::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->with(['conta', 'robo'])->get();

        return response()->json($configs);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idConta' => 'required|string|exists:contas,idConta',
            'idRobo' => 'required|exists:robos,idRobo',
            'periodoConsulta' => 'required|integer|min:1',
            'dataProximaConsulta' => 'nullable|date',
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

        // Verifica se já existe configuração para essa conta + robô (regra: 1=1)
        $existing = ArquivoConfiguracao::where('idConta', $request->idConta)
                                       ->where('idRobo', $request->idRobo)
                                       ->first();

        if ($existing) {
            return response()->json(['error' => 'Já existe configuração para este robô nesta conta'], 409);
        }

        $config = ArquivoConfiguracao::create(array_merge($request->all(), [
            'idUsuario' => $request->user()->id,
            'ativo' => '1',
        ]));

        return response()->json($config, 201);
    }

    public function show(Request $request, $id)
    {
        $config = ArquivoConfiguracao::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->with(['conta', 'robo'])->find($id);

        if (!$config) {
            return response()->json(['error' => 'Configuração não encontrada'], 404);
        }

        return response()->json($config);
    }

    public function update(Request $request, $id)
    {
        $config = ArquivoConfiguracao::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->find($id);

        if (!$config) {
            return response()->json(['error' => 'Configuração não encontrada ou acesso negado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'idRobo' => 'sometimes|required|exists:robos,idRobo',
            'periodoConsulta' => 'sometimes|required|integer|min:1',
            'dataUltimaConsulta' => 'nullable|date',
            'dataProximaConsulta' => 'nullable|date',
            'ativo' => 'sometimes|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $config->update($request->all());

        return response()->json($config);
    }

    public function destroy(Request $request, $id)
    {
        $config = ArquivoConfiguracao::whereHas('conta', function ($query) use ($request) {
            $query->where('idUsuario', $request->user()->id);
        })->find($id);

        if (!$config) {
            return response()->json(['error' => 'Configuração não encontrada ou acesso negado'], 404);
        }

        $config->delete();

        return response()->json(['message' => 'Configuração deletada com sucesso']);
    }
}