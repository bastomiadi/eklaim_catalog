<?php
/**
 * E-Klaim API Client - Landing Page
 * Modern grid layout with all modules
 * Version 5.10.7
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../helpers/encryption_helper.php';
require_once __DIR__ . '/../modules/ModuleFactory.php';
require_once __DIR__ . '/assets.php';

$moduleCategories = getModuleCategories();
$icons = $GLOBALS['icons'];
?>

<?php echo getHtmlHead(); ?>
<body class="bg-gray-50 min-h-screen">
    <?php echo getHeader(API_URL); ?>
    <?php echo getNavigation(); ?>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Welcome to E-Klaim API Client</h2>
            <p class="text-gray-600">Select a module to get started with the healthcare claim management system.</p>
        </div>

        <!-- View All Catalog Button -->
        <div class="mb-6">
            <a href="catalog.php" class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                <?php echo $icons['grid']; ?>
                <span>Lihat Semua Katalog</span>
            </a>
        </div>

        <!-- Module Categories Grid -->
        <?php foreach ($moduleCategories as $category => $modules): ?>
        <section class="mb-10">
            <div class="flex items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($category); ?></h3>
                <div class="flex-1 h-px bg-gray-200 ml-4"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($modules as $method => $info): ?>
                <a href="catalog.php?method=<?php echo $method; ?>" 
                   class="module-card bg-white rounded-lg border border-gray-200 p-4 hover:border-blue-300 hover:bg-blue-50 group">
                    <div class="flex items-start justify-between mb-3">
                        <?php echo $icons[$info['icon']] ?? ''; ?>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 group-hover:bg-blue-100 group-hover:text-blue-700 transition-colors">
                            →
                        </span>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($info['title']); ?></h4>
                    <p class="text-sm text-gray-500 leading-relaxed"><?php echo htmlspecialchars($info['description']); ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </main>

    <?php echo getFooter(); ?>
</body>
</html>