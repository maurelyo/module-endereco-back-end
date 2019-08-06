<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\ContatoResource;
use App\Modules\Contato\Http\Resources\ContatoResourceCollection;
use App\Modules\Contato\Http\Services\ContatoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var ContatoService
     */
    private $contatoService;

    /**
     * ContatoController constructor.
     * @param ContatoService $contatoService
     */
    public function __construct(ContatoService $contatoService)
    {
        $this->contatoService = $contatoService;
    }

    /**
     * Lista Contatos
     * @return ContatoResourceCollection|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return new ContatoResourceCollection($this->contatoService->listar()->paginate());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * @param Request $request
     * @return ContatoResource|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            return new ContatoResource($this->contatoService->cadastrar($request->all()));
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
