<?php
/**
 * Encryption Helper for E-Klaim API
 * Provides functions for encrypting and decrypting data using AES-256-CBC
 */

/**
 * Encrypt data using AES-256-CBC with HMAC signature
 * 
 * @param string $data Data to encrypt
 * @param string $key Encryption key (256-bit hex string)
 * @return string Base64 encoded encrypted data
 * @throws Exception If key is not 256-bit
 */
function inacbg_encrypt($data, $key) {
    // Convert hex key to binary
    $key = hex2bin($key);
    
    // Validate key length (must be 256 bit or 32 bytes)
    if (mb_strlen($key, "8bit") !== 32) {
        throw new Exception("Needs a 256-bit key!");
    }
    
    // Generate initialization vector
    $iv_size = openssl_cipher_iv_length("aes-256-cbc");
    $iv = openssl_random_pseudo_bytes($iv_size);
    
    // Encrypt data
    $encrypted = openssl_encrypt(
        $data,
        "aes-256-cbc",
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );
    
    // Create HMAC signature to prevent padding oracle attacks
    $signature = mb_substr(
        hash_hmac("sha256", $encrypted, $key, true),
        0, 10, "8bit"
    );
    
    // Combine signature, IV, and encrypted data
    $encoded = chunk_split(base64_encode($signature . $iv . $encrypted));
    
    return $encoded;
}

/**
 * Decrypt data using AES-256-CBC with HMAC signature verification
 * 
 * @param string $str Encrypted data (base64 encoded)
 * @param string $strkey Decryption key (256-bit hex string)
 * @return string|false Decrypted data or false on signature mismatch
 * @throws Exception If key is not 256-bit
 */
function inacbg_decrypt($str, $strkey) {
    // Convert hex key to binary
    $key = hex2bin($strkey);
    
    // Validate key length
    if (mb_strlen($key, "8bit") !== 32) {
        throw new Exception("Needs a 256-bit key!");
    }
    
    // Get IV size
    $iv_size = openssl_cipher_iv_length("aes-256-cbc");
    
    // Decode base64
    $decoded = base64_decode($str);
    
    // Extract components
    $signature = mb_substr($decoded, 0, 10, "8bit");
    $iv = mb_substr($decoded, 10, $iv_size, "8bit");
    $encrypted = mb_substr($decoded, $iv_size + 10, NULL, "8bit");
    
    // Verify HMAC signature
    $calc_signature = mb_substr(
        hash_hmac("sha256", $encrypted, $key, true),
        0, 10, "8bit"
    );
    
    if (!inacbg_compare($signature, $calc_signature)) {
        return "SIGNATURE_NOT_MATCH";
    }
    
    // Decrypt data
    $decrypted = openssl_decrypt(
        $encrypted,
        "aes-256-cbc",
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );
    
    return $decrypted;
}

/**
 * Timing-safe string comparison
 * 
 * @param string $a First string
 * @param string $b Second string
 * @return bool True if strings match
 */
function inacbg_compare($a, $b) {
    // Compare lengths
    if (strlen($a) !== strlen($b)) {
        return false;
    }
    
    // Timing-safe comparison
    $result = 0;
    for ($i = 0; $i < strlen($a); $i++) {
        $result |= ord($a[$i]) ^ ord($b[$i]);
    }
    
    return $result == 0;
}