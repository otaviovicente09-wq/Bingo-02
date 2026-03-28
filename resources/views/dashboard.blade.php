<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Vendas - Bingo Progress</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar { background-color: #1e3c72; shadow: 0 2px 4px rgba(0,0,0,.1); }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,.05); margin-bottom: 20px; }
        .stat-card { border-left: 5px solid #1e3c72; }
        .btn-primary { background-color: #1e3c72; border: none; }
        .btn-primary:hover { background-color: #2a5298; }
        .badge-venda { font-size: 0.9em; padding: 6px 12px; }
        /* Ajuste para a tabela não quebrar layout */
        .datatable-wrapper { padding: 20px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">⬅ Bingo Progress 4.0</a>
            <span class="navbar-text text-white">Administração de Vendas</span>
        </div>
    </nav>

    <div class="container">

        @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif



        <div class="row">
            <div class="col-md-6">
                <div class="card stat-card p-3">
                    <div class="text-muted small fw-bold">TOTAL DE CARTELAS</div>
                    <div class="h2 fw-bold">{{ $total }}</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card p-3" style="border-left-color: #198754;">
                    <div class="text-muted small fw-bold text-success">CARTELAS VENDIDAS</div>
                    <div class="h2 fw-bold text-success">{{ $vendidas }}</div>
                </div>
            </div>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-3">Validar Nova Cartela</h5>
            <form action="/validar" method="GET" class="row g-2">
                <div class="col-md-10">
                    <input type="text" name="codigo" class="form-control form-control-lg" placeholder="Digite o ID ou o Código da Cartela..." required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Verificar</button>
                </div>
            </form>

            @if(session('validada_id'))
    <div class="alert alert-info d-flex justify-content-between align-items-center mt-3 shadow-sm border-0">
        <div>
            <strong>🔍 Cartela Encontrada!</strong> Confirmar venda da #{{ session('validada_id') }}?
        </div>
        <a href="/vender-admin/{{ session('validada_id') }}" class="btn btn-success fw-bold">Confirmar Pagamento</a>
    </div>
@endif

        </div>

        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Histórico e Gerenciamento de Estoque</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelaVendas">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Código</th>
                            <th>Status</th>
                            <th>Última Atualização</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lista_todos as $venda)
                        <tr style="{{ $venda->vendida ? 'background-color: #f0fff4;' : '' }}">
                            <td class="fw-bold">#{{ $venda->id }}</td>
                            <td><code>{{ $venda->codigo_venda }}</code></td>
                            <td>
                                @if($venda->vendida)
                                    <span class="badge bg-success badge-venda">✅ Vendida</span>
                                @else
                                    <span class="badge bg-warning text-dark badge-venda">⏳ Disponível</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $venda->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                @if(!$venda->vendida)
                                    <a href="/vender/{{ $venda->id }}" class="btn btn-sm btn-outline-primary">Marcar Venda</a>
                                @else
                                    <span class="text-success small fw-bold">Paga</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabelaElemento = document.querySelector("#tabelaVendas");
            if(tabelaElemento) {
                new simpleDatatables.DataTable(tabelaElemento, {
                    searchable: true,
                    fixedHeight: false,
                    perPage: 15,
                    labels: {
                        placeholder: "Pesquisar na tabela...",
                        perPage: "{select} por página",
                        noRows: "Nenhum registro encontrado",
                        info: "Mostrando {start} até {end} de {rows} cartelas",
                    }
                });
            }
        });
    </script>
</body>
</html>
