<?php

namespace App\Modules\Contato\Http\Services;

use App\Modules\Contato\Domain\EmailEntity;
use App\Modules\Contato\Domain\EmailRepository;
use App\Modules\Contato\Validate\EmailValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Class EmailService
 * @package App\Modules\Contato\Http\Services
 */
class EmailService
{
    /**
     * @var EmailRepository
     */
    private $emailRepository;
    /**
     * @var EmailValidate
     */
    private $emailValidate;

    /**
     * EmailService constructor.
     * @param EmailRepository $emailRepository
     * @param EmailValidate $emailValidate
     */
    public function __construct(
        EmailRepository $emailRepository,
        EmailValidate $emailValidate
    ) {
        $this->emailRepository = $emailRepository;
        $this->emailValidate = $emailValidate;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->emailRepository->listar();
    }

    /**
     * @param array $arrParams
     * @return EmailEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
//        $this->emailValidate->validar($params);
        $objEmail = new EmailEntity();
        $this->popular($objEmail, $arrParams);
        $objEmail->save();
        return $objEmail;
    }

    /**
     * @param EmailEntity $objEmail
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(EmailEntity $objEmail, array $arrParams)
    {
        $objEmail->id_tipo_email      = (int) $arrParams['id_tipo_email'];
        $objEmail->id_unidade_federativa = (int) $arrParams['id_unidade_federativa'];
        $objEmail->co_cep                = $arrParams['co_cep'] ?? null;;
        $objEmail->ds_logradouro         = $arrParams['ds_logradouro'];
        $objEmail->co_numero             = $arrParams['co_numero'];
        $objEmail->no_cidade             = $arrParams['no_cidade'];
        $objEmail->no_bairro             = $arrParams['no_bairro'];
        $objEmail->ds_referencia         = $arrParams['ds_referencia'] ?? null;
        $objEmail->dt_alteracao          = new DateTime;
        $objEmail->id_usuario            = Auth::user()->getAuthIdentifier();
    }
}
