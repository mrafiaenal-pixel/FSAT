<?php
namespace App\Menu;
use App\controller\Menu;
require_once '../SAT/App/controller/Menu.php';
class Kopi extends Menu {
    public $ukuran;
    public function __construct($mn, $uk)
    {
        $hg = [0,5000,1000];
        if($uk == "small"){
            parent::__construct($mn, (int) $this->harga($mn) );
            }else if($uk == "medium") {
            parent::__construct($mn, (int)$this->harga($mn)  + (int)$hg[1]);
        }else {
            parent::__construct($mn, (int)$this->harga($mn) + (int)$hg[2]);
        }
        
        $this->ukuran = $uk;
    }
    public function pesanan(){
        return $dataKopi = [
            'menu' => $this->menu,
            'harga' => parent::hargaAwal(),
            'ukuran' => $this->ukuran,
            'total' => $this->hasil()

        ];
    }
    public function harga($mn){
        $kop = [
            'americano' => 11000,
            'capucino' => 14000,
            'jabano' => 16000
        ];
        return $kop[$mn];
    }
}
