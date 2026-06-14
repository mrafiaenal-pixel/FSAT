<?php
namespace App\controller;
use App\controller\Voucher;
abstract class Menu {
    public $menu;
    public $harga;
    public function __construct($mn,$hr)
    {
        $this->menu = $mn ;
        $this->harga =$hr ;
    }
    public function hargaAwal(){
        return number_format($this->harga , 0 , ',' , '.');
    }

        use Voucher;
}



