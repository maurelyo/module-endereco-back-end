<?php


namespace App\Modules\Contato\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class TelefoneRepository
 * @package App\Modules\Contato\Domain
 */
class TelefoneRepository extends AbstractRepository
{
    /**
     * EmailRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new TelefoneEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_telefone')->select(['*'])->whereNull(['dt_exclusao']);
    }
}
