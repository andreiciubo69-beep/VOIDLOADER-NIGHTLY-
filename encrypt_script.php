<?php
// Funcție de criptare XOR
function xorCrypt($data, $key) {
    $result = '';
    $keyIndex = 0;

    for ($i = 0; $i < strlen($data); $i++) {
        $byte = ord($data[$i]);
        $keyByte = ord($key[$keyIndex]);

        $result .= chr($byte ^ $keyByte);

        $keyIndex = ($keyIndex + 1) % strlen($key);
    }

    return $result;
}

// Citește scriptul original
$scriptContent = file_get_contents('voidware_script.lua');

// Criptează scriptul
$key = "voidware_secret_key_2023"; // Aceeași cheie ca în loader
$encryptedContent = xorCrypt($scriptContent, $key);

// Adaugă prefixul pentru a indica că este criptat
$encryptedContent = "CRYPTED:" . $encryptedContent;

// Trimite scriptul criptat
echo $encryptedContent;
?>
