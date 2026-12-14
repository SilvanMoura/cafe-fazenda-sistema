<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreMachineHistory extends Model
{
    use HasFactory;

    protected $table = 'maquina_loja_historico';

    /** Tipos que deixam a máquina na rua até o retorno. */
    public const TIPOS_SAIDA = ['locacao', 'evento', 'emprestimo'];

    public const TIPOS = [
        'manutencao' => 'Manutenção',
        'locacao' => 'Locação',
        'evento' => 'Evento',
        'emprestimo' => 'Empréstimo',
    ];

    protected $fillable = [
        'maquina_loja_id',
        'tipo',
        'data_inicio',
        'data_fim',
        'cliente',
        'local',
        'descricao',
        'valor',
        'obs_retorno',
        'usuario_id',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function machine()
    {
        return $this->belongsTo(StoreMachine::class, 'maquina_loja_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function isOuting(): bool
    {
        return in_array($this->tipo, self::TIPOS_SAIDA, true);
    }

    public function isOpen(): bool
    {
        return $this->isOuting() && $this->data_fim === null;
    }

    public function tipoNome(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    /** Cliente e/ou local, para mostrar onde a máquina está/esteve. */
    public function ondeTexto(): string
    {
        $partes = array_filter([$this->cliente, $this->local]);
        return implode(' - ', $partes);
    }
}
