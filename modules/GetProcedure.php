<?php
/**
 * Get Procedure Module
 * Get Prosedur iDRP
 */

require_once __DIR__ . '/ModuleInterface.php';

class GetProcedure implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'inacbg_procedure_get';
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