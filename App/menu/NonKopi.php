<?php

namespace App\Menu;
use App\controller\Menu;

class NonKopi extends Menu {
    public $rasa;
    public function __construct($mn, $rs)
    {
        parent::__construct($mn,$this->harga($rs));
        $this->rasa = $rs;
    }
    public  function pesanan()
    {
        return $dataKopi = [
            'menu' => $this->menu,
            'harga' => parent::hargaAwal(),
            'ukuran' => $this->rasa,
            'total' => $this->hasil()

        ];
    }
    public function harga($rs){
        $dat = [
            'mangga' => 100000,
            'strawberi' => 100000,
            'berry' => 100000,
        ];
        return $dat[$rs];
    }
}
