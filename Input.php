<?php
session_start();
if (isset($_POST['kirim'])) {
    $nama = $_POST['nama'];
    $menu = $_POST['menu'];
    $men = $_POST['menunonkopi'];
    $jenis = $_POST['jenis'];
    $ukuran = $_POST['ukuran'];
    $rasa = $_POST['rasa'];
    $vr = $_POST['vr'];
    $telepon = $_POST['telepon'];
    if(strlen($telepon) >= 12 || strlen($telepon) <= 8 ){
        echo "masukan nomor telepon yang valid";
        exit;
    }
    $_SESSION['haha'] = $vr;
    if ($jenis == "kopi") {
        $datakopi = [
            'nama' => $nama,
            'menu' => $menu,
            'jenis' => $jenis,
            'ukuran' => $ukuran,
            'vr' => $vr,
            'call' => $telepon
        ];
        $_SESSION['datakopii'] = $datakopi;
    } else if ($jenis == "nonkopi") {
        $datanonkopi = [
            'nama' => $nama,
            'menu' => $men,
            'jenis' => $jenis,
            'rasa' => $rasa,
            'vr' => $vr,
            'call' => $telepon
        ];
        $_SESSION['datanonkopii'] = $datanonkopi;
    } else {
        echo "pilih jenis kopi/nonkopi";
    }
}

?>
<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<style>
    section {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .input {
        height: 400px;
        width: 400px;
        border: 1px solid;
        padding: 15px;
        border-radius: 10px;
    }
    input,select,button {
        width: 100%;
        height: 40px;
        margin: 3px;
        border-radius: 10px;
    }
</style>

<body>
    <div class="content">
        <header>

        </header>
        <section>
            <!-- ini input form -->
            <div class="input">
                <form method="post">
                    <input type="text" name="nama" placeholder="nama" required>
                    <br>
                    <select name="jenis" id="jenis" required>
                        <option value="kopi">kopi</option>
                        <option value="nonkopi">nonkopi</option>
                    </select>
                    <br>
                    <div id="kopi" style="display: flex;">
                        <select name="menu" id="menu" required>
                            <option value="americano">americano</option>
                            <option value="capucino">capucino</option>
                            <option value="jabano">jabano</option>
                        </select>
                        <br>
                        <select name="ukuran" id="ukuran" required>
                            <option value="small">small</option>
                            <option value="medium">medium</option>
                            <option value="big">big</option>
                        </select>
                        <br>
                    </div>
                    <select name="menunonkopi" id="menunonkopi">
                        <option value="minumes">minum es</option>
                        <option value="minumanget">monim anget</option>
                    </select>
                    <br>
                    <select name="rasa" id="rasa" style="display:none;" required>
                        <option value="mangga">mangga</option>
                        <option value="strawberi">strawberri</option>
                        <option value="berry">berry</option>
                    </select>
                    <br>
                    <input type="text" name="vr" placeholder="voucher">
                    <input type="text" name="telepon" placeholder="masukan no telpon">
                    <br>
                    <button name="kirim">kirim</button>
                    <a href="Pesanan.php">kopi</a>
                    <a href="nonkopi.php">nonkopi</a>
                </form>

            </div>

        </section>

    </div>
    <script>
        const jenis = document.getElementById('jenis');
        jenis.addEventListener("click", () => {
            if (jenis.value == "nonkopi") {
                document.getElementById('kopi').style.display = "none";
                document.getElementById('rasa').style.display = "flex";
                document.getElementById('menunonkopi').style.display = "flex";
            } else {
                document.getElementById('kopi').style.display = "flex";
                document.getElementById('rasa').style.display = "none";
                document.getElementById('menunonkopi').style.display = "none";

            }
        })
    </script>
</body>


</html>