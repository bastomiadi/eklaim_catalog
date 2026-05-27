<?php
/**
 * Module Factory
 * Factory for creating E-Klaim API modules
 */

require_once __DIR__ . '/NewClaim.php';
require_once __DIR__ . '/UpdatePatient.php';
require_once __DIR__ . '/DeletePatient.php';
require_once __DIR__ . '/SetClaimData.php';
require_once __DIR__ . '/SetDiagnosa.php';
require_once __DIR__ . '/GetDiagnosa.php';
require_once __DIR__ . '/SetProcedure.php';
require_once __DIR__ . '/GetProcedure.php';
require_once __DIR__ . '/ClaimPrint.php';
require_once __DIR__ . '/GetClaimData.php';
require_once __DIR__ . '/DeleteClaim.php';
require_once __DIR__ . '/ClaimFinal.php';
require_once __DIR__ . '/GenerateClaimNumber.php';
require_once __DIR__ . '/SendClaim.php';
require_once __DIR__ . '/SendClaimIndividual.php';
require_once __DIR__ . '/GetClaimStatus.php';
require_once __DIR__ . '/GrouperIdrgStage1.php';
require_once __DIR__ . '/GrouperIdrgStage2.php';
require_once __DIR__ . '/GrouperInacbgStage1.php';
require_once __DIR__ . '/GrouperInacbgStage2.php';
require_once __DIR__ . '/IdrgGrouperFinal.php';
require_once __DIR__ . '/InacbgGrouperFinal.php';
require_once __DIR__ . '/SearchDiagnosisInagrouper.php';
require_once __DIR__ . '/SearchProceduresInagrouper.php';
require_once __DIR__ . '/SearchDiagnosis.php';
require_once __DIR__ . '/SearchProcedures.php';

class ModuleFactory {
    const MODULE_NEW_CLAIM = 'new_claim';
    const MODULE_UPDATE_PATIENT = 'update_patient';
    const MODULE_DELETE_PATIENT = 'delete_patient';
    const MODULE_SET_CLAIM_DATA = 'set_claim_data';
    const MODULE_SET_DIAGNOSA = 'idrg_diagnosa_set';
    const MODULE_GET_DIAGNOSA = 'idrg_diagnosa_get';
    const MODULE_SET_PROCEDURE = 'idrg_procedure_set';
    const MODULE_GET_PROCEDURE = 'inacbg_procedure_get';
    const MODULE_CLAIM_PRINT = 'claim_print';
    const MODULE_GET_CLAIM_DATA = 'get_claim_data';
    const MODULE_DELETE_CLAIM = 'delete_claim';
    const MODULE_CLAIM_FINAL = 'claim_final';
    const MODULE_GENERATE_CLAIM_NUMBER = 'generate_claim_number';
    const MODULE_SEND_CLAIM = 'send_claim';
    const MODULE_SEND_CLAIM_INDIVIDUAL = 'send_claim_individual';
    const MODULE_GET_CLAIM_STATUS = 'get_claim_status';
    const MODULE_GROUPER_IDRG_STAGE1 = 'grouper_idrg_stage1';
    const MODULE_GROUPER_IDRG_STAGE2 = 'grouper_idrg_stage2';
    const MODULE_GROUPER_INACBG_STAGE1 = 'grouper_inacbg_stage1';
    const MODULE_GROUPER_INACBG_STAGE2 = 'grouper_inacbg_stage2';
    const MODULE_IDRG_GROUPER_FINAL = 'idrg_grouper_final';
    const MODULE_INACBG_GROUPER_FINAL = 'inacbg_grouper_final';
    const MODULE_SEARCH_DIAGNOSIS_INAGROUPER = 'search_diagnosis_inagrouper';
    const MODULE_SEARCH_PROCEDURES_INAGROUPER = 'search_procedures_inagrouper';
    const MODULE_SEARCH_DIAGNOSIS = 'search_diagnosis';
    const MODULE_SEARCH_PROCEDURES = 'search_procedures';

    public static function create($method, $data = []) {
        switch ($method) {
            case self::MODULE_NEW_CLAIM: return new NewClaim($data);
            case self::MODULE_UPDATE_PATIENT: return new UpdatePatient($data);
            case self::MODULE_DELETE_PATIENT: return new DeletePatient($data);
            case self::MODULE_SET_CLAIM_DATA: return new SetClaimData($data);
            case self::MODULE_SET_DIAGNOSA: return new SetDiagnosa($data);
            case self::MODULE_GET_DIAGNOSA: return new GetDiagnosa($data);
            case self::MODULE_SET_PROCEDURE: return new SetProcedure($data);
            case self::MODULE_GET_PROCEDURE: return new GetProcedure($data);
            case self::MODULE_CLAIM_PRINT: return new ClaimPrint($data);
            case self::MODULE_GET_CLAIM_DATA: return new GetClaimData($data);
            case self::MODULE_DELETE_CLAIM: return new DeleteClaim($data);
            case self::MODULE_CLAIM_FINAL: return new ClaimFinal($data);
            case self::MODULE_GENERATE_CLAIM_NUMBER: return new GenerateClaimNumber($data);
            case self::MODULE_SEND_CLAIM: return new SendClaim($data);
            case self::MODULE_SEND_CLAIM_INDIVIDUAL: return new SendClaimIndividual($data);
            case self::MODULE_GET_CLAIM_STATUS: return new GetClaimStatus($data);
            case self::MODULE_GROUPER_IDRG_STAGE1: return new GrouperIdrgStage1($data);
            case self::MODULE_GROUPER_IDRG_STAGE2: return new GrouperIdrgStage2($data);
            case self::MODULE_GROUPER_INACBG_STAGE1: return new GrouperInacbgStage1($data);
            case self::MODULE_GROUPER_INACBG_STAGE2: return new GrouperInacbgStage2($data);
            case self::MODULE_IDRG_GROUPER_FINAL: return new IdrgGrouperFinal($data);
            case self::MODULE_INACBG_GROUPER_FINAL: return new InacbgGrouperFinal($data);
            case self::MODULE_SEARCH_DIAGNOSIS_INAGROUPER: return new SearchDiagnosisInagrouper($data);
            case self::MODULE_SEARCH_PROCEDURES_INAGROUPER: return new SearchProceduresInagrouper($data);
            case self::MODULE_SEARCH_DIAGNOSIS: return new SearchDiagnosis($data);
            case self::MODULE_SEARCH_PROCEDURES: return new SearchProcedures($data);
            default: throw new Exception("Unknown module: $method");
        }
    }
}