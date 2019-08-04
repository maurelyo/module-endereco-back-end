<?php

namespace App\Modules\Endereco\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

/**
 * Class EnderecoEntity
 * @package App\Modules\Endereco\Domain
 */
class EnderecoEntity extends Authenticatable
{
    use Uuids, HasApiTokens, Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_endereco';

    /**
     * @var string
     */
    protected $primaryKey = 'id_endereco';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_tipo_endereco',
        'id_unidade_federativa',
        'co_cep',
        'ds_logradouro',
        'co_numero',
        'no_cidade',
        'no_bairro',
        'ds_referencia',
        'dt_exclusao',
    ];
}
