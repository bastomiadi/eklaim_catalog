<?php
/**
 * Generate Claim Number Module
 * Generate nomor pengajuan klaim
 */

require_once __DIR__ . '/ModuleInterface.php';

class GenerateClaimNumber implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'generate_claim_number';
    }

    public function getRequestData() {
        return [
            'metadata' => [
                'method' => $this->getMethod()
            ],
            'data' => $this->data
        ];
    }

    public function validate() {
        return true; // No mandatory fields
    }

    public function getMandatoryFields() {
        return [];
    }
}