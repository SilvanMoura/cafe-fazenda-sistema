<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Representation;
use App\Models\Product_os;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getInfoProducts(Request $request)
    {
        $query = Product::query();

        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $query->where(function ($q) use ($like, $termo) {
                $q->where('nome', 'like', $like)
                    ->orWhere('tags', 'like', $like)
                    ->orWhere('descricao', 'like', $like);
                if (ctype_digit($termo)) {
                    $q->orWhere('id', (int) $termo);
                }
            });
        }

        // Tipo: representação do produto
        $representacoes = Representation::orderBy('nome')->get();
        $representacao = $this->filtroOpcao($request, 'representacao', $representacoes->pluck('id')->all());
        if ($representacao !== null) {
            $query->where('representacao_id', $representacao);
        }

        $infosProducts = $this->paginar($query->orderBy('nome')->orderBy('id'), $request);

        return view('products', ['infoProducts' => $infosProducts, 'representacoes' => $representacoes]);
    }

    public function viewProducts($id)
    {
        $infoProduct = Product::select('*')->where('id', $id)->get();
        foreach ($infoProduct as $chave => $valor) {
            $representation = Representation::select('nome')->where('id', $valor['representacao_id'])->first();
            $infoProduct[$chave]['nome_representacao'] = $representation->nome;
        }

        return view('viewProducts', ['infoProduct' => $infoProduct]);
    }

    public function editProducts($id)
    {
        $infoProduct = Product::select('*')->where('id', $id)->get();
        foreach ($infoProduct as $chave => $valor) {
            $representation = Representation::select('*')->get();
            $representationName = Representation::select('nome')->where('id', $valor['representacao_id'])->first();
            $infoProduct[$chave]['all_representation'] = $representation;
            $infoProduct[$chave]['nome_representacao'] = $representationName->nome;
        }

        return view('editProduct', ['infoProduct' => $infoProduct]);
    }

    public function newProduct(){
        $representation = Representation::select('*')->get();
        
        //return $infoProduct;
        return view('newProduct', ['infoProduct' => $representation]);
    }

    public function registerProducts(Request $request) {

        $produto = Product::create([
            'nome' => $request->input('nome'),
            'tags' => $request->input('nome'),
            'descricao' => $request->input('nome'),
            'representacao_id' => 3,
            'valor' => $request->input('valor'),
            'estoque' => 10,
            'estoque_minimo' => 1,
        ]);

        return response()->json(['message' => 'Produto registrado com sucesso'], 201);
    }

    public function updateProduct($id, Request $request){

        $product = Product::findOrFail($id);

        $product->nome = $request->input('nome');
        $product->tags = $request->input('tags');
        $product->descricao = $request->input('descricao');
        $product->representacao_id = $request->input('representacao');
        $product->valor = $request->input('valor');
        $product->estoque = $request->input('estoque');
        $product->estoque_minimo = $request->input('estoqueMinimo');

        $product->save();

        return response()->json(['message' => 'Produto alterado com sucesso'], 201);
    }

    public function updateProductStock($id, Request $request){
        $product = Product::findOrFail($id);

        $product->estoque = $request->input('estoqueAtual') + $request->input('novaQuantidade');

        $product->save();

        return response()->json(['message' => 'Estoque alterado com sucesso'], 201);
    }

    public function deleteProduct($id, Request $request){
        
        $product = Product::findOrFail($request->input('id') ?: $id);

        $ordens = Product_os::where('produto_id', $product->id)->distinct()->count('os_id');
        if ($ordens > 0) {
            return $this->exclusaoBloqueada("Este produto está em {$ordens} ordem(ns) de serviço e não pode ser excluído.");
        }

        return $this->excluirRegistro(fn () => $product->delete(), 'Produto excluido com sucesso');
    }

    public function productSearch(Request $request)
    {
        $searchTerm = $request->input('search');

        // Perform your search logic and return the updated table content
        $infoProducts = Product::where('nome', 'like', "%$searchTerm%")
            ->orWhere('tags', 'like', "%$searchTerm%")
            ->orWhere('descricao', 'like', "%$searchTerm%")
            ->get();

        return $infoProducts;//view('clients', ['infoClients' => $infoClients]);
    }

}
