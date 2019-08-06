<?php

namespace App\Modules\Endereco\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnderecoResource extends JsonResource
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
            'id_endereco'           => $this->id_endereco,
            'id_tipo_endereco'      => $this->id_tipo_endereco,
            'id_unidade_federativa' => $this->id_unidade_federativa,
            'co_cep'                => $this->co_cep,
            'ds_logradouro'         => $this->ds_logradouro,
            'co_numero'             => $this->co_numero,
            'no_cidade'             => $this->no_cidade,
            'no_bairro'             => $this->no_bairro,
            'ds_referencia'         => $this->ds_referencia,
            'dt_alteracao'          => $this->dt_alteracao,
            'id_usuario'            => $this->id_usuario,
        ];
    }
}
