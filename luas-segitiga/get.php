<h2>RUMUS LUAS SEGITIGA</h2>
<form method="GET">
    <input type="text" name="alas" placeholder="masukkan alas"><br>
    <input type="text" name="tinggi" placeholder="masukkan tinggi"><br>
    <input type="submit" value="hitung">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
        $alas = $_GET['alas'];
        $tinggi = $_GET['tinggi'];

        if (is_numeric($alas) && is_numeric($tinggi)) {
            $luas = 0.5 * $alas * $tinggi;
            echo "alas = " . htmlspecialchars($alas) . "<br>";
            echo "tinggi = " . htmlspecialchars($tinggi) . "<br>";
            echo "luas segitiga " . $luas;
        } else {
            echo "masukkan angka yang valid";
        }
    }
}