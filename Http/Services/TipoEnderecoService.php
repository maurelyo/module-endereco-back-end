<?php

namespace App\Modules\Endereco\Http\Services;

use App\Modules\Endereco\Domain\TipoEnderecoEntity;

/**
 * Class TipoEnderecoService
 * @package App\Modules\Endereco\Http\Services
 */
class TipoEnderecoService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return TipoEnderecoEntity::all();
    }
}
