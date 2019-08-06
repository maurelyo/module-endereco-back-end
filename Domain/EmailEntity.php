<?php

namespace App\Modules\Contato\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EmailEntity
 * @package App\Modules\Contato\Domain
 */
class EmailEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_email';

    /**
     * @var string
     */
    protected $primaryKey = 'id_email';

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
        'id_tipo_email',
        'ds_email',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
