<?php
/**
 * New Claim Module
 * Membuat klaim baru (dan registrasi pasien jika belum ada)
 */

require_once __DIR__ . '/ModuleInterface.php';

class NewClaim implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'new_claim';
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
        return ['nomor_kartu', 'nomor_sep', 'nomor_rm', 'nama_pasien', 'tgl_lahir', 'gender'];
    }

    /**
     * Set patient card number
     */
    public function setNomorKartu($nomor) {
        $this->data['nomor_kartu'] = $nomor;
        return $this;
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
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
     * Set patient birth date (format: YYYY-MM-DD HH:MM:SS)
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
}