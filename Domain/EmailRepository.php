<?php


namespace App\Modules\Contato\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class EmailRepository
 * @package App\Modules\Contato\Domain
 */
class EmailRepository extends AbstractRepository
{
    /**
     * EmailRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new EmailEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_email')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
