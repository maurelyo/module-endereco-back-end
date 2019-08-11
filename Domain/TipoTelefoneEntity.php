<?php

namespace App\Modules\Contato\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoTelefoneEntity
 * @package App\Modules\Contato\Domain
 */
class TipoTelefoneEntity extends Model
{
    const ID_TIPO_TELEFONE_OUTROS = 5;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_telefone';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_telefone';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_tipo_telefone',
        'no_tipo_telefone',
    ];
}
