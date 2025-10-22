@extends('layouts.main')

@section('title', 'Relatórios - Serviço Diário')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Relatório de Produtividade
                        </h4>
                    </div>
                    <div class="col-md-6">
                        <form method="GET" class="row g-2">
                            <div class="col-auto">
                                <input type="date" name="data_inicio" value="{{ $dataInicio }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-auto">
                                <input type="date" name="data_fim" value="{{ $dataFim }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estatísticas Gerais -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-success">{{ $tarefasConcluidas }}</h3>
                        <p class="mb-0">Tarefas Concluídas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-warning">{{ $totalTarefas - $tarefasConcluidas }}</h3>
                        <p class="mb-0">Tarefas Pendentes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary">{{ $totalTarefas }}</h3>
                        <p class="mb-0">Total de Tarefas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-info">{{ $percentualConclusao }}%</h3>
                        <p class="mb-0">Taxa de Conclusão</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registros por Categoria -->
        @if($registrosPorCategoria->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Produtividade por Categoria</h5>
            </div>
            <div class="card-body">
                @foreach($registrosPorCategoria as $categoria => $registros)
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $categoria }}</strong>
                        <span class="badge bg-primary">{{ $registros->count() }} tarefas</span>
                    </div>
                    <div class="progress mt-2">
                        @php
                            $concluidasCategoria = $registros->where('concluida', true)->count();
                            $percentualCategoria = $registros->count() > 0 ? ($concluidasCategoria / $registros->count()) * 100 : 0;
                        @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $percentualCategoria }}%">
                            {{ round($percentualCategoria, 1) }}%
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Histórico Detalhado -->
        @if($registrosPorData->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Histórico Detalhado</h5>
            </div>
            <div class="card-body">
                @foreach($registrosPorData as $data => $registrosData)
                <div class="mb-4">
                    <h6 class="text-primary">{{ \Carbon\Carbon::parse($data)->format('d/m/Y - l') }}</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Categoria</th>
                                    <th>Tarefa</th>
                                    <th>Status</th>
                                    <th>Observações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrosData as $registro)
                                <tr>
                                    <td>
                                        <span class="badge" style="background-color: {{ $registro->tarefa->categoriaServico->cor }};">
                                            {{ $registro->tarefa->categoriaServico->nome }}
                                        </span>
                                    </td>
                                    <td>{{ $registro->tarefa->nome }}</td>
                                    <td>
                                        @if($registro->concluida)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> Concluída
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock"></i> Pendente
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registro->observacoes)
                                            <small>{{ $registro->observacoes }}</small>
                                        @else
                                            <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum registro encontrado</h5>
                <p class="text-muted">Não há dados para o período selecionado.</p>
                <a href="{{ route('servico-diario.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Começar a Registrar
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
