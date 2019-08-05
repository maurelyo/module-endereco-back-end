<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Resources\UnidadeFederativaCollection;
use App\Modules\Endereco\Http\Services\UnidadeFederativaService;
use Exception;

class UnidadeFederativaController extends Controller
{
    /**
     * @var UnidadeFederativaService
     */
    private $unidadeFederativaService;

    /**
     * UnidadeFederativaController constructor.
     * @param UnidadeFederativaService $unidadeFederativaService
     */
    public function __construct(UnidadeFederativaService $unidadeFederativaService)
    {
        $this->unidadeFederativaService = $unidadeFederativaService;
    }

    /**
     * Display a listing of the resource.
     * @return UnidadeFederativaCollection|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return new UnidadeFederativaCollection($this->unidadeFederativaService->listar());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
