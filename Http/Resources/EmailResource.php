<?php

namespace App\Modules\Contato\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id_email'      => $this->id_email,
            'id_tipo_email' => $this->id_tipo_email,
            'ds_email'      => $this->ds_email,
            'dt_alteracao'  => $this->dt_alteracao,
            'id_usuario'    => $this->id_usuario
        ];
    }
}
