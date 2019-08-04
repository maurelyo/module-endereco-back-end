<?php

namespace App\Modules\Endereco\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

/**
 * Class UnidadeFederativaEntity
 * @package App\Modules\Endereco\Domain
 */
class UnidadeFederativaEntity extends Authenticatable
{
    use Uuids, HasApiTokens, Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_unidade_federativa';

    /**
     * @var string
     */
    protected $primaryKey = 'id_unidade_federativa';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_unidade_federativa',
        'no_unidade_federativa',
        'sg_unidade_federativa',
    ];
}
