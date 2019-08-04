<?php

namespace App\Modules\Endereco\Domain;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

/**
 * Class TipoEnderecoEntity
 * @package App\Modules\Endereco\Domain
 */
class TipoEnderecoEntity extends Authenticatable
{
    use HasApiTokens, Notifiable;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_endereco';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_endereco';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_tipo_endereco',
        'no_tipo_endereco',
    ];
}
