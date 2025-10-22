<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoriaServico;
use App\Models\Tarefa;
use App\Models\RegistroDiario;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServicoDiarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Exibir tela principal com todas as categorias e tarefas
     */
    public function index(Request $request)
    {
        $data = $request->get('data', now()->format('Y-m-d'));
        $dataCarbon = Carbon::parse($data);
        $userId = Auth::id();

        // Buscar categorias com tarefas ativas
        $categorias = CategoriaServico::with(['tarefasAtivas'])
            ->where('ativo', true)
            ->get();

        // Todas as categorias são exibidas diariamente
        $categoriasParaExibir = $categorias;

        // Buscar registros do dia para o usuário logado
        // Apenas tarefas que foram marcadas como concluídas (existem no banco)
        $registrosDodia = RegistroDiario::with('tarefa')
            ->where('user_id', $userId)
            ->where('data_execucao', $data)
            ->where('concluida', true) // Só tarefas concluídas
            ->get()
            ->keyBy('tarefa_id');

        return view('servico-diario.index', compact('categoriasParaExibir', 'registrosDodia', 'data', 'dataCarbon'));
    }

    /**
     * Marcar/desmarcar tarefa como concluída
     */
    public function toggleTarefa(Request $request)
    {
        // Log para debug
        \Log::info('Toggle tarefa chamado', [
            'request_data' => $request->all(),
            'user_id' => Auth::id(),
            'authenticated' => Auth::check()
        ]);

        try {
            $request->validate([
                'tarefa_id' => 'required|exists:tarefas,id',
                'data_execucao' => 'required|date',
                'concluida' => 'required|in:0,1,true,false',
                'horario_inicio' => 'nullable|date_format:H:i',
                'horario_fim' => 'nullable|date_format:H:i',
                'observacoes' => 'nullable|string|max:1000',
            ]);

            $userId = Auth::id();

            // Converter concluida para boolean
            $concluida = in_array($request->concluida, [1, '1', 'true', true], true);

            // Garantir formato correto da data
            $dataExecucao = \Carbon\Carbon::parse($request->data_execucao)->format('Y-m-d');

            if ($concluida) {
                // MARCAR: Usar upsert para criar ou atualizar
                $dadosRegistro = [
                    'tarefa_id' => $request->tarefa_id,
                    'user_id' => $userId,
                    'data_execucao' => $dataExecucao,
                    'concluida' => true,
                    'horario_inicio' => $request->horario_inicio ?: now()->format('H:i'),
                    'horario_fim' => $request->horario_fim,
                    'observacoes' => $request->observacoes,
                    'updated_at' => now(),
                ];

                // Usar upsert para evitar problemas de constraint
                RegistroDiario::upsert(
                    [$dadosRegistro + ['created_at' => now()]],
                    ['tarefa_id', 'user_id', 'data_execucao'], // Chaves únicas
                    ['concluida', 'horario_inicio', 'horario_fim', 'observacoes', 'updated_at'] // Campos para atualizar
                );

                // Buscar o registro para retornar
                $registro = RegistroDiario::where([
                    'tarefa_id' => $request->tarefa_id,
                    'user_id' => $userId,
                    'data_execucao' => $dataExecucao,
                ])->first();

                \Log::info('Tarefa registrada/atualizada como concluída', ['id' => $registro->id ?? 'upsert']);
                $message = 'Tarefa registrada como concluída!';
            } else {
                // DESMARCAR: Deletar registro do banco
                $registro = RegistroDiario::where([
                    'tarefa_id' => $request->tarefa_id,
                    'user_id' => $userId,
                    'data_execucao' => $dataExecucao,
                ])->first();

                if ($registro) {
                    $registro->delete();
                    \Log::info('Registro de tarefa deletado', ['tarefa_id' => $request->tarefa_id, 'data' => $dataExecucao]);
                    $message = 'Tarefa desmarcada e removida do histórico.';
                    $registro = null; // Para retornar na resposta
                } else {
                    \Log::info('Tentativa de desmarcar tarefa que não existe no banco');
                    $message = 'Tarefa desmarcada.';
                    $registro = null;
                }
            }

            return response()->json([
                'success' => true,
                'registro' => $registro,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            \Log::error('Erro no toggleTarefa', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Salvar observações de uma tarefa
     */
    public function salvarObservacoes(Request $request)
    {
        $request->validate([
            'tarefa_id' => 'required|exists:tarefas,id',
            'data_execucao' => 'required|date',
            'observacoes' => 'nullable|string|max:1000',
        ]);

        $userId = Auth::id();

        $registro = RegistroDiario::updateOrCreate(
            [
                'tarefa_id' => $request->tarefa_id,
                'user_id' => $userId,
                'data_execucao' => $request->data_execucao,
            ],
            [
                'observacoes' => $request->observacoes,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Observações salvas com sucesso!'
        ]);
    }

    /**
     * Relatório de produtividade
     */
    public function relatorio(Request $request)
    {
        $dataInicio = $request->get('data_inicio', now()->subDays(7)->format('Y-m-d'));
        $dataFim = $request->get('data_fim', now()->format('Y-m-d'));
        $userId = Auth::id();

        $registros = RegistroDiario::with(['tarefa.categoriaServico'])
            ->where('user_id', $userId)
            ->whereBetween('data_execucao', [$dataInicio, $dataFim])
            ->orderBy('data_execucao', 'desc')
            ->get();

        // Estatísticas
        $totalTarefas = $registros->count();
        $tarefasConcluidas = $registros->where('concluida', true)->count();
        $percentualConclusao = $totalTarefas > 0 ? round(($tarefasConcluidas / $totalTarefas) * 100, 2) : 0;

        // Agrupamento por categoria
        $registrosPorCategoria = $registros->groupBy('tarefa.categoriaServico.nome');

        // Agrupamento por data
        $registrosPorData = $registros->groupBy('data_execucao');

        return view('servico-diario.relatorio', compact(
            'registros',
            'dataInicio',
            'dataFim',
            'totalTarefas',
            'tarefasConcluidas',
            'percentualConclusao',
            'registrosPorCategoria',
            'registrosPorData'
        ));
    }

    /**
     * Configurações das tarefas (admin)
     */
    public function configuracoes()
    {
        $categorias = CategoriaServico::with('tarefas')->get();

        return view('servico-diario.configuracoes', compact('categorias'));
    }
}
