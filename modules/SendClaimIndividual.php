<?php
/**
 * Send Claim Individual Module
 * Kirim online klaim individual ke data center
 */

require_once __DIR__ . '/ModuleInterface.php';

class SendClaimIndividual implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'send_claim_individual';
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
        $errors = [];
        $mandatory = $this->getMandatoryFields();

        foreach ($mandatory as $field) {
            if (empty($this->data[$field])) {
                $errors[] = "Field '$field' is required";
            }
        }

        return empty($errors) ? true : $errors;
    }

    public function getMandatoryFields() {
        return ['nomor_sep'];
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
        return $this;
    }
}