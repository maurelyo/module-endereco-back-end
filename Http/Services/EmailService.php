<?php

namespace App\Modules\Contato\Http\Services;

use App\Core\Exceptions\BusinessException;
use App\Modules\Contato\Domain\EmailEntity;
use App\Modules\Contato\Domain\EmailRepository;
use App\Modules\Contato\Domain\TipoEmailEntity;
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
        return $this->emailRepository->all();
    }

    /**
     * @param array $arrParams
     * @return EmailEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $this->emailValidate->validar($arrParams);
        $objEmail = new EmailEntity();
        $this->popular($objEmail, $arrParams);
        $objEmail->save();
        return $objEmail;
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return mixed
     * @throws Exception
     */
    public function alterar($id, array $arrParams = array())
    {
        $this->emailValidate->validar($arrParams);
        $objEmail = $this->recuperar($id);
        $this->popular($objEmail, $arrParams);
        $objEmail->save();
        return $objEmail;
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id)
    {
        $objEmail = $this->recuperar($id);
        $this->emailRepository->delete($id);
        return $objEmail;
    }

    /**
     * @param $id
     * @return EmailEntity
     */
    public function recuperar($id): EmailEntity
    {
        $this->emailValidate->validarUuid($id);
        $objEmail = $this->emailRepository->find($id);
        if (!$objEmail) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Email', 404);
        }
        return $objEmail;
    }

    /**
     * @param EmailEntity $objEmail
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(EmailEntity $objEmail, array $arrParams)
    {
        if (!isset($arrParams['id_tipo_email']) || empty($arrParams['id_tipo_email'])) {
            $arrParams['id_tipo_email'] = TipoEmailEntity::ID_TIPO_EMAIL_PRINCIPAL;
        }
        $objEmail->id_tipo_email = (int)$arrParams['id_tipo_email'];
        $objEmail->ds_email             = $arrParams['ds_email'];
        $objEmail->dt_alteracao         = new DateTime;
        $objEmail->id_usuario           = Auth::user()->getAuthIdentifier();
    }
}
