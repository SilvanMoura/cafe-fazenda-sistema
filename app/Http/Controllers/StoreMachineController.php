<?php

namespace App\Http\Controllers;

use App\Models\Manufacturer;
use App\Models\StoreMachine;
use App\Models\StoreMachineHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Aba "Máquinas da loja": máquinas próprias que vão para locação, eventos e empréstimos.
 * Regra principal: a máquina está NA LOJA ou NA RUA, nunca as duas coisas.
 * Locação, evento e empréstimo tiram a máquina da loja até o retorno ser registrado.
 * Manutenção fica só registrada no histórico e não muda a situação.
 */
class StoreMachineController extends Controller
{
    private const MENSAGENS = [
        'required' => 'Preencha o campo :attribute.',
        'max' => 'O campo :attribute aceita no máximo :max caracteres.',
        'unique' => 'Já existe outra máquina da loja com este :attribute.',
        'date' => 'Informe uma data válida em :attribute.',
        'after_or_equal' => 'A data de :attribute não pode ser antes da data de :date.',
        'numeric' => 'Informe um valor numérico em :attribute.',
        'min' => 'O campo :attribute não pode ser negativo.',
        'in' => 'Opção inválida em :attribute.',
        'exists' => 'O :attribute escolhido não existe.',
    ];

    private const NOMES_CAMPOS = [
        'nome' => 'Nome/Modelo',
        'numero_serie' => 'Nº de série',
        'fabricante_id' => 'Fabricante',
        'observacoes' => 'Observações',
        'tipo' => 'Tipo',
        'data_inicio' => 'início',
        'data_fim' => 'retorno',
        'cliente' => 'Cliente',
        'local' => 'Local',
        'descricao' => 'Descrição',
        'valor' => 'Valor',
        'obs_retorno' => 'Observação do retorno',
    ];

    /* ---------------------------------------------------------------- telas */

    public function index(Request $request)
    {
        $manufactures = Manufacturer::orderBy('nome')->get();
        $query = StoreMachine::with(['manufacturer', 'openOuting']);

        // Busca: nome, nº de série, fabricante, observações e cliente/local da saída em aberto
        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $fabricantesIds = Manufacturer::where('nome', 'like', $like)->pluck('id')->all();
            $query->where(function ($q) use ($like, $termo, $fabricantesIds) {
                $q->where('nome', 'like', $like)
                    ->orWhere('numero_serie', 'like', $like)
                    ->orWhere('observacoes', 'like', $like)
                    ->orWhereHas('history', function ($h) use ($like) {
                        $h->whereIn('tipo', StoreMachineHistory::TIPOS_SAIDA)
                            ->whereNull('data_fim')
                            ->where(function ($w) use ($like) {
                                $w->where('cliente', 'like', $like)->orWhere('local', 'like', $like);
                            });
                    });
                if (ctype_digit($termo)) {
                    $q->orWhere('id', (int) $termo);
                }
                if ($fabricantesIds) {
                    $q->orWhereIn('fabricante_id', $fabricantesIds);
                }
            });
        }

        // Tipo: situação (na loja / na rua) e fabricante
        $situacao = $this->filtroOpcao($request, 'situacao', [StoreMachine::SITUACAO_LOJA, StoreMachine::SITUACAO_RUA]);
        if ($situacao !== null) {
            $query->where('situacao', $situacao);
        }
        $fabricante = $this->filtroOpcao($request, 'fabricante', $manufactures->pluck('id')->all());
        if ($fabricante !== null) {
            $query->where('fabricante_id', $fabricante);
        }

        // Período: máquinas com alguma movimentação (saída ou manutenção) que começou no período
        $movimento = $this->filtroOpcao($request, 'movimento', array_keys(StoreMachineHistory::TIPOS));
        [$de, $ate] = $this->periodo($request);
        if ($de || $ate || $movimento) {
            $query->whereHas('history', function ($h) use ($de, $ate, $movimento) {
                $this->aplicarPeriodo($h, 'data_inicio', $de, $ate);
                if ($movimento) {
                    $h->where('tipo', $movimento);
                }
            });
        }

        $machines = $this->paginar($query->orderBy('nome')->orderBy('id'), $request);

        return view('storeMachines', [
            'machines' => $machines,
            'manufactures' => $manufactures,
            'tipos' => StoreMachineHistory::TIPOS,
            // Resumo geral (sem filtros)
            'totalLoja' => StoreMachine::where('situacao', StoreMachine::SITUACAO_LOJA)->count(),
            'totalRua' => StoreMachine::where('situacao', StoreMachine::SITUACAO_RUA)->count(),
            'totalGeral' => StoreMachine::count(),
        ]);
    }

    public function history(Request $request, $id)
    {
        $machine = StoreMachine::with(['manufacturer', 'openOuting'])->findOrFail($id);

        $query = $machine->history()->with(['user']);

        // Busca: cliente, local, descrição e observação do retorno
        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $query->where(function ($q) use ($like) {
                $q->where('cliente', 'like', $like)
                    ->orWhere('local', 'like', $like)
                    ->orWhere('descricao', 'like', $like)
                    ->orWhere('obs_retorno', 'like', $like);
            });
        }

        // Tipo do registro e período (data de início/saída)
        $tipo = $this->filtroOpcao($request, 'tipo', array_keys(StoreMachineHistory::TIPOS));
        if ($tipo !== null) {
            $query->where('tipo', $tipo);
        }
        [$de, $ate] = $this->periodo($request);
        $this->aplicarPeriodo($query, 'data_inicio', $de, $ate);

        $history = $this->paginar($query->orderByDesc('data_inicio')->orderByDesc('id'), $request);

        return view('storeMachineHistory', [
            'machine' => $machine,
            'history' => $history,
            'tipos' => StoreMachineHistory::TIPOS,
        ]);
    }

    /* ------------------------------------------------------------- máquinas */

    public function store(Request $request)
    {
        $dados = $this->validar($request, $this->regrasMaquina());
        if (!is_array($dados)) {
            return $dados;
        }

        $dados['situacao'] = StoreMachine::SITUACAO_LOJA;
        StoreMachine::create($dados);

        return response()->json(['message' => 'Máquina da loja cadastrada com sucesso'], 201);
    }

    public function update(Request $request, $id)
    {
        $machine = StoreMachine::findOrFail($id);

        $dados = $this->validar($request, $this->regrasMaquina($machine->id));
        if (!is_array($dados)) {
            return $dados;
        }

        // A situação (loja/rua) não é editada aqui: ela vem do histórico.
        $machine->update($dados);

        return response()->json(['message' => 'Máquina da loja alterada com sucesso'], 200);
    }

    /** Exclui a máquina da loja e todo o histórico dela. */
    public function destroy($id)
    {
        $machine = StoreMachine::findOrFail($id);

        return $this->excluirRegistro(function () use ($machine) {
            $machine->history()->delete();
            $machine->delete();
        }, 'Máquina da loja excluída com sucesso', 200);
    }

    /* ------------------------------------------------------------ histórico */

    /** Locação, evento ou empréstimo: a máquina sai da loja. */
    public function registerOuting(Request $request, $id)
    {
        $dados = $this->validar($request, [
            'tipo' => ['required', Rule::in(StoreMachineHistory::TIPOS_SAIDA)],
            'data_inicio' => ['required', 'date'],
            'cliente' => ['nullable', 'string', 'max:150'],
            'local' => ['nullable', 'string', 'max:200'],
            'descricao' => ['nullable', 'string'],
            'valor' => ['nullable', 'numeric', 'min:0'],
        ]);
        if (!is_array($dados)) {
            return $dados;
        }

        if (empty($dados['cliente']) && empty($dados['local'])) {
            return response()->json(['message' => 'Informe o cliente ou o local para onde a máquina vai.'], 422);
        }

        return DB::transaction(function () use ($id, $dados) {
            $machine = StoreMachine::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($machine->isOnStreet() || $machine->openOuting()->exists()) {
                return response()->json([
                    'message' => 'Esta máquina já está na rua. Registre o retorno antes de uma nova saída.',
                ], 422);
            }

            $machine->history()->create($dados + ['usuario_id' => Auth::id()]);
            $machine->situacao = StoreMachine::SITUACAO_RUA;
            $machine->save();

            return response()->json(['message' => 'Saída registrada. A máquina agora está na rua.'], 201);
        });
    }

    /** Fecha a saída em aberto: a máquina volta para a loja. */
    public function registerReturn(Request $request, $id)
    {
        $dados = $this->validar($request, [
            'data_fim' => ['required', 'date'],
            'obs_retorno' => ['nullable', 'string'],
        ]);
        if (!is_array($dados)) {
            return $dados;
        }

        return DB::transaction(function () use ($id, $dados) {
            $machine = StoreMachine::whereKey($id)->lockForUpdate()->firstOrFail();
            $saida = $machine->openOuting()->first();

            if (!$saida) {
                $this->syncSituation($machine);
                return response()->json(['message' => 'Esta máquina já está na loja.'], 422);
            }

            if (Carbon::parse($dados['data_fim'])->lt($saida->data_inicio)) {
                return response()->json([
                    'message' => 'A data de retorno não pode ser antes da saída (' . $saida->data_inicio->format('d/m/Y') . ').',
                ], 422);
            }

            $saida->update($dados);
            $this->syncSituation($machine);

            return response()->json(['message' => 'Retorno registrado. A máquina está na loja.'], 200);
        });
    }

    /** Manutenção: só entra no histórico, não muda a situação. */
    public function registerMaintenance(Request $request, $id)
    {
        $machine = StoreMachine::findOrFail($id);

        $dados = $this->validar($request, [
            'data_inicio' => ['required', 'date'],
            'descricao' => ['required', 'string'],
            'valor' => ['nullable', 'numeric', 'min:0'],
        ]);
        if (!is_array($dados)) {
            return $dados;
        }

        $machine->history()->create($dados + ['tipo' => 'manutencao', 'usuario_id' => Auth::id()]);

        return response()->json(['message' => 'Manutenção registrada com sucesso'], 201);
    }

    /** Corrige um registro do histórico (o tipo não muda). */
    public function updateHistory(Request $request, $registroId)
    {
        $registro = StoreMachineHistory::findOrFail($registroId);

        $regras = [
            'data_inicio' => ['required', 'date'],
            'descricao' => [$registro->tipo === 'manutencao' ? 'required' : 'nullable', 'string'],
            'valor' => ['nullable', 'numeric', 'min:0'],
        ];
        if ($registro->isOuting()) {
            $regras['cliente'] = ['nullable', 'string', 'max:150'];
            $regras['local'] = ['nullable', 'string', 'max:200'];
            if ($registro->data_fim !== null) {
                // Só ajusta a data de retorno de saída já encerrada (reabrir não é permitido aqui).
                $regras['data_fim'] = ['required', 'date', 'after_or_equal:data_inicio'];
                $regras['obs_retorno'] = ['nullable', 'string'];
            }
        }

        $dados = $this->validar($request, $regras);
        if (!is_array($dados)) {
            return $dados;
        }

        if ($registro->isOuting() && empty($dados['cliente']) && empty($dados['local'])) {
            return response()->json(['message' => 'Informe o cliente ou o local.'], 422);
        }

        $registro->update($dados);

        return response()->json(['message' => 'Registro alterado com sucesso'], 200);
    }

    /** Exclui um registro do histórico e acerta a situação (loja/rua) da máquina. */
    public function destroyHistory($registroId)
    {
        $registro = StoreMachineHistory::findOrFail($registroId);
        $machine = $registro->machine;

        return $this->excluirRegistro(function () use ($registro, $machine) {
            $registro->delete();
            if ($machine) {
                $this->syncSituation($machine);
            }
        }, 'Registro excluído com sucesso', 200);
    }

    /* -------------------------------------------------------------- apoio */

    private function regrasMaquina($ignorarId = null): array
    {
        return [
            'nome' => ['required', 'string', 'max:150'],
            'numero_serie' => ['required', 'string', 'max:100', Rule::unique('maquina_loja', 'numero_serie')->ignore($ignorarId)],
            'fabricante_id' => ['nullable', 'integer', 'exists:fabricante,id'],
            'observacoes' => ['nullable', 'string'],
        ];
    }

    /** Valida e devolve os dados, ou uma resposta JSON 422 com a primeira mensagem de erro. */
    private function validar(Request $request, array $regras)
    {
        $entrada = array_map(function ($v) {
            return is_string($v) && trim($v) === '' ? null : $v;
        }, $request->only(array_keys($regras)));

        if (array_key_exists('valor', $entrada) && is_string($entrada['valor'])) {
            // aceita "1.234,56" ou "150,00"
            $v = $entrada['valor'];
            if (str_contains($v, ',')) {
                $v = str_replace(['.', ','], ['', '.'], $v);
            }
            $entrada['valor'] = $v;
        }

        $validator = Validator::make($entrada, $regras, self::MENSAGENS, self::NOMES_CAMPOS);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        return $validator->validated();
    }

    /** Situação sempre igual ao histórico: tem saída em aberto = rua; senão = loja. */
    private function syncSituation(StoreMachine $machine): void
    {
        $machine->situacao = $machine->openOuting()->exists()
            ? StoreMachine::SITUACAO_RUA
            : StoreMachine::SITUACAO_LOJA;
        $machine->save();
    }
}
