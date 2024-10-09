<?php

declare(strict_types = 1);

namespace saru\core\network\database;

class DataCredentialsManager {

    private string $encryptedFile;
    private string $decryptionPassword;

    private array $credentials = [];

    public function __construct(string $encryptedFile, string $decryptionPassword) {
        $this->encryptedFile = $encryptedFile;
        $this->decryptionPassword = $decryptionPassword;

        $this->loadCredentials();
    }

    /**
     * @throws \Exception
     */
    private function loadCredentials(): void {
        $encryptedData = file_get_contents($this->encryptedFile);
        if($encryptedData === false) {
            throw new \Exception("Encrypted data could not be read.");
        }

        $decryptedData = openssl_decrypt($encryptedData, "AES-256-CBC", $this->decryptionPassword, OPENSSL_RAW_DATA, "salt");
        if($decryptedData === false) {
            throw new \Exception("Decrypted data could not be read.");
        }

        $lines = explode("\n", $decryptedData);
        foreach($lines as $line) {
            $trimmedLine = trim($line);
            if(empty($trimmedLine)) continue;

            list($key, $value) = explode("=", $trimmedLine, 2);
            $this->credentials[$key] = $value;

            var_dump($this->credentials);
        }
    }

    public function getCredential(string $key): mixed {
        return $this->credentials[$key] ?? null;
    }
}