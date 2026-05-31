<?php
/**
 * Shared Assets for E-Klaim API Client
 * Contains common CSS configuration, JS and icons
 * Version 5.10.7
 */

// Common SVG Icons
$icons = [
    'user-plus' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v.75A2.25 2.25 0 0015.75 15h-6a2.25 2.25 0 01-2.25-2.25v-.75m8.25-4.5a2.25 2.25 0 00-2.25-2.25h-6A2.25 2.25 0 006 12v.75m8.25 4.5v.75a2.25 2.25 0 01-2.25 2.25h-6a2.25 2.25 0 01-2.25-2.25v-.75m8.25-4.5H6"/></svg>',
    'user-edit' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-1.5l2.25-2.25a1.5 1.5 0 00-2.12-2.12L11 14.88V11a1 1 0 00-1-1z"/></svg>',
    'user-minus' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10V3M15 14H9m12 0a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2m12 0v5a2 2 0 002 2h6a2 2 0 002-2v-5m-6 0h6"/></svg>',
    'document-text' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h4m5-6v-4a1 1 0 00-1-1h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V8z"/></svg>',
    'document' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h4m5-6v-4a1 1 0 00-1-1h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V8z"/></svg>',
    'trash' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.146A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.854L5 7m5 5v6m4-6v6m5-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>',
    'check-circle' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9.973 9.973 0 0118 0z"/></svg>',
    'printer' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7m-6 12h6m-2 4h-2v-4h4v4m-6-4H6v-4h12v4h-6v4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>',
    'medical-cross' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4m4 4V8m0 8l-4-4 4-4"/></svg>',
    'medical-box' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 8l-8 4-8-4m16-4v8m0-8l-8 4-8-4M4 12v8a2 2 0 002 2h12a2 2 0 002-2v-8"/></svg>',
    'clipboard' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h4a2 2 0 002-2M9 5v2m6-2v2m-6 8h6"/></svg>',
    'hashtag' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l10-10M7 20V12m0 8L5 12m2 8V4m0 0l10 10M7 4v8m10-10V4M7 4l10 10"/></svg>',
    'send' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9-7-9-7-9 7 9 7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5"/></svg>',
    'chart-bar' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6m5 6v-4m-4 4V5a2 2 0 012-2h6a2 2 0 012 2v14a2 2 0 01-2 2H9a2 2 0 01-2-2z"/></svg>',
    'number-1' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 14l3 3 3-3m4-6v6a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1m-6 8h2m2 0h2"/></svg>',
    'number-2' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 14l3 3 3-3m4-6v6a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1m-6 8h2m2 0h2m-6-4h6"/></svg>',
    'search' => '<svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
    'home' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"/></svg>',
    'catalog' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>',
    'grid' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>',
];

/**
 * Get module categories for index page
 */
function getModuleCategories() {
    return [
        'Patient Management' => [
            'new_claim' => ['title' => 'New Claim', 'description' => 'Create new claim and register patient', 'icon' => 'user-plus'],
            'update_patient' => ['title' => 'Update Patient', 'description' => 'Update patient data', 'icon' => 'user-edit'],
            'delete_patient' => ['title' => 'Delete Patient', 'description' => 'Delete patient data', 'icon' => 'user-minus'],
        ],
        'Claim Data' => [
            'set_claim_data' => ['title' => 'Set Claim Data', 'description' => 'Set/update claim data', 'icon' => 'document-text'],
            'get_claim_data' => ['title' => 'Get Claim Data', 'description' => 'Get claim details', 'icon' => 'document'],
            'delete_claim' => ['title' => 'Delete Claim', 'description' => 'Delete claim', 'icon' => 'trash'],
            'claim_final' => ['title' => 'Claim Final', 'description' => 'Finalize claim', 'icon' => 'check-circle'],
            'claim_print' => ['title' => 'Claim Print', 'description' => 'Print claim (PDF output)', 'icon' => 'printer'],
        ],
        'Diagnosis & Procedure' => [
            'idrg_diagnosa_set' => ['title' => 'Set Diagnosis', 'description' => 'Set diagnosis codes (ICD-10-IM)', 'icon' => 'medical-cross'],
            'idrg_diagnosa_get' => ['title' => 'Get Diagnosis', 'description' => 'Get diagnosis codes', 'icon' => 'clipboard'],
            'idrg_procedure_set' => ['title' => 'Set Procedure', 'description' => 'Set procedure codes (ICD-9-IM)', 'icon' => 'medical-box'],
            'inacbg_procedure_get' => ['title' => 'Get Procedure', 'description' => 'Get procedure codes', 'icon' => 'clipboard'],
        ],
        'Claim Submission' => [
            'generate_claim_number' => ['title' => 'Generate Claim Number', 'description' => 'Generate new claim number', 'icon' => 'hashtag'],
            'send_claim' => ['title' => 'Send Claim', 'description' => 'Send collective claims', 'icon' => 'send'],
            'send_claim_individual' => ['title' => 'Send Claim Individual', 'description' => 'Send individual claim', 'icon' => 'send'],
            'get_claim_status' => ['title' => 'Get Claim Status', 'description' => 'Get claim status', 'icon' => 'chart-bar'],
        ],
        'iDRG Grouper' => [
            'grouper_idrg_stage1' => ['title' => 'iDRG Grouper Stage 1', 'description' => 'iDRG grouping stage 1', 'icon' => 'number-1'],
            'grouper_idrg_stage2' => ['title' => 'iDRG Grouper Stage 2', 'description' => 'iDRG grouping stage 2', 'icon' => 'number-2'],
            'idrg_grouper_final' => ['title' => 'Finalize iDRG', 'description' => 'Finalize iDRG coding', 'icon' => 'check-circle'],
        ],
        'INACBG Grouper' => [
            'grouper_inacbg_stage1' => ['title' => 'INACBG Grouper Stage 1', 'description' => 'INACBG grouping stage 1', 'icon' => 'number-1'],
            'grouper_inacbg_stage2' => ['title' => 'INACBG Grouper Stage 2', 'description' => 'INACBG grouping stage 2', 'icon' => 'number-2'],
            'inacbg_grouper_final' => ['title' => 'Finalize INACBG', 'description' => 'Finalize INACBG coding', 'icon' => 'check-circle'],
        ],
        'Search' => [
            'search_diagnosis_inagrouper' => ['title' => 'Search Diagnosis iDRG', 'description' => 'Search iDRG diagnosis codes', 'icon' => 'search'],
            'search_procedures_inagrouper' => ['title' => 'Search Procedure iDRG', 'description' => 'Search iDRG procedure codes', 'icon' => 'search'],
            'search_diagnosis' => ['title' => 'Search Diagnosis INACBG', 'description' => 'Search INACBG diagnosis codes', 'icon' => 'search'],
            'search_procedures' => ['title' => 'Search Procedure INACBG', 'description' => 'Search INACBG procedure codes', 'icon' => 'search'],
        ],
    ];
}

/**
 * Get module fields for catalog page
 */
function getModuleFields() {
    return [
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
}

/**
 * Get Tailwind config JS
 */
function getTailwindConfig() {
    return "tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#1e40af',
                    secondary: '#64748b',
                    accent: '#3b82f6',
                    success: '#10b981',
                    warning: '#f59e0b',
                    danger: '#ef4444',
                }
            }
        }
    }";
}

/**
 * Get shared HTML head
 */
function getHtmlHead($title = 'E-Klaim API Client v5.10.7') {
    $tailwindConfig = getTailwindConfig();
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        {$tailwindConfig}
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
HTML;
}

/**
 * Get shared header
 */
function getHeader($apiUrl) {
    return <<<HTML
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">E-Klaim API Client</h1>
                <p class="text-sm text-gray-500">Version 5.10.7</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">API Endpoint</p>
                <p class="text-xs text-gray-400">{$apiUrl}</p>
            </div>
        </div>
    </div>
</header>
HTML;
}

/**
 * Get shared navigation
 */
function getNavigation() {
    global $icons;
    return '<nav class="bg-white border-b border-gray-200 sticky top-0 z-20">
    <div class="max-w-7xl mx-auto px-6 py-3">
        <div class="flex items-center space-x-6">
            <a href="index.php" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition-colors">
                ' . $icons['home'] . '
                <span>Home</span>
            </a>
            <a href="catalog.php" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 transition-colors">
                ' . $icons['catalog'] . '
                <span>Catalog</span>
            </a>
        </div>
    </div>
</nav>';
}

/**
 * Get shared footer
 */
function getFooter() {
    return <<<HTML
<footer class="bg-white border-t border-gray-200 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-4 text-center">
        <p class="text-xs text-gray-400">© 2024 E-Klaim API Client. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
HTML;
}