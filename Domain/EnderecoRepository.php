<?php


namespace App\Modules\Endereco\Domain;


use Illuminate\Support\Facades\DB;

/**
 * Class EnderecoRepository
 * @package App\Modules\Endereco\Domain
 */
class EnderecoRepository
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_endereco')->select([
            'id_endereco',
            'id_tipo_endereco',
            'id_unidade_federativa',
            'co_cep',
            'ds_logradouro',
            'co_numero',
            'no_cidade',
            'no_bairro',
            'ds_referencia',
        ])->whereNull(['dt_exclusao']);
    }
}
