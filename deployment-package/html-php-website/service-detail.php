<?php
require_once 'data/content.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$service = getServiceBySlug($slug);

if (!$service) {
    header('Location: services.php');
    exit;
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-96 mt-20">
    <div class="absolute inset-0">
        <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-gray-900/40"></div>
    </div>
    
    <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div>
            <a href="index.php" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 mb-4">
                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Home
            </a>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-4">
                <?php echo $service['title']; ?>
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl">
                <?php echo $service['shortDescription']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-6">About This Service</h2>
            <p class="text-xl text-gray-300 leading-relaxed mb-12">
                <?php echo $service['fullDescription']; ?>
            </p>

            <!-- Stats -->
            <div class="grid md:grid-cols-3 gap-6 mb-16">
                <?php foreach ($service['stats'] as $key => $value): ?>
                    <div class="bg-gray-900 border border-gray-700 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-emerald-400 mb-2"><?php echo $value; ?></div>
                        <div class="text-gray-400 capitalize"><?php echo str_replace('_', ' ', $key); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Features -->
            <h3 class="text-2xl font-bold text-white mb-8">Our Capabilities</h3>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($service['features'] as $feature): ?>
                    <div class="flex items-start space-x-3 bg-gray-900 p-4 rounded-lg border border-gray-700">
                        <div class="w-6 h-6 bg-emerald-600/20 rounded flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-300"><?php echo $feature; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Other Services -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white mb-12 text-center">Other Services</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php
            $otherServices = array_filter($servicesData, function($s) use ($service) {
                return $s['id'] !== $service['id'];
            });
            $otherServices = array_slice($otherServices, 0, 3);
            foreach ($otherServices as $otherService):
            ?>
                <a href="service-detail.php?slug=<?php echo $otherService['slug']; ?>">
                    <div class="bg-gray-800 border border-gray-700 overflow-hidden group hover:border-emerald-600 transition-all rounded-lg h-full">
                        <div class="relative h-48 overflow-hidden">
                            <img src="<?php echo $otherService['image']; ?>" alt="<?php echo $otherService['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/50 to-transparent"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2"><?php echo $otherService['title']; ?></h3>
                            <p class="text-gray-400 text-sm"><?php echo $otherService['shortDescription']; ?></p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">
            Interested in <?php echo $service['title']; ?>?
        </h2>
        <p class="text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">
            Contact us to discuss how we can help your business
        </p>
        <a href="contact.php">
            <button class="bg-white hover:bg-gray-100 text-emerald-900 px-8 py-4 text-lg font-semibold rounded-lg transition-all">
                Get In Touch
            </button>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
