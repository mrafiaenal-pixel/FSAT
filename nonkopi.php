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
    public function __construct($th)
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            padding: 40px;
        }

        .latest-order {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto 40px auto;
            border-left: 5px solid #2ecc71;
        }

        .latest-order h2 {
            margin-top: 0;
            color: #2c3e50;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead td {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-transform: uppercase;
            font-size: 0.8rem;
            text-align: center;
        }

        tbody td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
            color: #333;
        }

        tbody tr:hover {
            background-color: #f9f9f9;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php
    $latest = !empty($_SESSION['semua_pesanan']) ? end($_SESSION['semua_pesanan']) : null;
    ?>

    <?php if ($latest): ?>
        <div class="latest-order">
            <h2>Order Terakhir</h2>
            <p><strong>Nama:</strong> <?= $latest['nama']; ?> | <strong>Menu:</strong> <?= $latest['mnn']; ?></p>
            <p><strong>Total Bayar:</strong> <?= $latest['tgg']; ?> | <strong>Point:</strong> <?= $latest['ppp']; ?></p>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <h2>Riwayat Pesanan</h2>
        <table>
            <thead>
                <tr>
                    <td>Nama</td>
                    <td>Menu</td>
                    <td>Harga</td>
                    <td>Total</td>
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
    <a href="input.php" class="btn-back">Kembali ke Input</a>
</body>

</html>