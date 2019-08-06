<?php


namespace App\Modules\Contato\Domain;


use Illuminate\Support\Facades\DB;

/**
 * Class EmailRepository
 * @package App\Modules\Contato\Domain
 */
class EmailRepository
{
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_email')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
