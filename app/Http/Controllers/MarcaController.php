<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Http\Requests\MarcaRequest;

class MarcaController extends Controller {

    public function index() {
        return response()->json(Marca::all(), 200);
    }

    public function store(MarcaRequest $request) {
        $marca = Marca::create($request->validated());
        return response()->json($marca, 201);
    }

    public function update(MarcaRequest $request, $id) {
        $marca = Marca::findOrFail($id);
        $marca->update($request->validated());
        return response()->json($marca, 200);
    }

    public function destroy($id) {
        $marca = Marca::findOrFail($id);
        $marca->delete();
        return response()->json(['message' => 'Marca eliminada'], 200);
    }
}