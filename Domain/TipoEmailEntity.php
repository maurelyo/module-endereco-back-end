<?php

namespace App\Modules\Contato\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoEmailEntity
 * @package App\Modules\Contato\Domain
 */
class TipoEmailEntity extends Model
{
    const ID_TIPO_EMAIL_PRINCIPAL = 1;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_email';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_email';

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
        'id_tipo_email',
        'no_tipo_email',
    ];
}
