<?php

require_once __DIR__ . '/sodium/autoload.php';

// Load BIP39 wordlist
$wordlist = explode("\n", file_get_contents("https://raw.githubusercontent.com/bitcoin/bips/master/bip-0039/english.txt"));

function getRandomMnemonic($wordlist, $numWords = 12) {
    $mnemonic = [];
    for ($i = 0; $i < $numWords; $i++) {
        $mnemonic[] = trim($wordlist[random_int(0, count($wordlist) - 1)]);
    }
    return implode(' ', $mnemonic);
}

function mnemonicToSeed($mnemonic, $passphrase = '') {
    $salt = 'mnemonic' . $passphrase;
    return hash_pbkdf2("sha512", $mnemonic, $salt, 2048, 64, true);
}

function base58_encode($input) {
    $alphabet = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
    $base_count = strlen($alphabet);
    $num = gmp_init(bin2hex($input), 16);
    $encode = '';
    while (gmp_cmp($num, 0) > 0) {
        list($num, $rem) = gmp_div_qr($num, $base_count);
        $encode .= $alphabet[gmp_intval($rem)];
    }
    return strrev($encode);
}

// === STEP 1: Generate mnemonic & seed
$mnemonic = getRandomMnemonic($wordlist);
$seed = mnemonicToSeed($mnemonic);
$edSeed = substr($seed, 0, 32);

// === STEP 2: Generate Ed25519 keypair
$keypair = sodium_crypto_sign_seed_keypair($edSeed);
$privateKey = sodium_crypto_sign_secretkey($keypair);
$publicKey = sodium_crypto_sign_publickey($keypair);

// === STEP 3: Derive base58 wallet address
$walletAddress = base58_encode($publicKey);
$phantomPrivateKey = base58_encode($privateKey);

// // === STEP 4: Save keypair JSON named after walletAddress
// $walletsDir = __DIR__ . '/../wallets'; // Adjust path if needed
// if (!is_dir($walletsDir)) {
//     mkdir($walletsDir, 0755, true);
// }

// $keypairJsonPath = "$walletsDir/$walletAddress.json";
// $keypairArray = array_values(unpack("C*", $privateKey)); // Convert binary to array of bytes

// file_put_contents($keypairJsonPath, json_encode($keypairArray, JSON_PRETTY_PRINT));

// === Export to use in your registration script
// These vars are picked up by `register.php`