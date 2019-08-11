<?php


namespace App\Modules\Contato\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class EmailValidate
 * @package App\Modules\Contato\Validate
 */
class EmailValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @throws BusinessException
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarTipoEmail($arrParams);
        $this->validarEmail($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarTipoEmail($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_tipo_email' => 'nullable|integer|exists:tb_tipo_email'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Tipo de Email');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarEmail($arrParams): void
    {
        if (Validator::make($arrParams, ['ds_email' => 'required|email|max:100'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Email');
        }
    }
}
