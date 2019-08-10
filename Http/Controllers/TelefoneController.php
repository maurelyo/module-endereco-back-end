<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\TelefoneResource;
use App\Modules\Contato\Http\Resources\TelefoneResourceCollection;
use App\Modules\Contato\Http\Services\TelefoneService;
use Exception;
use Illuminate\Http\Request;

class TelefoneController extends Controller
{
    /**
     * @var TelefoneService
     */
    private $telefoneService;

    /**
     * TelefoneController constructor.
     * @param TelefoneService $telefoneService
     */
    public function __construct(TelefoneService $telefoneService)
    {
        var_dump(123);

        die;
        $this->telefoneService = $telefoneService;
    }

    /**
     * Lista Telefones
     * @return TelefoneResourceCollection
     */
    public function index()
    {
        return new TelefoneResourceCollection($this->telefoneService->listar()->paginate());
    }

    /**
     * @param Request $request
     * @return TelefoneResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new TelefoneResource($this->telefoneService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return TelefoneResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new TelefoneResource($this->telefoneService->alterar($id, $request->all()));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return TelefoneResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new TelefoneResource($this->telefoneService->excluir($id));
    }

    /**
     * @param $id
     * @return TelefoneResource
     * @throws Exception
     */
    public function show($id)
    {
        return new TelefoneResource($this->telefoneService->recuperar($id));
    }
}
