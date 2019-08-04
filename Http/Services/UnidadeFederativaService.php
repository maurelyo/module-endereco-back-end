<?php

namespace App\Modules\Endereco\Http\Services;

use App\Modules\Endereco\Domain\UnidadeFederativaEntity;

/**
 * Class UnidadeFederativaService
 * @package App\Modules\Endereco\Http\Services
 */
class UnidadeFederativaService
{
    /**
     * @return mixed
     */
    public function listar()
    {
        return UnidadeFederativaEntity::all();
    }
}
