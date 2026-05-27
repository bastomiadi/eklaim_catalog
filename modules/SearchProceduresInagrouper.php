<?php
/**
 * Search Procedure iDRG Module
 * Search iDRG procedure codes
 */

require_once __DIR__ . '/ModuleInterface.php';

class SearchProceduresInagrouper implements ModuleInterface {
    private $data;

    public function __construct($data = []) {
        $this->data = $data;
    }

    public function getMethod() {
        return 'search_procedures_inagrouper';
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
        return ['keyword'];
    }

    /**
     * Set search keyword
     */
    public function setKeyword($keyword) {
        $this->data['keyword'] = $keyword;
        return $this;
    }
}