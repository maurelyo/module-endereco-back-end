<?php


namespace App\Modules\Contato\Domain;


use Illuminate\Support\Facades\DB;

/**
 * Class TelefoneRepository
 * @package App\Modules\Contato\Domain
 */
class TelefoneRepository
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_telefone')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
