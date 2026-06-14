<?php
session_start();

use App\interface\Status;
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


if (isset($_SESSION['semuapesanan'])) {
    $_SESSION['semuapesanan'] = [];
}



if (isset($_SESSION['datanonkopii'])) {
    $datanonkopp = $_SESSION['datanonkopii'];

    $ko_non = new NonKopi($datanonkopp['menu'], $datanonkopp['rasa']);
    $usr_non = new User($datanonkopp['nama']);
    $dataa_non = $ko_non->pesanan();
    $nm_non = new Pesanan($dataa_non['total']);


    $_SESSION['semua_pesanan'][] = [
        'nama' => $usr_non->nama,
        'mnn'  => $dataa_non['menu'],
        'hgg'  => $dataa_non['harga'],
        'tgg'  => $nm_non->totalHarga,
        'ukk'  => $dataa_non['ukuran'] ?? '-',
        'ppp'  => $usr_non->getPoin(),
        'vrr'  => $_SESSION['haha'] ?? '-',
        'call' => $datanonkopp['call'] ?? '-'
    ];


    unset($_SESSION['datanonkopii']);
}


if (isset($_SESSION['datakopii'])) {
    $datakopii = $_SESSION['datakopii'];

    $ko_kopi = new Kopi($datakopii['menu'], $datakopii['ukuran']);
    $usr_kopi = new User($datakopii['nama']);
    $dataa_kopi = $ko_kopi->pesanan();
    $nm_kopi = new Pesanan($dataa_kopi['total']);


    $_SESSION['semua_pesanan'][] = [
        'nama' => $usr_kopi->nama,
        'mnn'  => $dataa_kopi['menu'],
        'hgg'  => $dataa_kopi['harga'],
        'tgg'  => $nm_kopi->totalHarga,
        'ukk'  => $dataa_kopi['ukuran'],
        'ppp'  => $usr_kopi->getPoin(),
        'vrr'  => $_SESSION['haha'] ?? '-',
        'call' => $datakopii['call'] ?? '-'
    ];


    unset($_SESSION['datakopii']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            
        }

        table {
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        td {
            background-color: grey;
            color: white;
            border-radius: 5px;
            padding: 10px;
            border: 1px solid #ccc;
        }

        thead td {
            background-color: white;
            color: black;
            font-weight: bold;
            text-align: center;
        }

        a {
            background-color: white;
            padding: 10px 20px;
            text-decoration: none;
            color: black;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="table">
        <table>
            <thead>
                <tr>
                    <td>Nama</td>
                    <td>Menu</td>
                    <td>Harga</td>
                    <td>Total Harga</td>
                    <td>Ukuran</td>
                    <td>Point</td>
                    <td>Voucher</td>
                    <td>Call</td>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($_SESSION['semua_pesanan'])) : ?>
                    <?php foreach ($_SESSION['semua_pesanan'] as $item) : ?>
                        <tr>
                            <td><?= $item['nama']; ?></td>
                            <td><?= $item['mnn']; ?></td>
                            <td><?= $item['hgg']; ?></td>
                            <td><?= $item['tgg']; ?></td>
                            <td><?= $item['ukk']; ?></td>
                            <td><?= $item['ppp']; ?></td>
                            <td><?= $item['vrr']; ?></td>
                            <td><?= $item['call']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Belum ada pesanan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="input.php">Kembali ke Input</a>
</body>

</html>
<a href="input.php">unput</a>