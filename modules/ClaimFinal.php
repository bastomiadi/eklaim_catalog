<?php
/**
 * Claim Final Module
 * Finalisasi klaim
 */

require_once __DIR__ . '/ModuleInterface.php';

class ClaimFinal implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'claim_final';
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
        return ['nomor_sep', 'coder_nik'];
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
        return $this;
    }

    /**
     * Set coder NIK
     */
    public function setCoderNik($nik) {
        $this->data['coder_nik'] = $nik;
        return $this;
    }
}