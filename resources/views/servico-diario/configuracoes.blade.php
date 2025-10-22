@extends('layouts.main')

@section('title', 'Configurações - Serviço Diário')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="mb-0">
                    <i class="fas fa-cog me-2"></i>
                    Configurações do Sistema
                </h4>
                <p class="text-muted mb-0">Gerencie as categorias e tarefas do seu controle diário</p>
            </div>
        </div>

        @foreach($categorias as $categoria)
        <div class="card mb-4" style="border-left: 4px solid {{ $categoria->cor }};">
            <div class="card-header" style="background-color: {{ $categoria->cor }}15;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1" style="color: {{ $categoria->cor }};">
                            {{ $categoria->nome }}
                        </h5>
                        <small class="text-muted">
                            {{ $categoria->descricao }}
                            @if($categoria->frequencia_dias > 1)
                                - A cada {{ $categoria->frequencia_dias }} dias
                            @else
                                - Diário
                            @endif
                        </small>
                    </div>
                    <div>
                        <span class="badge {{ $categoria->ativo ? 'bg-success' : 'bg-secondary' }}">
                            {{ $categoria->ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($categoria->tarefas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th>Tarefa</th>
                                <th>Descrição</th>
                                <th width="15%">Status</th>
                                <th width="15%">Obrigatória</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categoria->tarefas->sortBy('ordem') as $tarefa)
                            <tr>
                                <td>{{ $tarefa->ordem }}</td>
                                <td>
                                    <strong>{{ $tarefa->nome }}</strong>
                                    @if($tarefa->itens_proibidos)
                                        <div class="mt-1">
                                            @foreach($tarefa->itens_proibidos as $item)
                                                <span class="badge bg-warning text-dark me-1">
                                                    <i class="fas fa-ban me-1"></i>{{ $item }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($tarefa->descricao)
                                        <small class="text-muted">{{ $tarefa->descricao }}</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $tarefa->ativa ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $tarefa->ativa ? 'Ativa' : 'Inativa' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $tarefa->obrigatoria ? 'bg-primary' : 'bg-secondary' }}">
                                        {{ $tarefa->obrigatoria ? 'Sim' : 'Não' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-3">
                    <i class="fas fa-tasks fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">Nenhuma tarefa configurada para esta categoria</p>
                </div>
                @endif
            </div>
        </div>
        @endforeach

        <!-- Informações do Sistema -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Informações do Sistema
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Como funciona o sistema:</h6>
                        <ul class="small text-muted">
                            <li><strong>VR MASTER:</strong> Verificações diárias do sistema</li>
                            <li><strong>VR FRENTE:</strong> Verificações a cada 5 dias</li>
                            <li><strong>ESTOQUE → CONSUMO:</strong> Controle diário de itens</li>
                            <li>Use os checkboxes para marcar tarefas concluídas</li>
                            <li>Adicione observações quando necessário</li>
                            <li>Visualize relatórios de produtividade</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Funcionalidades:</h6>
                        <ul class="small text-muted">
                            <li>✅ Controle por checkboxes</li>
                            <li>📝 Campo de observações por tarefa</li>
                            <li>📊 Relatórios de produtividade</li>
                            <li>🎯 Estatísticas em tempo real</li>
                            <li>📅 Navegação por datas</li>
                            <li>🔍 Filtros por período</li>
                        </ul>
                    </div>
                </div>

                <hr>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Dica:</strong> Para modificar as tarefas e categorias, você precisa editar o banco de dados ou criar uma interface administrativa.
                    Entre em contato com o desenvolvedor para personalizações avançadas.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
