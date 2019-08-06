<?php

namespace App\Modules\Contato\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TelefoneEntity
 * @package App\Modules\Contato\Domain
 */
class TelefoneEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_telefone';

    /**
     * @var string
     */
    protected $primaryKey = 'id_telefone';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';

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
        'id_ddi',
        'nu_telefone',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
