<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    protected $table = 'registros';

    protected $fillable = [
        'codigo_inep',
        'nome_da_escola',
        'uf',
        'municipio',
        'endereco',
        'latitude',
        'longitude',
        'velocidade_dl_minima_mbps',
        'solucao_proposta',
        'fase',
        'fornecedor_ri',
        'contrato_ri',
        'status_ri',
        'data_previsao_ri',
        'data_real_ri',
        'replanejamento_ri',
        'diario_de_bordo_ri',
        'fornecedor_re',
        'contrato_re',
        'status_re',
        'data_previsao_re',
        'data_real_re',
        'replanejamento_re',
        'diario_de_bordo_re',
        'rdo_status',
        'data_planejamento_rdo',
        'data_aprovacao_rdo',
        'diario_de_bordo_rdo',
        'concluida_eace',
        'totalmente_concluida',
        'faturado',
        'status_equipamentos',
        'exclusiva_educacao_infantil',
        'sg2016p_switch',
        'eap610_access_point',
        'er605_simetbox',
        'er7212pc_controladora',
        'nobreak',
        'monitoramento_esta_ok',
        'noc',
    ];
}
