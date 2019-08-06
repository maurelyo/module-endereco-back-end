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
        return DB::table('tb_endereco')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
