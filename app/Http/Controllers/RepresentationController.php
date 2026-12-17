<?php

namespace App\Http\Controllers;

use App\Models\Representation;
use App\Models\Product;
use Illuminate\Http\Request;

class RepresentationController extends Controller
{
    public function getInfoRepresentation(){
        $representations = Representation::select('*')->get();
        
        return view('representation', ["representations" => $representations]);
    }

    public function createRepresentation(Request $request)
    {
        Representation::create([
            'nome' => $request->input('representationName-create')
        ]);

        return response()->json(['message' => 'Representação registrada com sucesso'], 201);
    }

    public function updateRepresentation(Request $request, $id)
    {
        $representation = Representation::findOrFail($id);

        $representation->nome = $request->input('representationName');

        $representation->save();

        return response()->json(['message' => 'Representação alterada com sucesso'], 201);
    }

    public function deleteRepresentation(Request $request)
    {
        $representation = Representation::findOrFail($request->input('id'));

        $produtos = Product::where('representacao_id', $representation->id)->count();
        if ($produtos > 0) {
            return $this->exclusaoBloqueada("Esta representação está em {$produtos} produto(s). Troque a representação deles antes de excluir.");
        }

        return $this->excluirRegistro(fn () => $representation->delete(), 'Representação excluida com sucesso');
    }
}
