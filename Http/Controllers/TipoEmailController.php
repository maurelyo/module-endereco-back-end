<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\TipoEmailResourceCollection;
use App\Modules\Contato\Http\Services\TipoEmailService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

class TipoEmailController extends Controller
{
    /**
     * @var TipoEmailService
     */
    private $tipoEmailService;

    /**
     * TipoEmailController constructor.
     * @param TipoEmailService $tipoEmailService
     */
    public function __construct(TipoEmailService $tipoEmailService)
    {
        $this->tipoEmailService = $tipoEmailService;
    }

    /**
     * Display a listing of the resource.
     * @return TipoEmailResourceCollection|ResponseFactory|Response
     */
    public function index()
    {
        try {
            return new TipoEmailResourceCollection($this->tipoEmailService->listar());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
