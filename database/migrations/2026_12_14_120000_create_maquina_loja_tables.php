<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Máquinas da loja (máquinas próprias: locação, eventos, empréstimos) e o histórico de cada uma.
 * Cria SOMENTE as duas tabelas novas. Não mexe em nenhuma tabela existente.
 *
 * Rodar só esta migration:
 *   php artisan migrate --path=database/migrations/2026_12_14_120000_create_maquina_loja_tables.php
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maquina_loja', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);                        // Nome/Modelo
            $table->string('numero_serie', 100)->unique();      // único por máquina (identifica a máquina)
            $table->unsignedBigInteger('fabricante_id')->nullable(); // tabela fabricante (sem chave estrangeira, igual ao resto do sistema)
            $table->text('observacoes')->nullable();
            $table->string('situacao', 10)->default('loja');    // loja | rua (atualizada pelo histórico)
            $table->timestamps();
        });

        Schema::create('maquina_loja_historico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maquina_loja_id')->constrained('maquina_loja')->cascadeOnDelete();
            $table->string('tipo', 20);                         // manutencao | locacao | evento | emprestimo
            $table->date('data_inicio');                        // saída da loja ou data da manutenção
            $table->date('data_fim')->nullable();               // retorno à loja (vazio = ainda na rua)
            $table->string('cliente', 150)->nullable();         // texto livre (clientes internos e externos são separados)
            $table->string('local', 200)->nullable();           // endereço, nome do evento, com quem está
            $table->text('descricao')->nullable();
            $table->decimal('valor', 10, 2)->nullable();
            $table->text('obs_retorno')->nullable();
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->timestamps();

            $table->index(['maquina_loja_id', 'data_fim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maquina_loja_historico');
        Schema::dropIfExists('maquina_loja');
    }
};
