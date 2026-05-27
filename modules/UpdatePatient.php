<?php
/**
 * Update Patient Module
 * Mengisi/update data pasien
 */

require_once __DIR__ . '/ModuleInterface.php';

class UpdatePatient implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'update_patient';
    }

    public function getRequestData() {
        return [
            'metadata' => [
                'method' => $this->getMethod(),
                'nomor_rm' => $this->data['nomor_rm'] ?? ''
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
     * Set patient card number
     */
    public function setNomorKartu($nomor) {
        $this->data['nomor_kartu'] = $nomor;
        return $this;
    }

    /**
     * Set medical record number
     */
    public function setNomorRm($nomor) {
        $this->data['nomor_rm'] = $nomor;
        return $this;
    }

    /**
     * Set patient name
     */
    public function setNamaPasien($nama) {
        $this->data['nama_pasien'] = $nama;
        return $this;
    }

    /**
     * Set patient birth date
     */
    public function setTglLahir($tgl) {
        $this->data['tgl_lahir'] = $tgl;
        return $this;
    }

    /**
     * Set gender (1 = Laki-laki, 2 = Perempuan)
     */
    public function setGender($gender) {
        $this->data['gender'] = $gender;
        return $this;
    }

    /**
     * Set coder NIK (mandatory)
     */
    public function setCoderNik($nik) {
        $this->data['coder_nik'] = $nik;
        return $this;
    }
}