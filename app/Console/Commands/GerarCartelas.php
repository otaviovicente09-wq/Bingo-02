<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GerarCartelas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bingo:gerar{quantidade=1000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
 public function handle(\App\Services\BingoService $service) {
    $total = $this->argument('quantidade');
    $lote = [];
    for ($i = 1; $i <= $total; $i++) {
        $nums = $service->gerarEstrutura();
        $lote[] = [
            'hash' => md5(json_encode($nums)),
            'codigo_venda' => strtoupper(\Illuminate\Support\Str::random(8)),
            'numeros' => json_encode($nums),
            'created_at' => now(),
        ];
      if (count($lote) == 100) {
    \Illuminate\Support\Facades\DB::table('cartelas')->insertOrIgnore($lote);
    $this->info("100 cartelas geradas com sucesso!");
    $lote = [];
}
    }
}
}
