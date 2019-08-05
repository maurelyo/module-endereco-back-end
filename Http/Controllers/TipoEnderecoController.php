<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Resources\TipoEnderecoResourceCollection;
use App\Modules\Endereco\Http\Services\TipoEnderecoService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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
     * @return TipoEnderecoResourceCollection|ResponseFactory|Response
     */
    public function index(Request $request)
    {
        parent::hasPermission($request);
        try {
            return new TipoEnderecoResourceCollection($this->tipoEnderecoService->listar());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
