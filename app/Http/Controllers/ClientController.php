<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Client;
use App\Models\Machine;
use App\Models\Manufacturer;
use App\Models\Os;

use Illuminate\Http\Request;
use Carbon\Carbon;

class ClientController extends Controller
{
    public function getInfoClients(Request $request)
    {
        $query = Client::query();

        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $digitos = $this->digitos($termo);
            $query->where(function ($q) use ($like, $digitos, $termo) {
                $q->where('nome', 'like', $like)
                    ->orWhere('cpf', 'like', $like)
                    ->orWhere('cnpj', 'like', $like)
                    ->orWhere('telefone', 'like', $like)
                    ->orWhere('celular', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('cidade', 'like', $like);
                if (ctype_digit($termo)) {
                    $q->orWhere('id', (int) $termo);
                }
                // CPF/CNPJ/telefone digitados só com números (sem pontos e traços)
                if (strlen($digitos) >= 3) {
                    $likeDigitos = '%' . $digitos . '%';
                    foreach (['cpf', 'cnpj', 'telefone', 'celular'] as $coluna) {
                        $q->orWhereRaw($this->semPontuacaoSql($coluna) . ' like ?', [$likeDigitos]);
                    }
                }
            });
        }

        // Tipo: pessoa física (tem CPF) ou jurídica (tem CNPJ)
        $tipo = $this->filtroOpcao($request, 'tipo', ['fisica', 'juridica']);
        if ($tipo === 'fisica') {
            $query->whereNotNull('cpf')->where('cpf', '<>', '');
        } elseif ($tipo === 'juridica') {
            $query->whereNotNull('cnpj')->where('cnpj', '<>', '');
        }

        $infosClients = $this->paginar($query->orderBy('nome')->orderBy('id'), $request);

        return view('clients', ['infoClients' => $infosClients]);
    }

    public function newClientSupplier()
    {
        return view('newClientSupplier');
    }

    public function registerClientSupplier(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'ierg' => 'nullable|string',
            'telefone' => 'nullable|string',
            'celular' => 'nullable|string',
            'endereco' => 'nullable|string',
            'bairro' => 'nullable|string',
            'cep' => 'nullable|string',
            'email' => 'nullable|email',
            'cidade' => 'nullable|string',
            'uf' => 'nullable|string',
        ]);

        $cleanedString = preg_replace('/[^0-9]/', '', $request->input('documento'));

        if (strlen($cleanedString) === 11) {
            $cpf = $request->input('documento');
            $cnpj = '';
        } else {
            $cnpj = $request->input('documento');
            $cpf = '';
        }

        $pessoaType = $request->has('pessoa') ? 'j' : 'f';

        $cidade_id = City::select('id')->where('nome', $request->input('cidade'))->get();

        $cliente = Client::create([
            'nome' => $request->input('nome'),
            'cpf' => $cpf,
            'cnpj' => $cnpj,
            'pessoa' => $pessoaType,
            'ierg' => '',
            'telefone' => $request->input('telefone'),
            'celular' => $request->input('telefone'),
            'endereco' => $request->input('endereco'),
            'complemento' => $request->input('complemento'),
            'bairro' => $request->input('bairro'),
            'cep' => $request->input('cep'),
            'email' => $request->input('email'),
            'cidade_id' => $cidade_id[0]['id'],
            'cidade' => $request->input('cidade'),
            'uf' => $request->input('estado'),
        ]);

        return response()->json(['message' => 'Cliente registrado com sucesso', 'registro' => $cliente], 201);
    }

    public function viewClientSupplier($id)
    {
        $infoClient = Client::where('id', $id)->first();

        if (!$infoClient) {
            abort(404);
        }

        $osInfo = Os::where('cliente_id', $id)->get();

        $dataAtual = Carbon::now()->format('Y-m-d');

        foreach ($osInfo as $chave => $valor) {
            $infoMachine = Machine::where('id', $valor['maquina_id'])->first();
            $manufacturerInfo = Manufacturer::where('id', $infoMachine->fabricante_id)->first();
            $infoMachine->fabricante_nome = $manufacturerInfo->nome;
            $osInfo[$chave]->maquinaNome = $infoMachine;

            if ($valor->garantia != 0) {
                $result['garantia'] = $valor->garantia;
                $result['dataEntrega'] = $valor->data_entrega;

                $dataEntrega = Carbon::createFromFormat('Y-m-d', $valor->data_entrega);
                $dataTerminoGarantia = $dataEntrega->addDays($valor->garantia);
                $result['garantiaFinalData'] = $dataTerminoGarantia->format('Y-m-d');

                $osInfo[$chave]['temGarantia'] = $dataEntrega && $dataAtual <= $dataTerminoGarantia ? 'Sim' : 'Não';
            } else {
                $osInfo[$chave]['temGarantia'] =  'Não';
            }
        }

        return view('viewClientSupplier', ['infoClient' => $infoClient, 'osInfo' => $osInfo]);
    }

    public function editClientSupplier($id)
    {
        $infosClients = Client::select('*')->where('id', $id)->firstOrFail();
        $estados = json_decode(file_get_contents(public_path('json/estados.json')))->estados;

        return view('editClientSupplier', ['infoClients' => $infosClients, 'estados' => $estados]);
    }

    public function updateClientSupplier($id, Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'ierg' => 'nullable|string',
            'telefone' => 'nullable|string',
            'celular' => 'nullable|string',
            'endereco' => 'nullable|string',
            'bairro' => 'nullable|string',
            'cep' => 'nullable|string',
            'email' => 'nullable|email',
            'cidade' => 'nullable|string',
            'uf' => 'nullable|string',
        ]);

        $cleanedString = preg_replace('/[^0-9]/', '', $request->input('documento'));

        if (strlen($cleanedString) === 11) {
            $cpf = $request->input('documento');
            $cnpj = '';
        } else {
            $cnpj = $request->input('documento');
            $cpf = '';
        }

        $pessoaType = $request->has('pessoa') ? 'j' : 'f';

        $cidade_id = City::select('id')->where('nome', $request->input('cidade'))->get();

        $cliente = Client::findOrFail($id);

        // Atualizar os campos necessários
        $cliente->nome = $request->input('nome');
        $cliente->cpf = $cpf;
        $cliente->cnpj = $cnpj;
        $cliente->pessoa = $pessoaType;
        $cliente->ierg = '';
        $cliente->telefone = $request->input('telefone');
        $cliente->celular = $request->input('telefone');
        $cliente->endereco = $request->input('endereco');
        $cliente->complemento = $request->input('complemento');
        $cliente->bairro = $request->input('bairro');
        $cliente->cep = $request->input('cep');
        $cliente->email = $request->input('email');

        $cliente->cidade_id = $cidade_id[0]['id'];
        $cliente->cidade = $request->input('cidade');
        $cliente->uf = $request->input('estado');

        // Salvar as alterações
        $cliente->save();

        return response()->json(['message' => 'Cliente atualizado com sucesso'], 201);
    }





    public function clientSearch(Request $request)
    {
        $searchTerm = $request->input('search');

        // Perform your search logic and return the updated table content
        $infoClients = Client::where('nome', 'like', "%$searchTerm%")
            ->orWhere('cpf', 'like', "%$searchTerm%")
            ->orWhere('cnpj', 'like', "%$searchTerm%")
            ->get();

        return $infoClients;//view('clients', ['infoClients' => $infoClients]);
    }

    /** Exclui o cliente. Bloqueia se ele tiver OS, para não perder o histórico de serviços. */
    public function deleteClient($id)
    {
        $cliente = Client::findOrFail($id);

        $ordens = Os::where('cliente_id', $cliente->id)->count();
        if ($ordens > 0) {
            return $this->exclusaoBloqueada("Este cliente tem {$ordens} ordem(ns) de serviço. Exclua as OS dele antes de excluir o cliente.");
        }

        return $this->excluirRegistro(fn () => $cliente->delete(), 'Cliente excluído com sucesso');
    }
}
