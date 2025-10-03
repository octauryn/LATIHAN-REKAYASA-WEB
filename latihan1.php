<?php
// Variabel array
$data = array(
    "nama" => "Octav",
    "umur" => 21,
    "hobi" => array("Coding", "Desain", "Olahraga")
);

// Encode ke format JSON
$json_data = json_encode($data);

// Tampilkan hasil encode
echo "Hasil JSON Encode: " . $json_data . "<br><br>";
?>
