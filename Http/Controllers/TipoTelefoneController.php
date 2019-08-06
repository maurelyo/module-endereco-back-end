<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\TipoTelefoneResourceCollection;
use App\Modules\Contato\Http\Services\TipoTelefoneService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

class TipoTelefoneController extends Controller
{
    /**
     * @var TipoTelefoneService
     */
    private $tipoTelefoneService;

    /**
     * TipoTelefoneController constructor.
     * @param TipoTelefoneService $tipoTelefoneService
     */
    public function __construct(TipoTelefoneService $tipoTelefoneService)
    {
        $this->tipoTelefoneService = $tipoTelefoneService;
    }

    /**
     * Display a listing of the resource.
     * @return TipoTelefoneResourceCollection|ResponseFactory|Response
     */
    public function index()
    {
        try {
            return new TipoTelefoneResourceCollection($this->tipoTelefoneService->listar());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
