<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReceitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Receita::create([
            'titulo' => 'Linguiça',
            'descricao' => 'Comida feita na hora.',
            'ingredientes' => 'Linguiça e óleo',
            'modo_preparo' => 'Pegue a panela, despeje óleo e com a panela quente, coloque as linguiças na panela para fritar.',
        ]);
    }
}
