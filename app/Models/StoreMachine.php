<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Máquina própria da loja (locação, eventos, empréstimos).
 * situacao: 'loja' ou 'rua'. Só muda pelo histórico (saída / retorno).
 */
class StoreMachine extends Model
{
    use HasFactory;

    protected $table = 'maquina_loja';

    public const SITUACAO_LOJA = 'loja';
    public const SITUACAO_RUA = 'rua';

    protected $fillable = [
        'nome',
        'numero_serie',
        'fabricante_id',
        'observacoes',
        'situacao',
    ];

    public function history()
    {
        return $this->hasMany(StoreMachineHistory::class, 'maquina_loja_id');
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class, 'fabricante_id');
    }

    /** Saída em aberto (locação, evento ou empréstimo sem data de retorno). */
    public function openOuting()
    {
        return $this->hasOne(StoreMachineHistory::class, 'maquina_loja_id')
            ->whereIn('tipo', StoreMachineHistory::TIPOS_SAIDA)
            ->whereNull('data_fim')
            ->latest('data_inicio');
    }

    public function isOnStreet(): bool
    {
        return $this->situacao === self::SITUACAO_RUA;
    }
}
