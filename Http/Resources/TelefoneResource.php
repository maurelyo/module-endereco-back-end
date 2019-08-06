<?php

namespace App\Modules\Contato\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelefoneResource extends JsonResource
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
            'id_telefone'       => $this->id_telefone,
            'id_tipo_telefone'  => $this->id_tipo_telefone,
            'id_ddi'            => $this->id_ddi,
            'nu_telefone'       => $this->nu_telefone,
            'dt_alteracao'      => $this->dt_alteracao,
            'id_usuario'        => $this->id_usuario,
        ];
    }
}
