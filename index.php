<?php
/**
 * E-Klaim API Client
 * Complete UI with Tailwind CSS for all modules
 * Version 5.10.7
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helpers/encryption_helper.php';
require_once __DIR__ . '/modules/ModuleFactory.php';

$method = $_POST['method'] ?? 'new_claim';
$result = null;
$error = null;

if ($_POST) {
    try {
        $module = ModuleFactory::create($method);
        
        // Set data from POST
        $setData = function($module, $post) {
            $setters = [
                'nomor_kartu' => 'setNomorKartu',
                'nomor_sep' => 'setNomorSep',
                'nomor_rm' => 'setNomorRm',
                'nama_pasien' => 'setNamaPasien',
                'tgl_lahir' => 'setTglLahir',
                'gender' => 'setGender',
                'coder_nik' => 'setCoderNik',
                'diagnosa' => 'setDiagnosa',
                'procedure' => 'setProcedure',
                'tgl_masuk' => 'setTglMasuk',
                'tgl_pulang' => 'setTglPulang',
                'cara_masuk' => 'setCaraMasuk',
                'jenis_rawat' => 'setJenisRawat',
                'kelas_rawat' => 'setKelasRawat',
                'nama_dokter' => 'setNamaDokter',
                'kode_tarif' => 'setKodeTarif',
                'payor_id' => 'setPayorId',
                'payor_cd' => 'setPayorCd',
                'cob_cd' => 'setCobCd',
                'start_dt' => 'setStartDt',
                'stop_dt' => 'setStopDt',
                'date_type' => 'setDateType',
                'topup_codes' => 'setTopupCodes',
                'special_cmg' => 'setSpecialCmg',
                'keyword' => 'setKeyword'
            ];
            
            foreach ($setters as $field => $setter) {
                if (method_exists($module, $setter)) {
                    $module->$setter($post[$field] ?? '');
                }
            }
        };
        
        $setData($module, $_POST);
        
        $validation = $module->validate();
        if ($validation !== true) {
            throw new Exception(implode(', ', $validation));
        }
        
        $request = $module->getRequestData();
        $payload = inacbg_encrypt(json_encode($request), ENCRYPTION_KEY);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, API_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $first = strpos($response, "\n") + 1;
        $last = strrpos($response, "\n") - 1;
        $response = substr($response, $first, strlen($response) - $first - $last);
        $response = inacbg_decrypt($response, ENCRYPTION_KEY);
        
        $result = json_decode($response, true);
        
        if ($method === 'claim_print' && isset($result['data'])) {
            $pdf = base64_decode($result['data']);
            header('Content-type: application/pdf');
            header('Content-Disposition: attachment;filename="klaim.pdf"');
            echo $pdf;
            exit;
        }
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Module definitions with categories
$moduleCategories = [
    'Patient Management' => [
        'new_claim' => ['title' => 'New Claim', 'description' => 'Create new claim and register patient'],
        'update_patient' => ['title' => 'Update Patient', 'description' => 'Update patient data'],
        'delete_patient' => ['title' => 'Delete Patient', 'description' => 'Delete patient data'],
    ],
    'Claim Data' => [
        'set_claim_data' => ['title' => 'Set Claim Data', 'description' => 'Set/update claim data'],
        'get_claim_data' => ['title' => 'Get Claim Data', 'description' => 'Get claim details'],
        'delete_claim' => ['title' => 'Delete Claim', 'description' => 'Delete claim'],
        'claim_final' => ['title' => 'Claim Final', 'description' => 'Finalize claim'],
        'claim_print' => ['title' => 'Claim Print', 'description' => 'Print claim (PDF output)'],
    ],
    'Diagnosis & Procedure' => [
        'idrg_diagnosa_set' => ['title' => 'Set Diagnosis', 'description' => 'Set diagnosis codes (ICD-10-IM)'],
        'idrg_diagnosa_get' => ['title' => 'Get Diagnosis', 'description' => 'Get diagnosis codes'],
        'idrg_procedure_set' => ['title' => 'Set Procedure', 'description' => 'Set procedure codes (ICD-9-IM)'],
        'inacbg_procedure_get' => ['title' => 'Get Procedure', 'description' => 'Get procedure codes'],
    ],
    'Claim Submission' => [
        'generate_claim_number' => ['title' => 'Generate Claim Number', 'description' => 'Generate new claim number'],
        'send_claim' => ['title' => 'Send Claim', 'description' => 'Send collective claims'],
        'send_claim_individual' => ['title' => 'Send Claim Individual', 'description' => 'Send individual claim'],
        'get_claim_status' => ['title' => 'Get Claim Status', 'description' => 'Get claim status'],
    ],
    'iDRG Grouper' => [
        'grouper_idrg_stage1' => ['title' => 'iDRG Grouper Stage 1', 'description' => 'iDRG grouping stage 1'],
        'grouper_idrg_stage2' => ['title' => 'iDRG Grouper Stage 2', 'description' => 'iDRG grouping stage 2'],
        'idrg_grouper_final' => ['title' => 'Finalize iDRG', 'description' => 'Finalize iDRG coding'],
    ],
    'INACBG Grouper' => [
        'grouper_inacbg_stage1' => ['title' => 'INACBG Grouper Stage 1', 'description' => 'INACBG grouping stage 1'],
        'grouper_inacbg_stage2' => ['title' => 'INACBG Grouper Stage 2', 'description' => 'INACBG grouping stage 2'],
        'inacbg_grouper_final' => ['title' => 'Finalize INACBG', 'description' => 'Finalize INACBG coding'],
    ],
    'Search' => [
        'search_diagnosis_inagrouper' => ['title' => 'Search Diagnosis iDRG', 'description' => 'Search iDRG diagnosis codes'],
        'search_procedures_inagrouper' => ['title' => 'Search Procedure iDRG', 'description' => 'Search iDRG procedure codes'],
        'search_diagnosis' => ['title' => 'Search Diagnosis INACBG', 'description' => 'Search INACBG diagnosis codes'],
        'search_procedures' => ['title' => 'Search Procedure INACBG', 'description' => 'Search INACBG procedure codes'],
    ],
];

// Field definitions for each module
$moduleFields = [
    'new_claim' => [
        'nomor_kartu' => ['label' => 'Card Number', 'type' => 'text', 'required' => true],
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'nomor_rm' => ['label' => 'Medical Record Number', 'type' => 'text', 'required' => true],
        'nama_pasien' => ['label' => 'Patient Name', 'type' => 'text', 'required' => true],
        'tgl_lahir' => ['label' => 'Birth Date', 'type' => 'datetime-local', 'required' => true],
        'gender' => ['label' => 'Gender', 'type' => 'select', 'required' => true, 'options' => ['1' => 'Male', '2' => 'Female']],
    ],
    'update_patient' => [
        'nomor_rm' => ['label' => 'Medical Record Number', 'type' => 'text', 'required' => true],
        'coder_nik' => ['label' => 'Coder NIK', 'type' => 'text', 'required' => true],
        'nomor_kartu' => ['label' => 'Card Number', 'type' => 'text'],
        'nama_pasien' => ['label' => 'Patient Name', 'type' => 'text'],
        'tgl_lahir' => ['label' => 'Birth Date', 'type' => 'datetime-local'],
        'gender' => ['label' => 'Gender', 'type' => 'select', 'options' => ['1' => 'Male', '2' => 'Female']],
    ],
    'delete_patient' => [
        'nomor_rm' => ['label' => 'Medical Record Number', 'type' => 'text', 'required' => true],
        'coder_nik' => ['label' => 'Coder NIK', 'type' => 'text', 'required' => true],
    ],
    'set_claim_data' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'nomor_kartu' => ['label' => 'Card Number', 'type' => 'text'],
        'tgl_masuk' => ['label' => 'Admission Date', 'type' => 'datetime-local'],
        'tgl_pulang' => ['label' => 'Discharge Date', 'type' => 'datetime-local'],
        'cara_masuk' => ['label' => 'Admission Method', 'type' => 'select', 'options' => [
            'gp' => 'Rujukan FKTP', 'hosp-trans' => 'Rujukan FKRTL', 'mp' => 'Rujukan Spesialis',
            'outp' => 'Dari Rawat Jalan', 'inp' => 'Dari Rawat Inap', 'emd' => 'Dari Rawat Darurat',
            'born' => 'Lahir di RS', 'nursing' => 'Rujukan Panti Jompo', 'psych' => 'RS Jiwa',
            'rehab' => 'Rujukan Fasilitas Rehab', 'other' => 'Lain-lain'
        ]],
        'jenis_rawat' => ['label' => 'Treatment Type', 'type' => 'select', 'options' => ['1' => 'Rawat Inap', '2' => 'Rawat Jalan']],
        'kelas_rawat' => ['label' => 'Room Class', 'type' => 'select', 'options' => ['1' => 'Kelas 1', '2' => 'Kelas 2', '3' => 'Kelas 3']],
        'coder_nik' => ['label' => 'Coder NIK', 'type' => 'text'],
        'nama_dokter' => ['label' => 'Doctor Name', 'type' => 'text'],
        'kode_tarif' => ['label' => 'Tarif Code', 'type' => 'text'],
        'payor_id' => ['label' => 'Payor ID', 'type' => 'text'],
        'payor_cd' => ['label' => 'Payor Code', 'type' => 'text'],
        'cob_cd' => ['label' => 'COB Code', 'type' => 'text'],
    ],
    'idrg_diagnosa_set' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'diagnosa' => ['label' => 'Diagnosis Codes', 'type' => 'text', 'required' => true, 'help' => 'Hash-separated: S71.0#S87.9#E11.9'],
    ],
    'idrg_diagnosa_get' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'idrg_procedure_set' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'procedure' => ['label' => 'Procedure Codes', 'type' => 'text', 'required' => true, 'help' => 'Hash-separated: 81.51#86.28+2#91.799'],
    ],
    'inacbg_procedure_get' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'claim_print' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'get_claim_data' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'delete_claim' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'coder_nik' => ['label' => 'Coder NIK', 'type' => 'text', 'required' => true],
    ],
    'claim_final' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'coder_nik' => ['label' => 'Coder NIK', 'type' => 'text', 'required' => true],
    ],
    'generate_claim_number' => [],
    'send_claim' => [
        'start_dt' => ['label' => 'Start Date', 'type' => 'date', 'required' => true],
        'stop_dt' => ['label' => 'End Date', 'type' => 'date', 'required' => true],
        'jenis_rawat' => ['label' => 'Treatment Type', 'type' => 'select', 'required' => true, 'options' => ['1' => 'Rawat Inap', '2' => 'Rawat Jalan', '3' => 'Both']],
        'date_type' => ['label' => 'Date Type', 'type' => 'select', 'required' => true, 'options' => ['1' => 'Discharge Date', '2' => 'Grouping Date']],
    ],
    'send_claim_individual' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'get_claim_status' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'grouper_idrg_stage1' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'grouper_idrg_stage2' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'topup_codes' => ['label' => 'Topup Codes', 'type' => 'text', 'help' => 'Hash-separated codes from stage 1'],
    ],
    'grouper_inacbg_stage1' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'grouper_inacbg_stage2' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
        'special_cmg' => ['label' => 'Special CMG', 'type' => 'text', 'help' => 'Hash-separated codes from stage 1'],
    ],
    'idrg_grouper_final' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'inacbg_grouper_final' => [
        'nomor_sep' => ['label' => 'SEP Number', 'type' => 'text', 'required' => true],
    ],
    'search_diagnosis_inagrouper' => [
        'keyword' => ['label' => 'Keyword', 'type' => 'text', 'required' => true, 'help' => 'Code or diagnosis name'],
    ],
    'search_procedures_inagrouper' => [
        'keyword' => ['label' => 'Keyword', 'type' => 'text', 'required' => true, 'help' => 'Code or procedure name'],
    ],
    'search_diagnosis' => [
        'keyword' => ['label' => 'Keyword', 'type' => 'text', 'required' => true, 'help' => 'Code or diagnosis name'],
    ],
    'search_procedures' => [
        'keyword' => ['label' => 'Keyword', 'type' => 'text', 'required' => true, 'help' => 'Code or procedure name'],
    ],
];

$currentModule = $method;
$currentModuleInfo = null;
foreach ($moduleCategories as $cat => $modules) {
    if (isset($modules[$method])) {
        $currentModuleInfo = $modules[$method];
        break;
    }
}
$currentModuleInfo = $currentModuleInfo ?? ['title' => 'New Claim', 'description' => 'Create new claim and register patient'];
$fields = $moduleFields[$method] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Klaim API Client v5.10.7</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#64748b',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-80 bg-white shadow-lg overflow-y-auto border-r border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-800">E-Klaim API</h1>
                <p class="text-xs text-gray-500">Version 5.10.7</p>
            </div>
            
            <div class="p-2">
                <?php foreach ($moduleCategories as $category => $modules): ?>
                <div class="mb-4">
                    <h2 class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-100 rounded-lg mx-2 mb-2">
                        <?php echo htmlspecialchars($category); ?>
                    </h2>
                    <div class="space-y-1">
                        <?php foreach ($modules as $key => $info): ?>
                        <button type="button" 
                            onclick="selectModule('<?php echo $key; ?>')"
                            class="w-full text-left px-3 py-2 text-sm rounded-lg transition-colors duration-150 <?php echo $method === $key ? 'bg-blue-50 text-blue-700 font-medium' : 'text-gray-700 hover:bg-gray-50'; ?>">
                            <div class="font-medium"><?php echo htmlspecialchars($info['title']); ?></div>
                            <div class="text-xs text-gray-500 truncate"><?php echo htmlspecialchars($info['description']); ?></div>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="p-6">
                <form method="POST" class="max-w-3xl mx-auto">
                    <input type="hidden" name="method" id="method" value="<?php echo $method; ?>">
                    
                    <!-- Header -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($currentModuleInfo['title']); ?></h2>
                        <p class="text-gray-600"><?php echo htmlspecialchars($currentModuleInfo['description']); ?></p>
                    </div>
                    
                    <?php if ($error): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                        <div class="flex">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9.973 9.973 0 0118 0z"></path>
                            </svg>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Form -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                        <?php if (empty($fields)): ?>
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h4m5-6v-4a1 1 0 00-1-1h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1z"></path>
                                </svg>
                                <p class="text-gray-500">No parameters required for this module.</p>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach ($fields as $field => $config): ?>
                                <div class="<?php echo isset($config['options']) ? 'md:col-span-2' : ''; ?> mb-4">
                                    <label for="<?php echo $field; ?>" class="block text-sm font-medium text-gray-700 mb-1">
                                        <?php echo htmlspecialchars($config['label']); ?>
                                        <?php if (!empty($config['required'])): ?>
                                            <span class="text-red-500">*</span>
                                        <?php endif; ?>
                                    </label>
                                    <?php if (!empty($config['help'])): ?>
                                        <p class="text-xs text-gray-500 mb-1"><?php echo htmlspecialchars($config['help']); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($config['type'] === 'select'): ?>
                                        <select name="<?php echo $field; ?>" id="<?php echo $field; ?>" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">-- Select --</option>
                                            <?php foreach ($config['options'] as $val => $label): ?>
                                                <option value="<?php echo $val; ?>"><?php echo htmlspecialchars($label); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <input type="<?php echo $config['type']; ?>" name="<?php echo $field; ?>" id="<?php echo $field; ?>" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            <?php if (!empty($config['required'])): ?>required<?php endif; ?>>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    Submit Request
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>
                
                <!-- Response -->
                <?php if ($result): ?>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Response</h3>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo ($result['metadata']['code'] ?? 500) == 200 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $result['metadata']['code'] ?? 'Error'; ?>
                        </span>
                    </div>
                    <pre class="bg-gray-50 p-4 rounded-md overflow-x-auto text-sm text-gray-700"><?php echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function selectModule(method) {
            document.getElementById('method').value = method;
            document.forms[0].submit();
        }
    </script>
</body>
</html>