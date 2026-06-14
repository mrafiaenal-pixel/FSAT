<?php
namespace App\controller;

class User {
    public $nama;
    private $poinMember;


    public function __construct($nm)
    {
        $this->nama = $nm;
        $this->poinMember += 2;
    }
    public function getPoin(){
        return $this->poinMember;
    }

}


?>