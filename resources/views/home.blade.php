<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bingo Progress - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 100px 0; margin-bottom: 50px; }
        .card-menu { transition: transform 0.3s; border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .card-menu:hover { transform: translateY(-10px); }
        .icon-box { font-size: 3rem; margin-bottom: 20px; color: #1e3c72; }
    </style>
</head>
<body>

<div class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Bingo Progress 4.0</h1>
        <p class="lead">Sistema Inteligente de Gestão e Automação de Sorteios</p>
    </div>
</div>

<div class="container">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card card-menu h-100 text-center p-4">
                <div class="icon-box">💰</div>
                <h3>PDV e Vendas</h3>
                <p class="text-muted">Validar códigos, vender cartelas e acompanhar o faturamento em tempo real.</p>
                <a href="/admin/dashboard" class="btn btn-primary mt-auto">Acessar Painel</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-menu h-100 text-center p-4">
                <div class="icon-box">📺</div>
                <h3>Painel do Telão</h3>
                <p class="text-muted">Projete o sorteio em tempo real.</p>
                <a href="/admin/telao" target="_blank" class="btn btn-warning mt-auto fw-bold">Abrir Telão</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-menu h-100 text-center p-4">
                <div class="icon-box">📊</div>
                <h3>Relatórios</h3>
                <p class="text-muted">Análise de desempenho, fluxo de caixa e estatísticas do projeto.</p>
                <a href="/admin/relatorio" class="btn btn-outline-primary mt-auto">Acessar Relatório</a>
            </div>
        </div>

       <div class="col-md-3">
    <div class="card card-menu h-100 text-center p-4 border-0 shadow-sm" style="border-radius: 15px;">
        <div class="icon-box mb-2" style="font-size: 2.5rem;">📦</div>
        <h3 class="fw-bold" style="color: #1a2a40;">Gestão de Lotes</h3>
        <p class="text-muted small">Defina a quantidade e o valor das cartelas</p>

        <form action="/admin/gerar-cartelas" method="POST" class="mt-auto">
            @csrf
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label small fw-bold mb-1">Qtd.</label>
                    <input type="number" name="quantidade" class="form-control form-control-sm text-center" placeholder="0" required min="1">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold mb-1">Preço</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light">R$</span>
                        <input type="number" name="preco" class="form-control form-control-sm text-center" placeholder="0.00" step="0.01" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-dark w-100 fw-bold py-2 shadow-sm" style="background-color: #1a2a40; border-radius: 10px;">
                Gerar Agora
            </button>
        </form>
        <div class="col-md-3">
    <div class="card card-menu h-100 text-center p-4 border-0 shadow-sm">

        <div class="mt-3 pt-3 border-top">
            <form action="{{ route('admin.resetar') }}" method="POST" onsubmit="return confirm('ATENÇÃO: Isso vai apagar todas as cartelas do banco de dados. Confirma?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="fas fa-trash-alt me-1"></i> Limpar Tudo
                </button>
            </form>
        </div>
    </div>
</div>
    </div>
</div>
</div>
    </div>
</div>

<footer class="text-center mt-5 p-4 text-muted">
    &copy; 2026 Bingo Progress 
</footer>

</body>
</html>
