<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Http\Requests\ProveedorRequest;

class ProveedorController extends Controller {

    public function index() {
        return response()->json(Proveedor::all(), 200);
    }

    public function store(ProveedorRequest $request) {
        $proveedor = Proveedor::create($request->validated());
        return response()->json($proveedor, 201);
    }

    public function update(ProveedorRequest $request, $id) {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update($request->validated());
        return response()->json($proveedor, 200);
    }

    public function destroy($id) {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->delete();
        return response()->json(['message' => 'Proveedor eliminado'], 200);
    }
}