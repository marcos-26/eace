<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_inep')->nullable();
            $table->string('nome_da_escola')->nullable();
            $table->string('uf')->nullable();
            $table->string('municipio')->nullable();
            $table->string('endereco')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('velocidade_dl_minima_mbps')->nullable();
            $table->string('solucao_proposta')->nullable();
            $table->string('fase')->nullable();
            $table->string('fornecedor_ri')->nullable();
            $table->string('contrato_ri')->nullable();
            $table->string('status_ri')->nullable();
            $table->date('data_previsao_ri')->nullable();
            $table->date('data_real_ri')->nullable();
            $table->string('replanejamento_ri')->nullable();
            $table->text('diario_de_bordo_ri')->nullable();
            $table->string('fornecedor_re')->nullable();
            $table->string('contrato_re')->nullable();
            $table->string('status_re')->nullable();
            $table->date('data_previsao_re')->nullable();
            $table->date('data_real_re')->nullable();
            $table->string('replanejamento_re')->nullable();
            $table->text('diario_de_bordo_re')->nullable();
            $table->string('rdo_status')->nullable();
            $table->string('data_planejamento_rdo')->nullable();
            $table->string('data_aprovacao_rdo')->nullable();
            $table->text('diario_de_bordo_rdo')->nullable();
            $table->string('concluida_eace')->nullable();
            $table->string('totalmente_concluida')->nullable();
            $table->string('faturado')->nullable();
            $table->string('status_equipamentos')->nullable();
            $table->string('exclusiva_educacao_infantil')->nullable();
            $table->string('sg2016p_switch')->nullable();
            $table->string('eap610_access_point')->nullable();
            $table->string('er605_simetbox')->nullable();
            $table->string('er7212pc_controladora')->nullable();
            $table->string('nobreak')->nullable();
            $table->string('monitoramento_esta_ok')->nullable();
            $table->string('noc')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
