<?php


namespace App\Modules\Contato\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class TelefoneValidate
 * @package App\Modules\Contato\Validate
 */
class TelefoneValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @throws BusinessException
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarTipoTelefone($arrParams);
        $this->validarDdi($arrParams);
        $this->validarTelefone($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarTipoTelefone($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_tipo_telefone' => 'nullable|integer|exists:tb_tipo_telefone'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Tipo de Telefone');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarDdi($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_ddi' => 'nullable|integer|exists:tb_ddi'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'DDI');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarTelefone($arrParams): void
    {
        if (Validator::make($arrParams, ['nu_telefone' => 'required|string|max:13'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Telefone');
        }
    }
}
