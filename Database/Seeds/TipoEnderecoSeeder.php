<?php


namespace App\Modules\Endereco\Database\Seeds;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoEnderecoSeeder extends Seeder
{
    public function run()
    {
        $arrTipoEndereco = [
            'Residencial',
            'Comercial',
            'Cobrança',
            'Correspondência',
            'Outros',
        ];
        foreach ($arrTipoEndereco as $strTipoEndereco) {
            DB::table('tb_tipo_endereco')->insert([
                'no_tipo_endereco' => $strTipoEndereco
            ]);
        }
    }
}
