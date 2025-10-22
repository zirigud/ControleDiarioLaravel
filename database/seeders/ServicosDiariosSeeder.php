<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicosDiariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categorias de serviço
        $categorias = [
            [
                'nome' => 'VR MASTER',
                'descricao' => 'Verificações diárias do sistema VR Master',
                'cor' => '#28a745',
                'frequencia_dias' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($categorias as $categoria) {
            $categoriaId = DB::table('categorias_servico')->insertGetId($categoria);

            // Tarefas específicas para cada categoria
            $tarefas = [];

            if ($categoria['nome'] === 'VR MASTER') {
                $tarefas = [
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Consultar estoque por todas as lojas',
                        'descricao' => 'Na tela venda diária e no acompanhamento de estoque',
                        'ordem' => 1,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Consultar venda na tela venda diária',
                        'descricao' => 'Usando consulta de venda filtrando por loja',
                        'ordem' => 2,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Consultar venda PDV',
                        'descricao' => 'Para cancelamentos, descontos etc',
                        'ordem' => 3,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Consultar metas',
                        'descricao' => 'Na tela metas e no balancete sintético',
                        'ordem' => 4,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Consultar notas fiscais',
                        'descricao' => 'Menu nota fiscal, nota saída, emissão dos dias anteriores',
                        'ordem' => 5,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Verificar BI',
                        'descricao' => 'Análise dos dados de Business Intelligence',
                        'ordem' => 6,
                    ],
                    [
                        'categoria_servico_id' => $categoriaId,
                        'nome' => 'Verificar itens proibidos',
                        'descricao' => 'Monitorar carcaça bovina e refrigerante',
                        'ordem' => 7,
                        'itens_proibidos' => json_encode(['carcaça bovina', 'refrigerante']),
                    ],
                ];
            }

            foreach ($tarefas as $tarefa) {
                $tarefa['created_at'] = now();
                $tarefa['updated_at'] = now();
                DB::table('tarefas')->insert($tarefa);
            }
        }
    }
}
