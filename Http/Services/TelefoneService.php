<?php

namespace App\Modules\Contato\Http\Services;

use App\Core\Exceptions\BusinessException;
use App\Modules\Contato\Domain\DdiEntity;
use App\Modules\Contato\Domain\TelefoneEntity;
use App\Modules\Contato\Domain\TelefoneRepository;
use App\Modules\Contato\Domain\TipoTelefoneEntity;
use App\Modules\Contato\Validate\TelefoneValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Class TelefoneService
 * @package App\Modules\Contato\Http\Services
 */
class TelefoneService
{
    /**
     * @var TelefoneRepository
     */
    private $telefoneRepository;
    /**
     * @var TelefoneValidate
     */
    private $telefoneValidate;

    /**
     * TelefoneService constructor.
     * @param TelefoneRepository $telefoneRepository
     * @param TelefoneValidate $telefoneValidate
     */
    public function __construct(
        TelefoneRepository $telefoneRepository,
        TelefoneValidate $telefoneValidate
    ) {
        $this->telefoneRepository = $telefoneRepository;
        $this->telefoneValidate = $telefoneValidate;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->telefoneRepository->all();
    }

    /**
     * @param array $arrParams
     * @return TelefoneEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $this->telefoneValidate->validar($arrParams);
        $objTelefone = new TelefoneEntity();
        $this->popular($objTelefone, $arrParams);
        $objTelefone->save();
        return $objTelefone;
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return mixed
     * @throws Exception
     */
    public function alterar($id, array $arrParams = array())
    {
        $this->telefoneValidate->validar($arrParams);
        $objTelefone = $this->recuperar($id);
        $this->popular($objTelefone, $arrParams);
        $objTelefone->save();
        return $objTelefone;
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id)
    {
        $objTelefone = $this->recuperar($id);
        $this->telefoneRepository->delete($id);
        return $objTelefone;
    }

    /**
     * @param $id
     * @return TelefoneEntity
     */
    public function recuperar($id): TelefoneEntity
    {
        $this->telefoneValidate->validarUuid($id);
        $objTelefone = $this->telefoneRepository->find($id);
        if (!$objTelefone) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Telefone', 404);
        }
        return $objTelefone;
    }

    /**
     * @param TelefoneEntity $objTelefone
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(TelefoneEntity $objTelefone, array $arrParams)
    {
        if (!isset($arrParams['id_tipo_telefone']) || empty($arrParams['id_tipo_telefone'])) {
            $arrParams['id_tipo_telefone'] = TipoTelefoneEntity::ID_TIPO_TELEFONE_OUTROS;
        }
        if (!isset($arrParams['id_ddi']) || empty($arrParams['id_ddi'])) {
            $arrParams['id_ddi'] = DdiEntity::ID_DDI_BRASIL;
        }
        $objTelefone->id_tipo_telefone = (int)$arrParams['id_tipo_telefone'];
        $objTelefone->id_ddi = (int)$arrParams['id_ddi'];
        $objTelefone->nu_telefone       = $arrParams['nu_telefone'];
        $objTelefone->dt_alteracao      = new DateTime;
        $objTelefone->id_usuario        = Auth::user()->getAuthIdentifier();
    }
}
