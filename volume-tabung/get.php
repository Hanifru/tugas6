<h2>RUMUS VOLUME TABUNG</h2>
<form method="GET">
    <input type="text" name="jari" placeholder="masukkan jari-jari"><br>
    <input type="text" name="tinggi" placeholder="masukkan tinggi"><br>
    <input type="submit" value="hitung">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['jari']) && isset($_GET['tinggi'])) {
        $jari = $_GET['jari'];
        $tinggi = $_GET['tinggi'];

        if (is_numeric($jari) && is_numeric($tinggi)) {
            $volume = 3.14 * ($jari * $jari) * $tinggi;
            echo "jari = " . htmlspecialchars($jari) . "<br>";
            echo "tinggi = " . htmlspecialchars($tinggi) . "<br>";
            echo "volume tabung = " . $volume;
        } else {
            echo "masukkan angka yang valid";
        }
    }
}