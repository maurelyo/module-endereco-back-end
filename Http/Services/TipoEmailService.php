<?php

namespace App\Modules\Contato\Http\Services;

use App\Modules\Contato\Domain\TipoEmailEntity;

/**
 * Class TipoEmailService
 * @package App\Modules\Email\Http\Services
 */
class TipoEmailService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return TipoEmailEntity::all();
    }
}
