<?php
/**
 * Send Claim Module
 * Kirim online klaim kolektif (per hari) ke data center
 */

require_once __DIR__ . '/ModuleInterface.php';

class SendClaim implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'send_claim';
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
        return ['start_dt', 'stop_dt'];
    }

    /**
     * Set start date
     */
    public function setStartDt($date) {
        $this->data['start_dt'] = $date;
        return $this;
    }

    /**
     * Set stop date
     */
    public function setStopDt($date) {
        $this->data['stop_dt'] = $date;
        return $this;
    }

    /**
     * Set treatment type
     */
    public function setJenisRawat($jenis) {
        $this->data['jenis_rawat'] = $jenis;
        return $this;
    }

    /**
     * Set date type
     */
    public function setDateType($type) {
        $this->data['date_type'] = $type;
        return $this;
    }
}