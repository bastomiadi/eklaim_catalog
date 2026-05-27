<?php
/**
 * Set Claim Data Module
 * Untuk mengisi/update data klaim
 */

require_once __DIR__ . '/ModuleInterface.php';

class SetClaimData implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'set_claim_data';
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
        return ['coder_nik'];
    }

    /**
     * Set SEP number
     */
    public function setNomorSep($nomor) {
        $this->data['nomor_sep'] = $nomor;
        return $this;
    }

    /**
     * Set card number
     */
    public function setNomorKartu($nomor) {
        $this->data['nomor_kartu'] = $nomor;
        return $this;
    }

    /**
     * Set admission date
     */
    public function setTglMasuk($tgl) {
        $this->data['tgl_masuk'] = $tgl;
        return $this;
    }

    /**
     * Set discharge date
     */
    public function setTglPulang($tgl) {
        $this->data['tgl_pulang'] = $tgl;
        return $this;
    }

    /**
     * Set admission method
     */
    public function setCaraMasuk($cara) {
        $this->data['cara_masuk'] = $cara;
        return $this;
    }

    /**
     * Set treatment type (1 = inap, 2 = jalan)
     */
    public function setJenisRawat($jenis) {
        $this->data['jenis_rawat'] = $jenis;
        return $this;
    }

    /**
     * Set room class
     */
    public function setKelasRawat($kelas) {
        $this->data['kelas_rawat'] = $kelas;
        return $this;
    }

    /**
     * Set coder NIK
     */
    public function setCoderNik($nik) {
        $this->data['coder_nik'] = $nik;
        return $this;
    }

    /**
     * Set doctor name
     */
    public function setNamaDokter($nama) {
        $this->data['nama_dokter'] = $nama;
        return $this;
    }

    /**
     * Set tarif code
     */
    public function setKodeTarif($kode) {
        $this->data['kode_tarif'] = $kode;
        return $this;
    }

    /**
     * Set payor ID
     */
    public function setPayorId($id) {
        $this->data['payor_id'] = $id;
        return $this;
    }

    /**
     * Set payor code
     */
    public function setPayorCd($cd) {
        $this->data['payor_cd'] = $cd;
        return $this;
    }

    /**
     * Set COB code
     */
    public function setCobCd($cd) {
        $this->data['cob_cd'] = $cd;
        return $this;
    }

    /**
     * Set tarif_rs breakdown
     */
    public function setTarifRs($tarif) {
        $this->data['tarif_rs'] = $tarif;
        return $this;
    }
}