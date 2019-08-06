<?php


namespace App\Modules\Contato\Database\Seeds;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoTelefoneSeeder extends Seeder
{
    public function run()
    {
        $arrTipoContato = [
            'Celular',
            'Casa',
            'Trabalho',
            'Fax',
            'Outros',
        ];
        foreach ($arrTipoContato as $strTipoContato) {
            DB::table('tb_tipo_telefone')->insert([
                'no_tipo_telefone' => $strTipoContato
            ]);
        }
    }
}
