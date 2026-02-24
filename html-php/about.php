<?php
require_once 'data/content.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-96 mt-20">
    <div class="absolute inset-0">
        <img src="<?php echo $aboutData['hero']['image']; ?>" alt="About Us" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/90 to-gray-900/60"></div>
    </div>
    
    <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="max-w-3xl">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-4">
                <?php echo $aboutData['hero']['title']; ?>
            </h1>
            <p class="text-2xl text-emerald-400 font-semibold mb-4">
                <?php echo $aboutData['hero']['subtitle']; ?>
            </p>
            <p class="text-xl text-gray-300">
                <?php echo $aboutData['hero']['description']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-16 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <?php foreach ($statsData as $stat): ?>
                <div class="text-center">
                    <div class="text-5xl font-bold text-emerald-400 mb-2">
                        <?php echo $stat['value'] . $stat['suffix']; ?>
                    </div>
                    <div class="text-lg font-semibold text-white tracking-wider">
                        <?php echo $stat['label']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Who We Are -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-white mb-8"><?php echo $aboutData['whoWeAre']['title']; ?></h2>
            <p class="text-xl text-gray-300 leading-relaxed">
                <?php echo $aboutData['whoWeAre']['content']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Our Journey -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-white mb-8"><?php echo $aboutData['ourJourney']['title']; ?></h2>
            <p class="text-xl text-gray-300 leading-relaxed">
                <?php echo $aboutData['ourJourney']['content']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Leadership -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-white mb-8"><?php echo $aboutData['leadership']['title']; ?></h2>
            <p class="text-xl text-gray-300 leading-relaxed">
                <?php echo $aboutData['leadership']['content']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <div class="bg-gradient-to-br from-emerald-900 to-emerald-800 border border-emerald-700 rounded-lg p-8">
                <h3 class="text-3xl font-bold text-white mb-6"><?php echo $aboutData['vision']['title']; ?></h3>
                <p class="text-emerald-50 text-lg leading-relaxed">
                    <?php echo $aboutData['vision']['content']; ?>
                </p>
            </div>
            
            <div class="bg-gradient-to-br from-gray-800 to-gray-700 border border-gray-600 rounded-lg p-8">
                <h3 class="text-3xl font-bold text-white mb-6"><?php echo $aboutData['mission']['title']; ?></h3>
                <p class="text-gray-200 text-lg leading-relaxed">
                    <?php echo $aboutData['mission']['content']; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-white mb-12 text-center">
                Our Core Values
            </h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($aboutData['values'] as $value): ?>
                    <div class="bg-gray-800 p-8 rounded-lg border border-gray-700 hover:border-emerald-600 transition-all">
                        <div class="w-12 h-12 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3"><?php echo $value['title']; ?></h3>
                        <p class="text-gray-400 leading-relaxed"><?php echo $value['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">
            Want to Learn More?
        </h2>
        <p class="text-xl text-emerald-100 mb-8 max-w-2xl mx-auto">
            Discover our services and how we can partner with your business
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="index.php">
                <button class="bg-white hover:bg-gray-100 text-emerald-900 px-8 py-4 text-lg font-semibold rounded-lg inline-flex items-center group transition-all">
                    View Services
                    <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </a>
            <a href="contact.php">
                <button class="bg-transparent hover:bg-white/10 text-white border-2 border-white px-8 py-4 text-lg font-semibold rounded-lg transition-all">
                    Contact Us
                </button>
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
