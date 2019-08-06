<?php

namespace App\Modules\Contato\Http\Services;

use App\Modules\Contato\Domain\ContatoEntity;
use App\Modules\Contato\Domain\ContatoRepository;
use App\Modules\Contato\Validate\ContatoValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Class ContatoService
 * @package App\Modules\Contato\Http\Services
 */
class TelefoneService
{
    /**
     * @var ContatoRepository
     */
    private $contatoRepository;
    /**
     * @var ContatoValidate
     */
    private $contatoValidate;

    /**
     * ContatoService constructor.
     * @param ContatoRepository $contatoRepository
     * @param ContatoValidate $contatoValidate
     */
    public function __construct(
        ContatoRepository $contatoRepository,
        ContatoValidate $contatoValidate
    ) {
        $this->contatoRepository = $contatoRepository;
        $this->contatoValidate = $contatoValidate;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->contatoRepository->listar();
    }

    /**
     * @param array $arrParams
     * @return ContatoEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
//        $this->contatoValidate->validar($params);
        $objContato = new ContatoEntity();
        $this->popular($objContato, $arrParams);
        $objContato->save();
        return $objContato;
    }

    /**
     * @param ContatoEntity $objContato
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(ContatoEntity $objContato, array $arrParams)
    {
        $objContato->id_tipo_contato      = (int) $arrParams['id_tipo_contato'];
        $objContato->id_unidade_federativa = (int) $arrParams['id_unidade_federativa'];
        $objContato->co_cep                = $arrParams['co_cep'] ?? null;;
        $objContato->ds_logradouro         = $arrParams['ds_logradouro'];
        $objContato->co_numero             = $arrParams['co_numero'];
        $objContato->no_cidade             = $arrParams['no_cidade'];
        $objContato->no_bairro             = $arrParams['no_bairro'];
        $objContato->ds_referencia         = $arrParams['ds_referencia'] ?? null;
        $objContato->dt_alteracao          = new DateTime;
        $objContato->id_usuario            = Auth::user()->getAuthIdentifier();
    }
}
