<?php

namespace App\Http\Controllers;

use App\Models\Os;
use App\Models\Client;
use App\Models\Machine;
use App\Models\Operation_os;
use App\Models\Status_os;
use App\Models\Product_os;
use Carbon\Carbon;

use Illuminate\Http\Request;

class GuaranteesController extends Controller
{
    /** Situações da garantia que podem ser filtradas. */
    private const SITUACOES = [
        'vigente' => 'Em garantia',
        'vencida' => 'Vencidas',
        'todas' => 'Todas',
    ];

    public function guarantees(Request $request)
    {
        $query = Os::with(['cliente:id,nome', 'maquina:id,nomemodelo'])
            ->whereNotNull('data_entrega');

        $termo = $this->termoBusca($request);
        if ($termo !== '') {
            $like = $this->like($termo);
            $query->where(function ($q) use ($like, $termo) {
                if (ctype_digit($termo)) {
                    $q->orWhere('id', (int) $termo);
                }
                $q->orWhereHas('cliente', function ($c) use ($like) {
                    $c->where('nome', 'like', $like);
                })->orWhereHas('maquina', function ($m) use ($like) {
                    $m->where('nomemodelo', 'like', $like)->orWhere('numeroserie', 'like', $like);
                });
            });
        }

        // Tipo: em garantia (padrão, como era antes), vencidas ou todas
        $situacao = $this->filtroOpcao($request, 'situacao', array_keys(self::SITUACOES), 'vigente');
        $fimGarantia = 'DATE_ADD(data_entrega, INTERVAL COALESCE(garantia, 0) DAY)';
        $hoje = Carbon::now()->format('Y-m-d');
        if ($situacao === 'vigente') {
            $query->whereRaw("$fimGarantia >= ?", [$hoje]);
        } elseif ($situacao === 'vencida') {
            $query->whereRaw("$fimGarantia < ?", [$hoje]);
        }

        // Período: data de entrega
        [$de, $ate] = $this->periodo($request);
        $this->aplicarPeriodo($query, 'data_entrega', $de, $ate);

        $getOsAll = $this->paginar($query->orderBy('data_entrega', 'asc')->orderBy('id'), $request);

        foreach ($getOsAll as $os) {
            // Valor da OS: soma de valor unitário x quantidade
            $os->valor_os = Product_os::where('os_id', $os->id)->get()
                ->sum(function ($p) {
                    return $p->valor_unitario * $p->quantidade;
                });

            $os->cliente_id = $os->cliente ? $os->cliente->nome : null;
            $os->maquina_id = $os->maquina ? $os->maquina->nomemodelo : null;

            $dataEntrega = Carbon::parse($os->data_entrega);
            $dataTerminoGarantia = $dataEntrega->copy()->addDays((int) $os->garantia);

            $os->data_entrega = $dataEntrega->format('d-m-Y');
            $os->data_avaliacao = $os->data_avaliacao ? Carbon::parse($os->data_avaliacao)->format('d-m-Y') : null;
            $os->garantiaFinalData = $dataTerminoGarantia->format('d-m-Y');
            $os->emGarantia = $dataTerminoGarantia->format('Y-m-d') >= $hoje;
        }

        return view('guarantees', ['getOsAll' => $getOsAll, 'situacoes' => self::SITUACOES]);
    }
}
