<?php

namespace App\Modules\Contato\Http\Services;

use App\Modules\Contato\Domain\TipoTelefoneEntity;

/**
 * Class TipoTelefoneService
 * @package App\Modules\Telefone\Http\Services
 */
class TipoTelefoneService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return TipoTelefoneEntity::all();
    }
}
