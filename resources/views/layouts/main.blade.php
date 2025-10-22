<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Controle de Serviço Diário')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .categoria-card {
            border-left: 4px solid;
            margin-bottom: 1.5rem;
        }
        .tarefa-item {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e9ecef;
            padding: 0.75rem 0;
        }
        .tarefa-item:last-child {
            border-bottom: none;
        }
        .tarefa-checkbox {
            transform: scale(1.2);
            margin-right: 0.75rem;
        }
        .tarefa-concluida {
            background-color: #d4edda;
            text-decoration: line-through;
            opacity: 0.8;
        }
        .observacoes-input {
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .btn-data {
            margin: 0 0.25rem;
        }
        .estatisticas {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('servico-diario.index') }}">
                <i class="fas fa-clipboard-check me-2"></i>
                Controle de Serviço Diário
            </a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('servico-diario.index') }}">
                    <i class="fas fa-home me-1"></i>Início
                </a>
                <a class="nav-link" href="{{ route('servico-diario.relatorio') }}">
                    <i class="fas fa-chart-bar me-1"></i>Relatórios
                </a>
                <a class="nav-link" href="{{ route('servico-diario.configuracoes') }}">
                    <i class="fas fa-cog me-1"></i>Configurações
                </a>
            </div>

            @auth
                <div class="navbar-text text-light ms-3">
                    <i class="fas fa-user me-1"></i>{{ Auth::user()->name }}
                </div>
                <div class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-edit me-2"></i>Perfil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Sair
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-light text-center py-3 mt-5">
        <div class="container">
            <small class="text-muted">
                Controle de Serviço Diário - {{ date('Y') }}
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Scripts personalizados -->
    @stack('scripts')
</body>
</html>
