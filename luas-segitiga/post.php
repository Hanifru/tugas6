<h2>RUMUS LUAS SEGITIGA</h2>
<form method="POST">
    <input type="text" name="alas" placeholder="masukkan alas"><br>
    <input type="text" name="tinggi" placeholder="masukkan tinggi"><br>
    <input type="submit" value="hitung">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alas = $_POST['alas'];
    $tinggi = $_POST['tinggi'];
    $luas = 0.5 * $alas * $tinggi;
    echo "luas segtiga = " . $luas;
}