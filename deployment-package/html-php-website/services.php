<?php
require_once 'data/content.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-96 mt-20 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900">
    <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="max-w-4xl">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
                Our Services
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 leading-relaxed">
                Comprehensive solutions across six major business sectors, delivering excellence and innovation to businesses worldwide
            </p>
        </div>
    </div>
</section>

<!-- Services Grid - Large Cards -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-12">
            <?php foreach ($servicesData as $index => $service): ?>
                <div class="flex flex-col <?php echo ($index % 2 === 0) ? 'lg:flex-row' : 'lg:flex-row-reverse'; ?> gap-8 items-center">
                    <!-- Image Section -->
                    <div class="w-full lg:w-1/2">
                        <div class="relative h-96 rounded-xl overflow-hidden group">
                            <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>
                            <div class="absolute top-6 left-6">
                                <div class="px-4 py-2 bg-emerald-600 rounded-lg">
                                    <span class="text-white font-bold">0<?php echo $service['id']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="w-full lg:w-1/2">
                        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                            <?php echo $service['title']; ?>
                        </h2>
                        <p class="text-xl text-gray-300 mb-6 leading-relaxed">
                            <?php echo $service['fullDescription']; ?>
                        </p>

                        <!-- Stats -->
                        <div class="flex flex-wrap gap-4 mb-8">
                            <?php foreach ($service['stats'] as $key => $value): ?>
                                <div class="px-4 py-3 bg-gray-800 rounded-lg border border-gray-700">
                                    <div class="text-emerald-400 font-bold text-lg"><?php echo $value; ?></div>
                                    <div class="text-gray-400 text-sm capitalize"><?php echo str_replace('_', ' ', $key); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Features Preview -->
                        <div class="grid grid-cols-2 gap-3 mb-8">
                            <?php foreach (array_slice($service['features'], 0, 4) as $feature): ?>
                                <div class="flex items-center space-x-2 text-gray-300">
                                    <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                    <span class="text-sm"><?php echo $feature; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <a href="service-detail.php?slug=<?php echo $service['slug']; ?>">
                            <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-4 text-lg font-semibold rounded-lg inline-flex items-center group transition-all">
                                Learn More
                                <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </button>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- All Services Quick Links -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white mb-12 text-center">Quick Access to All Services</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
            <?php foreach ($servicesData as $service): ?>
                <a href="service-detail.php?slug=<?php echo $service['slug']; ?>">
                    <div class="bg-gray-900 border border-gray-700 hover:border-emerald-600 transition-all rounded-lg p-6 h-full group">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-xl font-bold text-white group-hover:text-emerald-400 transition-colors">
                                <?php echo $service['title']; ?>
                            </h3>
                            <svg class="h-5 w-5 text-emerald-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </div>
                        <p class="text-gray-400 text-sm">
                            <?php echo $service['shortDescription']; ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Ready to Get Started?
        </h2>
        <p class="text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">
            Contact us today to discuss how our services can help your business achieve its objectives
        </p>
        <a href="contact.php">
            <button class="bg-white hover:bg-gray-100 text-emerald-900 px-8 py-4 text-lg font-semibold rounded-lg inline-flex items-center group transition-all">
                Contact Us Now
                <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
