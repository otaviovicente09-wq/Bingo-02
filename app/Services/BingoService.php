<?php

namespace App\Services;

class BingoService {
    public function gerarEstrutura() {
        $regras = ['B'=>[1,15,5], 'I'=>[16,30,5], 'N'=>[31,45,4], 'G'=>[46,60,5], 'O'=>[61,75,5]];
        $res = [];
        foreach($regras as $l => $c) {
            $res[$l] = collect(range($c[0], $c[1]))->random($c[2])->sort()->values()->toArray();
        }
        return $res;
    }
}
