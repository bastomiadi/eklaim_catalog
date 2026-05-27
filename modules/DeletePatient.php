<?php
/**
 * Delete Patient Module
 * Menghapus data pasien
 */

require_once __DIR__ . '/ModuleInterface.php';

class DeletePatient implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'delete_patient';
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
        return ['nomor_rm', 'coder_nik'];
    }

    /**
     * Set medical record number
     */
    public function setNomorRm($nomor) {
        $this->data['nomor_rm'] = $nomor;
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