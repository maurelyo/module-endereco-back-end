<?php


namespace App\Modules\Contato\Database\Seeds;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoEmailSeeder extends Seeder
{
    public function run()
    {
        $arrTipoContato = [
            'Principal',
            'Secundário',
            'Trabalho',
            'Outros',
        ];
        foreach ($arrTipoContato as $strTipoContato) {
            DB::table('tb_tipo_email')->insert([
                'no_tipo_email' => $strTipoContato
            ]);
        }
    }
}
