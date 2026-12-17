<?php

namespace App\Http\Controllers;

use App\Models\Manufacturer;
use App\Models\Machine;
use App\Models\StoreMachine;
use App\Models\Exploded_machine;
use Illuminate\Http\Request;

class ManufacturersController extends Controller
{
    public function getInfoManufacturers(){
        $manufacturers = Manufacturer::select('*')->orderByDesc('id')->get();
        //return $manufacturers;
        return view('manufacturers', ["manufacturers" => $manufacturers]);
    }

    public function createManufacturer(Request $request)
    {
        Manufacturer::create([
            'nome' => $request->input('manufacturerName-create')
        ]);

        return response()->json(['message' => 'Fabricante registrado com sucesso'], 201);
    }

    public function updateManufacturer(Request $request, $id)
    {
        $manufacturer = Manufacturer::findOrFail($id);

        $manufacturer->nome = $request->input('manufacturerName');

        $manufacturer->save();

        return response()->json(['message' => 'Fabricante alterado com sucesso'], 201);
    }

    public function deleteManufacturer(Request $request)
    {
        $manufacturer = Manufacturer::findOrFail($request->input('id'));

        $usos = Machine::where('fabricante_id', $manufacturer->id)->count()
            + StoreMachine::where('fabricante_id', $manufacturer->id)->count()
            + Exploded_machine::where('fabricante_id', $manufacturer->id)->count();
        if ($usos > 0) {
            return $this->exclusaoBloqueada("Este fabricante está em {$usos} máquina(s)/manual(is). Troque o fabricante delas antes de excluir.");
        }

        return $this->excluirRegistro(fn () => $manufacturer->delete(), 'Fabricante excluida com sucesso');
    }
}
