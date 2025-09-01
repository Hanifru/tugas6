<h2>RUMUS VOLUME TABUNG</h2>
<form method="POST">
    <input type="text" name="jari" placeholder="masukkan jari-jari"><br>
    <input type="text" name="tinggi" placeholder="masukkan tinggi"><br>
    <input type="submit" value="hitung">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jari = $_POST['jari'];
    $tinggi = $_POST['tinggi'];
    $volume = 3.14 * ($jari * $jari) * $tinggi;
    echo "volume tabung = " . $volume;
}