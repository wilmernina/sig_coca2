<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UbicacionMensuraSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // UDESY (YUNGAS) - AUTORIZADAS
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'FRANZ TAMAYO', 'municipio_area' => 'APOLO'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'MUEÑCAS', 'municipio_area' => 'AUCAPATA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'MUEÑCAS', 'municipio_area' => 'AYATA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'MURILLO', 'municipio_area' => 'NUESTRA S. DE LA PAZ'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'CARANAVI', 'municipio_area' => 'CARANAVI'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'CARANAVI', 'municipio_area' => 'ALTO BENI'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'BAUTISTA SAAVEDRA', 'municipio_area' => 'CHARAZANI'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'LARECAJA', 'municipio_area' => 'MAPIRI'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'LARECAJA', 'municipio_area' => 'GUANAY'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'SUD YUNGAS', 'municipio_area' => 'LA ASUNTA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'INQUISIVI', 'municipio_area' => 'INQUISIVI'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'INQUISIVI', 'municipio_area' => 'CAJUATA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'INQUISIVI', 'municipio_area' => 'LICOMA'],

            // UDESY (YUNGAS) - NO AUTORIZADAS
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'FRANZ TAMAYO', 'municipio_area' => 'APOLO'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'ABEL ITURRALDE', 'municipio_area' => 'IXIAMAS'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'ABEL ITURRALDE', 'municipio_area' => 'SAN BUENAVENTURA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'LARECAJA', 'municipio_area' => 'TEOPONTE'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'BENI', 'municipio_area' => 'JOSE BALLIVIAN'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'COCHABAMBA', 'municipio_area' => 'COCAPATA'],
            ['unidad_ejecutora' => 'UDESY', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'COCHABAMBA', 'municipio_area' => 'AYOPAYA'],

            // UDESTRO (TROPICO) - AUTORIZADAS
            ['unidad_ejecutora' => 'UDESTRO', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'F.U.C.U.', 'municipio_area' => 'CENTRALES UNIDAS'],
            ['unidad_ejecutora' => 'UDESTRO', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'F.E.C.CH.', 'municipio_area' => 'CHIMORE'],
            ['unidad_ejecutora' => 'UDESTRO', 'tipo_zona' => 'AUTORIZADA', 'provincia_federacion' => 'YUNGAS DE VANDIOLA', 'municipio_area' => 'VANDIOLA'],

            // UDESTRO (TROPICO) - NO AUTORIZADAS
            ['unidad_ejecutora' => 'UDESTRO', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'COCHABAMBA', 'municipio_area' => 'P.N.C. CARRASCO'],
            ['unidad_ejecutora' => 'UDESTRO', 'tipo_zona' => 'NO AUTORIZADA', 'provincia_federacion' => 'BENI', 'municipio_area' => 'P.N. ISIBORO SÉCURE'],
        ];

        foreach ($data as $item) {
            DB::table('ubicacion_mensuras')->insert(array_merge($item, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
