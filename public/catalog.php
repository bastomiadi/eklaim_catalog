<?php
/**
 * E-Klaim API Client
 * Complete UI with Tailwind CSS for all modules
 * Version 5.10.7
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/encryption_helper.php';
require_once __DIR__ . '/../modules/ModuleFactory.php';
require_once __DIR__ . '/assets.php';

$method = $_POST['method'] ?? $_GET['method'] ?? 'new_claim';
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

$moduleCategories = getModuleCategories();
$moduleFields = getModuleFields();
$icons = $GLOBALS['icons'];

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
        <?php echo getTailwindConfig(); ?>
    </script>
    <style>
        .sidebar-max-height {
            max-height: calc(100vh - 200px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php echo getHeader(API_URL); ?>
    <?php echo getNavigation(); ?>

    <!-- Main Content -->
    <div class="pt-[72px]">
        <div class="max-w-7xl mx-auto px-6 pb-12">
            <div class="flex gap-6">
                <!-- Modern Sidebar -->
                <aside class="w-80 bg-white shadow-lg border-r border-gray-200 rounded-lg overflow-hidden">
                    <div class="flex flex-col">
                        <!-- Sidebar Header -->
                        <div class="p-4 border-b border-gray-200 bg-gray-50">
                            <h2 class="text-lg font-semibold text-gray-800">Modules</h2>
                            <p class="text-xs text-gray-500 mt-1">Select a module to begin</p>
                        </div>
                        
                        <!-- Sidebar Scrollable Content -->
                        <div class="flex-1 overflow-y-auto sidebar-max-height">
                            <div class="p-3">
                                <?php foreach ($moduleCategories as $category => $modules): ?>
                                <div class="mb-6">
                                    <h3 class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-100 rounded-lg mx-2 mb-2">
                                        <?php echo htmlspecialchars($category); ?>
                                    </h3>
                                    <div class="space-y-1">
                                        <?php foreach ($modules as $key => $info): ?>
                                        <button type="button" 
                                            onclick="selectModule('<?php echo $key; ?>')"
                                            class="w-full text-left px-4 py-3 rounded-lg transition-all duration-200 <?php echo $method === $key ? 'bg-blue-50 text-blue-700 border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'; ?>">
                                            <div class="font-medium text-sm"><?php echo htmlspecialchars($info['title']); ?></div>
                                            <div class="text-xs text-gray-500 truncate mt-1"><?php echo htmlspecialchars($info['description']); ?></div>
                                        </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </aside>
                
                <!-- Main Form Content -->
                <div class="flex-1">
                    <div class="p-6">
                        <form method="POST" class="max-w-4xl mx-auto">
                            <input type="hidden" name="method" id="method" value="<?php echo $method; ?>">
                            
                            <!-- Module Header -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h2 class="text-2xl font-bold text-gray-800 mb-1"><?php echo htmlspecialchars($currentModuleInfo['title']); ?></h2>
                                        <p class="text-gray-600"><?php echo htmlspecialchars($currentModuleInfo['description']); ?></p>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <?php 
                                        $iconKey = null;
                                        foreach ($moduleCategories as $cat => $modules) {
                                            if (isset($modules[$method])) {
                                                $iconKey = $modules[$method]['icon'] ?? null;
                                                break;
                                            }
                                        }
                                        echo $icons[$iconKey] ?? $icons['document']; 
                                        ?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($error): ?>
                            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                                <div class="flex">
                                    <svg class="w-5 h-5 mr-2 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9.973 9.973 0 0118 0z"></path>
                                    </svg>
                                    <span><?php echo htmlspecialchars($error); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Form Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                                <?php if (empty($fields)): ?>
                                    <div class="text-center py-10">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h4m5-6v-4a1 1 0 00-1-1h-4a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1z"></path>
                                            </svg>
                                        </div>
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
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                                    <option value="">-- Select --</option>
                                                    <?php foreach ($config['options'] as $val => $label): ?>
                                                        <option value="<?php echo $val; ?>" <?php echo (isset($_POST[$field]) && $_POST[$field] == $val) ? 'selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php else: ?>
                                                <input type="<?php echo $config['type']; ?>" name="<?php echo $field; ?>" id="<?php echo $field; ?>" 
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    value="<?php echo htmlspecialchars($_POST[$field] ?? ''); ?>"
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
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-800">Response</h3>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo ($result['metadata']['code'] ?? 500) == 200 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                    <?php echo $result['metadata']['code'] ?? 'Error'; ?>
                                </span>
                            </div>
                            <pre class="bg-gray-50 p-4 rounded-md overflow-x-auto text-sm text-gray-700"><?php echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function selectModule(method) {
            document.getElementById('method').value = method;
            document.forms[0].submit();
        }
    </script>
    
    <?php echo getFooter(); ?>
</body>
</html>