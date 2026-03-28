<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>TELÃO - BINGO PROGRESS (10 POR LINHA)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: white;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .grid-container {
            display: grid;
            /* Define 10 colunas de tamanhos iguais */
            grid-template-columns: repeat(10, 1fr);
            gap: 15px;
            padding: 30px;
            flex-grow: 1;
        }
        .numero {
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 3px solid #222;
            font-size: 2.2rem; /* Aumentei a fonte para destacar mais */
            font-weight: 800;
            transition: 0.2s;
            color: #333;
            cursor: pointer;
            background: #111;
        }
        .sorteado {
            background-color: #ffc107;
            color: #000 !important;
            border-color: #fff;
            box-shadow: 0 0 25px rgba(255, 193, 7, 0.6);
            transform: scale(1.05);
        }
        .ultimo-sorteado {
            background-color: #0d6efd;
            color: white !important;
            animation: pulse-blue 1s infinite;
            border-color: #fff;
            z-index: 10;
        }
        @keyframes pulse-blue {
            0% { box-shadow: 0 0 0px #0d6efd; }
            50% { box-shadow: 0 0 30px #0d6efd; transform: scale(1.1); }
            100% { box-shadow: 0 0 0px #0d6efd; }
        }
        .painel-inferior {
            padding: 25px;
            background: #0a0a0a;
            border-top: 3px solid #222;
        }
        .last-call-box {
            background: #222;
            padding: 10px 30px;
            border-radius: 50px;
            border: 2px solid #ffc107;
        }
    </style>
</head>
<body class="text-center">
    <div class="pt-4">
        <h1 class="display-4 fw-bold text-warning mb-0">BINGO PROGRESS</h1>
        <p class="text-muted text-uppercase fw-bold" style="letter-spacing: 3px;">Painel de Conferência</p>
    </div>

    <div class="grid-container">
        @for ($i = 1; $i <= 75; $i++)
            <div id="num-{{ $i }}" class="numero" onclick="marcarNumero({{ $i }})">
                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
            </div>
        @endfor
    </div>

    <div class="painel-inferior d-flex justify-content-around align-items-center">
        <div class="last-call-box">
            <span class="h3 mb-0">ÚLTIMA PEDRA: <span id="display-ultimo" class="text-warning fw-bold">--</span></span>
        </div>
        <button onclick="resetarBingo()" class="btn btn-outline-danger btn-lg px-5">Reiniciar Sorteio</button>
    </div>

    <script>
        function marcarNumero(n) {
            const el = document.getElementById('num-' + n);
            const display = document.getElementById('display-ultimo');

            if(el.classList.contains('sorteado')) {
                el.classList.remove('sorteado', 'ultimo-sorteado');
                display.innerText = "--";
            } else {
                document.querySelectorAll('.ultimo-sorteado').forEach(x => x.classList.remove('ultimo-sorteado'));
                el.classList.add('sorteado', 'ultimo-sorteado');
                display.innerText = n.toString().padStart(2, '0');
            }
        }

        function resetarBingo() {
            if(confirm('Atenção: Isso limpará todo o telão para uma nova rodada. Deseja continuar?')) {
                document.querySelectorAll('.numero').forEach(x => x.classList.remove('sorteado', 'ultimo-sorteado'));
                document.getElementById('display-ultimo').innerText = "--";
            }
        }
    </script>
</body>
</html>
