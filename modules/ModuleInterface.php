<?php
/**
 * Module Interface for E-Klaim API
 */

interface ModuleInterface {
    /**
     * Get the method name for this module
     * @return string
     */
    public function getMethod();

    /**
     * Get the request data structure
     * @return array
     */
    public function getRequestData();

    /**
     * Validate the request data
     * @return bool|array Returns true if valid, or array of error messages
     */
    public function validate();

    /**
     * Get mandatory fields for this module
     * @return array
     */
    public function getMandatoryFields();
}