<?php

namespace App\Http\Controllers;

use App\Models\PlantillaInventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ReportDataService;

class PlantillaInventarioController extends Controller
{
    public function index() { return view('plantillas.index', ['plantillas' => PlantillaInventario::withCount('productos')->orderBy('nombre')->get()]); }
    public function create(ReportDataService $reports) { $productos = Producto::with('distribuidor')->where('activo', true)->orderBy('nombre')->get(); return view('plantillas.form', ['plantilla' => null, 'productos' => $productos, 'stocks' => $reports->currentStocks($productos->modelKeys())]); }
    public function store(Request $request) { $data = $this->validateData($request); $productoIds = $data['productos'] ?? []; unset($data['productos']); DB::transaction(function () use ($data, $productoIds) { $plantilla = PlantillaInventario::create($data); $plantilla->productos()->sync($productoIds); }); return redirect()->route('plantillas.index')->with('success', 'Plantilla creada.'); }
    public function edit(PlantillaInventario $plantilla, ReportDataService $reports) { $plantilla->load('productos'); $productos = Producto::with('distribuidor')->where('activo', true)->orderBy('nombre')->get(); return view('plantillas.form', ['plantilla' => $plantilla, 'productos' => $productos, 'stocks' => $reports->currentStocks($productos->modelKeys())]); }
    public function update(Request $request, PlantillaInventario $plantilla) { $data = $this->validateData($request); $productoIds = $data['productos'] ?? []; unset($data['productos']); DB::transaction(function () use ($plantilla, $data, $productoIds) { $plantilla->update($data); $plantilla->productos()->sync($productoIds); }); return redirect()->route('plantillas.index')->with('success', 'Plantilla actualizada.'); }
    public function destroy(PlantillaInventario $plantilla) { $plantilla->delete(); return redirect()->route('plantillas.index')->with('success', 'Plantilla eliminada.'); }
    public function duplicate(PlantillaInventario $plantilla) { $plantilla->load('productos'); $copy = DB::transaction(function () use ($plantilla) { $copy = PlantillaInventario::create(['nombre' => $plantilla->nombre.' (copia)', 'descripcion' => $plantilla->descripcion]); $copy->productos()->sync($plantilla->productos->modelKeys()); return $copy; }); return redirect()->route('plantillas.edit', $copy)->with('success', 'Plantilla duplicada.'); }
    private function validateData(Request $request): array { return $request->validate(['nombre'=>'required|string|max:255','descripcion'=>'nullable|string','productos'=>'sometimes|array','productos.*'=>'integer|distinct|exists:productos,id']); }
}
