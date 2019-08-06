<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\DdiResourceCollection;
use App\Modules\Contato\Http\Services\DdiService;
use Exception;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

class DdiController extends Controller
{
    /**
     * @var DdiService
     */
    private $ddiService;

    /**
     * DdiController constructor.
     * @param DdiService $ddiService
     */
    public function __construct(DdiService $ddiService)
    {
        $this->ddiService = $ddiService;
    }

    /**
     * Display a listing of the resource.
     * @return DdiResourceCollection|ResponseFactory|Response
     */
    public function index()
    {
        try {
            return new DdiResourceCollection($this->ddiService->listar());
        } catch (Exception $exception) {
            return response($exception->getMessage(), $exception->getCode());
        }
    }
}
