<?php
/**
 * Set Procedure Module
 * Set Prosedur iDRP
 */

require_once __DIR__ . '/ModuleInterface.php';

class SetProcedure implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'idrg_procedure_set';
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
        return ['nomor_sep', 'procedure'];
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
        return $this;
    }

    /**
     * Set procedure codes (hash-separated)
     */
    public function setProcedure($procedure) {
        $this->data['procedure'] = $procedure;
        return $this;
    }
}