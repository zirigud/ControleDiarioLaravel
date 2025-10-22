@extends('layouts.main')

@section('title', 'Controle Diário - ' . $dataCarbon->format('d/m/Y'))

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Controle de Data -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fas fa-calendar-day me-2"></i>
                            Serviços do dia {{ $dataCarbon->format('d/m/Y') }}
                        </h4>
                        <small class="text-muted">{{ $dataCarbon->format('l') }}</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <form method="GET" class="d-inline-flex align-items-center">
                            <input type="date" name="data" value="{{ $data }}" class="form-control form-control-sm me-2" style="width: auto;">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>

                        <div class="btn-group ms-2" role="group">
                            <a href="{{ route('servico-diario.index', ['data' => \Carbon\Carbon::parse($data)->subDay()->format('Y-m-d')]) }}"
                               class="btn btn-outline-secondary btn-sm btn-data">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a href="{{ route('servico-diario.index', ['data' => now()->format('Y-m-d')]) }}"
                               class="btn btn-outline-primary btn-sm btn-data">
                                Hoje
                            </a>
                            <a href="{{ route('servico-diario.index', ['data' => \Carbon\Carbon::parse($data)->addDay()->format('Y-m-d')]) }}"
                               class="btn btn-outline-secondary btn-sm btn-data">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estatísticas Rápidas -->
        @if($registrosDodia->count() > 0)
        <div class="card mb-4 estatisticas">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h5 class="mb-1">{{ $registrosDodia->where('concluida', true)->count() }}</h5>
                        <small>Concluídas</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="mb-1">{{ $registrosDodia->where('concluida', false)->count() }}</h5>
                        <small>Pendentes</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="mb-1">{{ $registrosDodia->count() }}</h5>
                        <small>Total</small>
                    </div>
                    <div class="col-md-3">
                        <h5 class="mb-1">
                            {{ $registrosDodia->count() > 0 ? round(($registrosDodia->where('concluida', true)->count() / $registrosDodia->count()) * 100, 1) : 0 }}%
                        </h5>
                        <small>Progresso</small>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Categorias e Tarefas -->
        @forelse($categoriasParaExibir as $categoria)
        <div class="card categoria-card" style="border-left-color: {{ $categoria->cor }};">
            <div class="card-header" style="background-color: {{ $categoria->cor }}15;">
                <h5 class="mb-0" style="color: {{ $categoria->cor }};">
                    <i class="fas fa-folder-open me-2"></i>
                    {{ $categoria->nome }}
                </h5>
                @if($categoria->descricao)
                    <small class="text-muted">{{ $categoria->descricao }}</small>
                @endif
            </div>
            <div class="card-body">
                @forelse($categoria->tarefasAtivas as $tarefa)
                @php
                    $registro = $registrosDodia->get($tarefa->id);
                    $concluida = $registro ? $registro->concluida : false;
                @endphp
                <div class="tarefa-item {{ $concluida ? 'tarefa-concluida' : '' }}" data-tarefa-id="{{ $tarefa->id }}">
                    <div class="d-flex align-items-start">
                        <div class="form-check">
                            <input class="form-check-input tarefa-checkbox"
                                   type="checkbox"
                                   id="tarefa_{{ $tarefa->id }}"
                                   {{ $concluida ? 'checked' : '' }}
                                   data-tarefa-id="{{ $tarefa->id }}"
                                   data-data-execucao="{{ $data }}">
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-check-label fw-bold" for="tarefa_{{ $tarefa->id }}">
                                {{ $tarefa->nome }}
                            </label>
                            @if($tarefa->descricao)
                                <div class="text-muted small">{{ $tarefa->descricao }}</div>
                            @endif
                            @if($tarefa->itens_proibidos)
                                <div class="mt-1">
                                    @foreach($tarefa->itens_proibidos as $item)
                                        <span class="badge bg-warning text-dark me-1">
                                            <i class="fas fa-ban me-1"></i>{{ $item }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Campo de observações -->
                            <div class="mt-2">
                                <textarea class="form-control observacoes-input"
                                          rows="2"
                                          placeholder="Observações sobre esta tarefa..."
                                          data-tarefa-id="{{ $tarefa->id }}"
                                          data-data-execucao="{{ $data }}">{{ $registro ? $registro->observacoes : '' }}</textarea>
                            </div>
                        </div>
                        <div class="text-end">
                            @if($concluida)
                                <small class="text-success">
                                    <i class="fas fa-check-circle me-1"></i>
                                    <strong>Concluída</strong>
                                    @if($registro && $registro->horario_inicio)
                                        <br><small>{{ $registro->horario_inicio }}</small>
                                    @elseif($registro && $registro->created_at)
                                        <br><small>{{ $registro->created_at->format('H:i') }}</small>
                                    @endif
                                </small>
                            @else
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Pendente
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Nenhuma tarefa ativa nesta categoria.
                </p>
                @endforelse
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma tarefa programada para este dia</h5>
                <p class="text-muted">
                    @if($dataCarbon->format('Y-m-d') != now()->format('Y-m-d'))
                        Este pode não ser um dia de trabalho ou não há tarefas configuradas para esta data.
                    @else
                        Verifique as configurações ou entre em contato com o administrador.
                    @endif
                </p>
                <a href="{{ route('servico-diario.configuracoes') }}" class="btn btn-primary">
                    <i class="fas fa-cog me-2"></i>Configurar Tarefas
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Configurar CSRF Token para todas as requisições AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Manipular checkbox das tarefas
    $('.tarefa-checkbox').change(function() {
        const checkbox = $(this);
        const tarefaId = checkbox.data('tarefa-id');
        const dataExecucao = checkbox.data('data-execucao');
        const concluida = checkbox.is(':checked');
        const tarefaItem = checkbox.closest('.tarefa-item');

        console.log('Checkbox clicado:', {
            tarefaId: tarefaId,
            dataExecucao: dataExecucao,
            concluida: concluida
        });

        // Desabilitar temporariamente o checkbox
        checkbox.prop('disabled', true);

        $.ajax({
            url: '{{ route("servico-diario.toggle-tarefa") }}',
            method: 'POST',
            data: {
                tarefa_id: tarefaId,
                data_execucao: dataExecucao,
                concluida: concluida ? 1 : 0  // Converter boolean para 1/0
            },
            beforeSend: function(xhr) {
                console.log('Enviando requisição AJAX...');
            },
            success: function(response) {
                console.log('Resposta recebida:', response);
                if (response.success) {
                    // Atualizar visual
                    if (concluida) {
                        tarefaItem.addClass('tarefa-concluida');
                        showNotification(response.message || 'Tarefa registrada como concluída!', 'success');
                    } else {
                        tarefaItem.removeClass('tarefa-concluida');
                        showNotification(response.message || 'Tarefa removida do histórico.', 'info');
                    }

                    // Recarregar a página para atualizar estatísticas
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    // Reverter checkbox em caso de erro
                    checkbox.prop('checked', !concluida);
                    showNotification('Erro ao atualizar tarefa: ' + (response.message || 'Erro desconhecido'), 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro AJAX:', {
                    xhr: xhr,
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });

                // Reverter checkbox em caso de erro
                checkbox.prop('checked', !concluida);

                let errorMessage = 'Erro ao conectar com o servidor.';
                if (xhr.status === 419) {
                    errorMessage = 'Token CSRF expirado. Recarregue a página.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Acesso negado.';
                } else if (xhr.status === 422) {
                    errorMessage = 'Dados inválidos.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showNotification(errorMessage, 'error');
            },
            complete: function() {
                checkbox.prop('disabled', false);
                console.log('Requisição AJAX finalizada');
            }
        });
    });    // Salvar observações automaticamente
    let observacoesTimeout;
    $('.observacoes-input').on('input', function() {
        const textarea = $(this);
        const tarefaId = textarea.data('tarefa-id');
        const dataExecucao = textarea.data('data-execucao');
        const observacoes = textarea.val();

        // Debounce para evitar muitas requisições
        clearTimeout(observacoesTimeout);
        observacoesTimeout = setTimeout(function() {
            $.ajax({
                url: '{{ route("servico-diario.salvar-observacoes") }}',
                method: 'POST',
                data: {
                    tarefa_id: tarefaId,
                    data_execucao: dataExecucao,
                    observacoes: observacoes
                },
                success: function(response) {
                    if (response.success) {
                        textarea.removeClass('is-invalid').addClass('is-valid');
                        setTimeout(() => {
                            textarea.removeClass('is-valid');
                        }, 2000);
                    }
                },
                error: function() {
                    textarea.addClass('is-invalid');
                }
            });
        }, 1000);
    });

    // Função para mostrar notificações
    function showNotification(message, type) {
        const alertClass = type === 'success' ? 'alert-success' :
                          type === 'error' ? 'alert-danger' : 'alert-info';

        const notification = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);

        $('body').append(notification);

        // Auto-remover após 5 segundos
        setTimeout(() => {
            notification.alert('close');
        }, 5000);
    }
});
</script>
@endpush
