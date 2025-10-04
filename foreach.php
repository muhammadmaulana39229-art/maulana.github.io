<?php
$nama = "Muhammad Maulana";
$nim  = "102022400296";

echo "<p><b>Nama:</b> $nama</p>";
echo "<p><b>NIM:</b> $nim</p>";
echo "<hr>";

$mahasiswa = ['Mahasiswa 1', 'Mahasiswa 2', 'Mahasiswa 3', 'Mahasiswa 4', 'Mahasiswa 5'];

foreach ($mahasiswa as $row) {
  echo $row;
  echo "<br/>";
}

?>