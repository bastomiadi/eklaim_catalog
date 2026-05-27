<?php
/**
 * Set Diagnosis Module
 * Set Diagnosa iDRG
 */

require_once __DIR__ . '/ModuleInterface.php';

class SetDiagnosa implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'idrg_diagnosa_set';
    }

    public function getRequestData() {
        return [
            'metadata' => [
                'method' => $this->getMethod(),
                'nomor_sep' => $this->data['nomor_sep'] ?? ''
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
        return ['nomor_sep', 'diagnosa'];
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
        return $this;
    }

    /**
     * Set diagnosis codes (pipe-separated)
     */
    public function setDiagnosa($diagnosa) {
        $this->data['diagnosa'] = $diagnosa;
        return $this;
    }
}