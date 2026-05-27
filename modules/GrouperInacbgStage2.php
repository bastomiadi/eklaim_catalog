<?php
/**
 * INACBG Grouper Stage 2 Module
 */

require_once __DIR__ . '/ModuleInterface.php';

class GrouperInacbgStage2 implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'grouper';
    }

    public function getRequestData() {
        return [
            'metadata' => [
                'method' => $this->getMethod(),
                'stage' => 2,
                'grouper' => 'inacbg'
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

    /**
     * Set special CMG
     */
    public function setSpecialCmg($codes) {
        $this->data['special_cmg'] = $codes;
        return $this;
    }
}