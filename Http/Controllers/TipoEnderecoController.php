<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Services\TipoEnderecoService;
use Exception;

class TipoEnderecoController extends Controller
{
    /**
     * @var TipoEnderecoService
     */
    private $tipoEnderecoService;

    /**
     * TipoEnderecoController constructor.
     * @param TipoEnderecoService $tipoEnderecoService
     */
    public function __construct(TipoEnderecoService $tipoEnderecoService)
    {
        $this->tipoEnderecoService = $tipoEnderecoService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->tipoEnderecoService->listar();
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
