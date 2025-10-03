<?php
// Variabel JSON
$json_string = '{"nama":"Octav","umur":21,"hobi":["Coding","Desain","Olahraga"]}';

// Decode ke PHP Object
$obj = json_decode($json_string);

// Decode ke PHP Array (pakai true)
$arr = json_decode($json_string, true);

// Akses nilai pada PHP Object
echo "Nama (Object): " . $obj->nama . "<br>";
echo "Umur (Object): " . $obj->umur . "<br>";
echo "Hobi Pertama (Object): " . $obj->hobi[0] . "<br><br>";

// Akses nilai pada PHP Array
echo "Nama (Array): " . $arr["nama"] . "<br>";
echo "Umur (Array): " . $arr["umur"] . "<br>";
echo "Hobi Pertama (Array): " . $arr["hobi"][0] . "<br>";
?>
