<?php

namespace App\Modules\Contato\Http\Services;

use App\Modules\Contato\Domain\DdiEntity;

/**
 * Class DdiService
 * @package App\Modules\Email\Http\Services
 */
class DdiService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return DdiEntity::all();
    }
}
