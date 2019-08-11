<?php

namespace App\Modules\Contato\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DdiEntity
 * @package App\Modules\Contato\Domain
 */
class DdiEntity extends Model
{
    const ID_DDI_BRASIL = 48;

    /**
     * @var string
     */
    protected $table = 'tb_ddi';

    /**
     * @var string
     */
    protected $primaryKey = 'id_ddi';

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
        'co_ddi',
        'no_pais',
    ];
}
