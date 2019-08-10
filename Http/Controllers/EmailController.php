<?php

namespace App\Modules\Contato\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Contato\Http\Resources\EmailResource;
use App\Modules\Contato\Http\Resources\EmailResourceCollection;
use App\Modules\Contato\Http\Services\EmailService;
use Exception;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    /**
     * @var EmailService
     */
    private $emailService;

    /**
     * EmailController constructor.
     * @param EmailService $emailService
     */
    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Lista Emails
     * @return EmailResourceCollection
     */
    public function index()
    {
        return new EmailResourceCollection($this->emailService->listar()->paginate());
    }

    /**
     * @param Request $request
     * @return EmailResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new EmailResource($this->emailService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return EmailResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new EmailResource($this->emailService->alterar($id, $request->all()));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return EmailResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new EmailResource($this->emailService->excluir($id));
    }

    /**
     * @param $id
     * @return EmailResource
     * @throws Exception
     */
    public function show($id)
    {
        return new EmailResource($this->emailService->recuperar($id));
    }
}
