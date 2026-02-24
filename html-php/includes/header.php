<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Tech Group - Diversified Business Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-900">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-gray-900/95 backdrop-blur-sm border-b border-gray-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xl"><?php echo $headerData['logoShort']; ?></span>
                    </div>
                    <span class="text-xl font-bold text-white hidden xl:block"><?php echo $headerData['logo']; ?></span>
                </a>
                
                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-12">
                    <?php foreach ($headerData['navigation'] as $item): ?>
                        <?php if (isset($item['hasDropdown']) && $item['hasDropdown']): ?>
                            <!-- Services Dropdown -->
                            <div class="relative dropdown-container">
                                <button class="flex items-center space-x-1 font-medium transition-colors text-lg whitespace-nowrap <?php echo (strpos($currentPage, 'service') !== false) ? 'text-emerald-400' : 'text-gray-300 hover:text-emerald-400'; ?>">
                                    <span><?php echo $item['label']; ?></span>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div class="dropdown-menu absolute top-full left-0 mt-2 w-72 bg-gray-800 border border-gray-700 rounded-lg shadow-2xl py-2 hidden">
                                    <a href="services.php" class="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors font-semibold border-b border-gray-700">All Services</a>
                                    <?php foreach ($servicesData as $service): ?>
                                        <a href="service-detail.php?slug=<?php echo $service['slug']; ?>" class="block px-5 py-3 text-gray-300 hover:bg-gray-700 hover:text-emerald-400 transition-colors"><?php echo $service['title']; ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <a href="<?php echo $item['path']; ?>" class="font-medium transition-colors text-lg whitespace-nowrap <?php echo ($currentPage === $item['path']) ? 'text-emerald-400' : 'text-gray-300 hover:text-emerald-400'; ?>">
                                <?php echo $item['label']; ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
                
                <a href="contact.php" class="hidden lg:block">
                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-base px-6 py-2.5 rounded-lg transition-all whitespace-nowrap">
                        Contact Us
                    </button>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="lg:hidden text-white">
                    <svg id="menu-icon" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="h-6 w-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden py-4 border-t border-gray-800">
                <nav class="flex flex-col space-y-4">
                    <?php foreach ($headerData['navigation'] as $item): ?>
                        <a href="<?php echo $item['path']; ?>" class="font-medium transition-colors <?php echo ($currentPage === $item['path']) ? 'text-emerald-400' : 'text-gray-300 hover:text-emerald-400'; ?>">
                            <?php echo $item['label']; ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </div>
    </header>
