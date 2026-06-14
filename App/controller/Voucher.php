<?php
namespace App\controller;

trait Voucher {
    private $diskon = 0.1;
    public $kodeDiskon;

    public function hasil(){
        return $this->harga - ($this->harga * $this->diskon);
    }
}
