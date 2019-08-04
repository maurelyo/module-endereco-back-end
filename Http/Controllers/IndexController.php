<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Services\EnderecoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var EnderecoService
     */
    private $enderecoService;

    /**
     * EnderecoController constructor.
     * @param EnderecoService $enderecoService
     */
    public function __construct(EnderecoService $enderecoService)
    {
        $this->enderecoService = $enderecoService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->enderecoService->listar();
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * @param Request $request
     * @return \App\Modules\Endereco\Domain\EnderecoEntity|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            return $this->enderecoService->cadastrar($request->all());
//            return response(, 201));
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
