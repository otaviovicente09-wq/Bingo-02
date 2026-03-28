<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório Gerencial - Bingo Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } } /* Esconde o botão ao imprimir */
        body { background: #fff; font-family: sans-serif; }
        .report-header { border-bottom: 2px solid #1e3c72; margin-bottom: 30px; padding-bottom: 10px; }
    </style>
</head>
<body class="p-5">

    <div class="container">
        <div class="report-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="display-6 fw-bold text-primary">Bingo Progress 4.0</h1>
                <p class="text-muted">Relatório de Desempenho Logístico e Financeiro</p>
            </div>
            <button onclick="window.print()" class="btn btn-dark no-print">🖨️ Imprimir PDF</button>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-4">
                <div class="card p-3 text-center border-2">
                    <div class="small fw-bold">ARRECADAÇÃO</div>
                    <div class="h3 text-success">R$ {{ number_format($faturamento, 2, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="card p-3 text-center border-2">
                    <div class="small fw-bold">CARTELAS VENDIDAS</div>
                    <div class="h3">{{ $vendidas }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="card p-3 text-center border-2">
                    <div class="small fw-bold">TAXA DE ADESÃO</div>
                    <div class="h3 text-primary">{{ number_format(($vendidas/$total)*100, 1) }}%</div>
                </div>
            </div>
        </div>

        <h4 class="mb-3">Detalhamento de Vendas Externas</h4>
        <table class="table table-striped border">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Data da Venda</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendas_lista as $v)
                <tr>
                    <td>#{{ $v->id }}</td>
                    <td>{{ $v->codigo_venda }}</td>
                    <td>{{ $v->updated_at->format('d/m/Y H:i') }}</td>
                    <td>R$ {{ number_format($v->valor, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
