<?php
/**
 * Enkripsi simetris STREAM XOR
 *
 * Cara kerja:
 * 1. Dibuat nonce acak 8 byte (agar plaintext yang sama menghasilkan ciphertext berbeda).
 * 2. Keystream dibangkitkan dengan SHA-256(KEY || NONCE || COUNTER) per blok 32 byte,
 *    lalu dipotong sesuai panjang plaintext.
 * 3. Ciphertext = plaintext XOR keystream.
 * 4. Disimpan ke database sebagai base64(NONCE || CIPHERTEXT).
 * Dekripsi = operasi XOR yang sama dengan keystream yang sama.
 */
define('SECRET_KEY', 'SIMBAR-UAS-WEB-2026-KunciRahasia');

function keystream($key, $nonce, $length)
{
    $stream = '';
    $counter = 0;
    while (strlen($stream) < $length) {
        $stream .= hash('sha256', $key . $nonce . pack('N', $counter), true);
        $counter++;
    }
    return substr($stream, 0, $length);
}

function xor_encrypt($plaintext)
{
    $plaintext = (string) $plaintext;
    $nonce  = random_bytes(8);
    $cipher = $plaintext ^ keystream(SECRET_KEY, $nonce, strlen($plaintext));
    return base64_encode($nonce . $cipher);
}

function xor_decrypt($encoded)
{
    $raw = base64_decode((string) $encoded, true);
    if ($raw === false || strlen($raw) < 8) {
        return '';
    }
    $nonce  = substr($raw, 0, 8);
    $cipher = substr($raw, 8);
    return $cipher ^ keystream(SECRET_KEY, $nonce, strlen($cipher));
}

/** Dekripsi satu baris tabel barang */
function dekripsi_barang($row)
{
    return [
        'id'          => $row['id'],
        'kode_barang' => xor_decrypt($row['kode_barang']),
        'nama_barang' => xor_decrypt($row['nama_barang']),
        'kategori'    => xor_decrypt($row['kategori']),
        'stok'        => (int) xor_decrypt($row['stok']),
        'harga'       => (float) xor_decrypt($row['harga']),
    ];
}

/** Hash password (HMAC-SHA256 dengan kunci rahasia) */
function hash_password($password)
{
    return hash_hmac('sha256', $password, SECRET_KEY);
}
