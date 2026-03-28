<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Cartela;
use Illuminate\Support\Str;


Route::get('/', function () {
    return view('home');
});

Route::get('/admin/dashboard', function (Illuminate\Http\Request $request) {
    $busca = $request->query('search');
    $query = App\Models\Cartela::orderBy('updated_at', 'desc');

    if ($busca) {
        $query->where(function($q) use ($busca) {
            $q->where('id', $busca)->orWhere('codigo_venda', 'like', "%{$busca}%");
        });
    }

    return view('dashboard', [
        'total' => App\Models\Cartela::count(),
        'vendidas' => App\Models\Cartela::where('vendida', true)->count(),
        'lista_todos' => $query->take(15)->get()
    ]);
});

// Rota para o botão funcionar
// Rota para o botão de confirmação
Route::get('/vender-admin/{id}', function ($id) {
    $updated = Illuminate\Support\Facades\DB::table('cartelas')
                ->where('id', $id)
                ->update(['vendida' => true, 'updated_at' => now()]);

    return redirect('/admin/dashboard')->with('status', "✅ Venda da cartela #{$id} realizada!");
});

// Lógica de Validação
Route::get('/validar', function (Illuminate\Http\Request $request) {
    $codigo = $request->query('codigo');

    // Busca por ID ou pelo Código de Venda
    $cartela = App\Models\Cartela::where('id', $codigo)
                ->orWhere('codigo_venda', $codigo)
                ->first();

    if (!$cartela) {
        return redirect('/admin/dashboard')->with('status', '❌ Cartela não encontrada!');
    }

    if ($cartela->vendida) {
        return redirect('/admin/dashboard')->with('status', '⚠️ Esta cartela já foi vendida!');
    }

    // Se achou e não foi vendida, manda de volta para o Dashboard com o ID na sessão
    return redirect('/admin/dashboard')->with('validada_id', $cartela->id);
});

// Rota do Relatório (Substitua a antiga por esta)
Route::get('/admin/relatorio', function () {
    $vendas = \App\Models\Cartela::where('vendida', true)->get();
    return view('relatorio', [
        'vendas_lista' => $vendas,
        'faturamento'  => $vendas->sum('valor'),
        'vendidas'     => $vendas->count(),
        'total'        => \App\Models\Cartela::count(),
    ]);
});

Route::get('/admin/relatorio', function () {
    $vendas = \App\Models\Cartela::where('vendida', true)->get();
    return view('relatorio', [
        'vendas_lista' => $vendas,
        'faturamento'  => $vendas->sum('valor'),
        'vendidas'     => $vendas->count(),
        'total'        => \App\Models\Cartela::count(),
    ]);
});

Route::post('/admin/gerar-cartelas', function (Illuminate\Http\Request $request) {
    $qtd = $request->quantidade;
    $preco = $request->preco; // Este é o valor que vem do card

    for ($i = 0; $i < $qtd; $i++) {
        $codigo = strtoupper(Illuminate\Support\Str::random(5));

        \App\Models\Cartela::create([
            'codigo_venda' => $codigo,
            'vendida'      => false,
            'hash'         => md5($codigo . uniqid()),
            'numeros'      => collect(range(1, 75))->random(24)->sort()->implode(','),
            'valor'        => $preco, // <-- AQUI: Salva o preço exato que você digitou
        ]);
    }

    return back()->with('success', "Lote gerado com sucesso!");
});

Route::post('/admin/resetar-bingo', function () {
    \App\Models\Cartela::truncate();
    return back()->with('success', 'Sistema zerado!');
})->name('admin.resetar');
