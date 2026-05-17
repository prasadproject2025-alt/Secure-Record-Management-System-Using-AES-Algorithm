<?php
// cryptography.php

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Your encryption key (in production, this should be stored securely)
define('ENCRYPTION_KEY', '3e8f6cb0432b87a6f6a40859e907b6adbf19a7d4604b7d35d68f15906c7f171f');

/**
 * Encrypts data using AES-256-CBC
 */
function encrypt($data) {
    if (empty($data)) {
        return null;
    }

    try {
        // Generate a proper 16-byte IV
        $iv = openssl_random_pseudo_bytes(16);
        
        // Encrypt the data
        $encrypted = openssl_encrypt(
            $data,
            'AES-256-CBC',
            substr(hex2bin(ENCRYPTION_KEY), 0, 32), // Use first 32 bytes of key
            OPENSSL_RAW_DATA, // Use raw binary data
            $iv
        );
        
        if ($encrypted === false) {
            return null;
        }
        
        // Combine IV and encrypted data and encode
        return base64_encode($iv . $encrypted);
        
    } catch (Exception $e) {
        error_log("Encryption error: " . $e->getMessage());
        return null;
    }
}

/**
 * Decrypts data using AES-256-CBC
 */
function decrypt($encryptedData) {
    if (empty($encryptedData)) {
        return null;
    }

    try {
        // Decode the base64 data
        $decoded = base64_decode($encryptedData);
        if ($decoded === false) {
            return null;
        }
        
        // Extract IV (first 16 bytes) and encrypted data (rest)
        $iv = substr($decoded, 0, 16);
        $encrypted = substr($decoded, 16);
        
        // Ensure IV is exactly 16 bytes
        if (strlen($iv) !== 16) {
            return null;
        }
        
        // Decrypt the data
        $decrypted = openssl_decrypt(
            $encrypted,
            'AES-256-CBC',
            substr(hex2bin(ENCRYPTION_KEY), 0, 32), // Use first 32 bytes of key
            OPENSSL_RAW_DATA, // Use raw binary data
            $iv
        );
        
        if ($decrypted === false) {
            return null;
        }
        
        return $decrypted;
        
    } catch (Exception $e) {
        error_log("Decryption error: " . $e->getMessage());
        return null;
    }
}

// Function to re-encrypt existing data with the new format
function reencrypt($old_encrypted_data) {
    // First try to decrypt with the old format
    $decoded = base64_decode($old_encrypted_data);
    $parts = explode('::', $decoded);
    
    if (count($parts) === 2) {
        // Old format data
        $iv = $parts[0];
        $encrypted = $parts[1];
        
        // Try to decrypt with old format
        $decrypted = openssl_decrypt(
            $encrypted,
            'AES-256-CBC',
            ENCRYPTION_KEY,
            0,
            $iv
        );
        
        if ($decrypted !== false) {
            // Re-encrypt with new format
            return encrypt($decrypted);
        }
    }
    
    return null;
}