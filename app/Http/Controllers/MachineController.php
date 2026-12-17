<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Manufacturer;
use App\Models\Os;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function getInfoMachines(Request $request)
    {
        return $this->listarMaquinas($request, false);
    }

    /** Lista de máquinas com busca, filtro por fabricante e paginação. */
    private function listarMaquinas(Request $request, bool $abrirCadastro)
    {
        $manufactures = Manufacturer::select('*')->orderBy('nome')->get();
        $query = Machine::query();

        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $fabricantesIds = Manufacturer::where('nome', 'like', $like)->pluck('id')->all();
            $query->where(function ($q) use ($like, $termo, $fabricantesIds) {
                $q->where('nomemodelo', 'like', $like)
                    ->orWhere('numeroserie', 'like', $like);
                if (ctype_digit($termo)) {
                    $q->orWhere('id', (int) $termo);
                }
                if ($fabricantesIds) {
                    $q->orWhereIn('fabricante_id', $fabricantesIds);
                }
            });
        }

        // Tipo: fabricante
        $fabricante = $this->filtroOpcao($request, 'fabricante', $manufactures->pluck('id')->all());
        if ($fabricante !== null) {
            $query->where('fabricante_id', $fabricante);
        }

        $getMachines = $this->paginar($query->orderBy('nomemodelo')->orderBy('id'), $request);

        $nomesFabricantes = $manufactures->pluck('nome', 'id');
        foreach ($getMachines as $machine) {
            $machine->fabricante_id = $nomesFabricantes[$machine->fabricante_id] ?? null;
        }

        return view('machine', ["infoMachines" => $getMachines, "manufactures" => $manufactures, "createMachine" => $abrirCadastro]);
    }

    public function createMachine(Request $request)
    {
        Machine::create([
            'nomemodelo' => $request->input('machineNameModelo'),
            'numeroserie' => $request->input('numberSerie'),
            'fabricante_id' => $request->input('manufacturer'),
        ]);

        return response()->json(['message' => 'Máquina registrada com sucesso'], 201);
    }

    public function deleteMachine(Request $request)
    {
        $machine = Machine::findOrFail($request->input('id'));

        $ordens = Os::where('maquina_id', $machine->id)->count();
        if ($ordens > 0) {
            return $this->exclusaoBloqueada("Esta máquina tem {$ordens} ordem(ns) de serviço. Exclua as OS dela antes de excluir a máquina.");
        }

        return $this->excluirRegistro(fn () => $machine->delete(), 'Máquina excluida com sucesso');
    }

    public function updateMachine(Request $request, $id)
    {
        $machine = Machine::findOrFail($id);

        $newNumberSerie = $request->input('numberSerie');

        $existingMachine = Machine::where('numeroserie', $newNumberSerie)
            ->where('id', '<>', $id)
            ->first();

        if ($existingMachine) {
            return response()->json(['message' => 'Número de série já existe em outro registro.'], 400);
        };

        $machine->nomemodelo = $request->input('machineNameModelo');
        $machine->numeroserie = $newNumberSerie;

        if ($request->input('manufacturerNew') != '') {
            $machine->fabricante_id = $request->input('manufacturerNew');
        }

        $machine->save();

        return response()->json(['message' => 'Máquina alterada com sucesso'], 201);
    }

    public function machineSearch(Request $request)
    {
        $searchTerm = $request->input('search');

        // Perform your search logic and return the updated table content
        $infoMachines = Machine::where('numeroserie', 'like', "%$searchTerm%")
            ->orWhere('nomemodelo', 'like', "%$searchTerm%")
            ->get();

        foreach ($infoMachines as $key => $machine) {
            $machine = Manufacturer::select('nome')->where('id', $machine->fabricante_id)->first();

            $infoMachines[$key]['fabricante_id'] = $machine->nome ?? null;
        }
        return $infoMachines;
    }

    public function createMachines(Request $request)
    {
        return $this->listarMaquinas($request, true);
    }

}
