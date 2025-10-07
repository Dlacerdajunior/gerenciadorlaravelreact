<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Robo;
use Illuminate\Support\Facades\Validator;

class RoboController extends Controller
{
    public function index()
    {
        $robos = Robo::all();
        return response()->json($robos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomeRobo' => 'required|string|max:50',
            'observacao' => 'required|string|max:250',
            'ambitoRobo' => 'required|in:1,2,3',
            'arquivoRobo' => 'required|string|max:100',
            'tipoRobo' => 'required|in:1,2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $robo = Robo::create($request->all());

        return response()->json($robo, 201);
    }

    public function show($id)
    {
        $robo = Robo::find($id);
        if (!$robo) {
            return response()->json(['error' => 'Robô não encontrado'], 404);
        }
        return response()->json($robo);
    }

    public function update(Request $request, $id)
    {
        $robo = Robo::find($id);
        if (!$robo) {
            return response()->json(['error' => 'Robô não encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nomeRobo' => 'sometimes|required|string|max:50',
            'observacao' => 'sometimes|required|string|max:250',
            'ambitoRobo' => 'sometimes|required|in:1,2,3',
            'arquivoRobo' => 'sometimes|required|string|max:100',
            'tipoRobo' => 'sometimes|required|in:1,2',
            'ativo' => 'sometimes|boolean',
            'dataInativacao' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $robo->update($request->all());

        return response()->json($robo);
    }

    public function destroy($id)
    {
        $robo = Robo::find($id);
        if (!$robo) {
            return response()->json(['error' => 'Robô não encontrado'], 404);
        }

        $robo->delete();

        return response()->json(['message' => 'Robô deletado com sucesso']);
    }
}