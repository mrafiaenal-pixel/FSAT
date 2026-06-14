<?php
session_start();

use App\interface\Status;
use App\controller\Voucher;
use App\controller\User;
use App\Menu\Kopi;
use App\Menu\NonKopi;

require_once 'app/interface/status.php';
require_once 'app/controller/voucher.php';
require_once 'app/controller/user.php';
require_once 'app/menu/Kopi.php';
require_once 'app/menu/nonkopi.php';

class Pesanan implements Status
{
    public $daftarMenu;
    public $totalHarga;
    public  function __construct($th)
    {
        $this->totalHarga = $th;
    }
    public function status()
    {
        return "berhasil";
    }
}

$dataaa = $_SESSION['datakopii'];
$ko = new Kopi($dataaa['menu'], $dataaa['ukuran']);
$usr = new User($dataaa['nama']);
$dataa = $ko->pesanan();
$nm = new Pesanan($dataa['total']);



$nmm =  $usr->nama . "<br>";
$mnn = $dataa['menu']  . "<br>";
$hgg = $dataa['harga']  . "<br>";
$tgg = $nm->totalHarga  . "<br>";
$ukk = $dataa['ukuran']  . "<br>";
$ppp = $usr->getPoin()  . "<br>";
$call = $dataaa['call'];

$datapesanan = [];
$datapesanan += [
    'nama' => $nmm,
    'mnn' => $mnn,
    'hgg' => $hgg,
    'tgg' => $tgg,
    'ukk' => $ukk,
    'ppp' => $ppp,
    'vrr' => $_SESSION['haha'],
    'call' => $call
];
$datanonkopp = $_SESSION['datanonkopii'];
$ko = new NonKopi($datanonkopp['menu'], $datanonkopp['rasa']);
$usr = new User($datanonkopp['nama']);
$dataa = $ko->pesanan();
$nm = new Pesanan($dataa['total']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table>
        <thead>
            <tr>
                <td>nama</td>
                <td>menu</td>
                <td>harga</td>
                <td>total harga</td>
                <td>ukuran</td>
                <td>point</td>
                <td>vocher</td>
                <td>call</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $datapesanan['nama'];  ?></td>
                <td><?= $datapesanan['mnn']; ?></td>
                <td><?= $datapesanan['hgg']; ?></td>
                <td><?= $datapesanan['tgg']; ?></td>
                <td><?= $datapesanan['ukk']; ?></td>
                <td><?= $datapesanan['ppp']; ?></td>
                <td><?= $datapesanan['vrr']; ?></td>
                <td><?= $datapesanan['call']; ?></td>
            </tr>
        </tbody>
    </table>
    <?php
    foreach ($datapesanan as $dp => $id) {
        echo $datapesanan['nama'];
        echo $datapesanan['mnn'];
        echo $datapesanan['hgg'];
        echo $datapesanan['tgg'];
        echo $datapesanan['ukk'];
        echo $datapesanan['ppp'];
        echo $datapesanan['vrr'];
        echo $datapesanan['call'];
    }
    ?>
</body>

</html>
<a href="input.php">unput</a>