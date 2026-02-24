<?php
require_once 'data/content.php';
include 'includes/header.php';
?>

<!-- Hero Slider -->
<section class="relative h-screen overflow-hidden mt-20 bg-gradient-to-br from-emerald-50 via-white to-green-50" id="hero-slider">
    <?php foreach ($heroSlides as $index => $slide): ?>
        <div class="slide absolute inset-0 transition-opacity duration-1000 <?php echo $index === 0 ? 'opacity-100' : 'opacity-0'; ?>" data-slide="<?php echo $index; ?>">
            <div class="absolute inset-0">
                <img src="<?php echo $slide['image']; ?>" alt="<?php echo $slide['title']; ?>" class="w-full h-full object-cover opacity-15">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-50 via-white/95 to-green-50/90"></div>
            </div>
            
            <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                <div class="max-w-3xl">
                    <h1 class="text-6xl md:text-8xl font-bold bg-gradient-to-r from-emerald-700 to-emerald-600 bg-clip-text text-transparent mb-4 tracking-tight">
                        <?php echo $slide['title']; ?>
                    </h1>
                    <p class="text-2xl md:text-3xl text-emerald-600 font-semibold mb-4">
                        <?php echo $slide['subtitle']; ?>
                    </p>
                    <p class="text-lg md:text-xl text-gray-700 mb-8 leading-relaxed">
                        <?php echo $slide['description']; ?>
                    </p>
                    <a href="<?php echo $slide['link']; ?>">
                        <button class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-8 py-4 text-lg font-semibold rounded-xl inline-flex items-center group transition-all shadow-lg hover:shadow-xl">
                            Learn More
                            <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Navigation Arrows -->
    <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 hover:bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 transition-all z-10 shadow-lg border border-emerald-100">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/90 hover:bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600 transition-all z-10 shadow-lg border border-emerald-100">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <!-- Slide Indicators -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-3 z-10" id="slide-indicators">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <button onclick="goToSlide(<?php echo $index; ?>)" class="slide-indicator w-3 h-3 rounded-full transition-all <?php echo $index === 0 ? 'bg-emerald-600 w-8' : 'bg-emerald-200 hover:bg-emerald-300'; ?>" data-index="<?php echo $index; ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<!-- Chairman Message -->
<section class="py-20 bg-gradient-to-r from-emerald-50 to-green-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto bg-white rounded-2xl p-10 shadow-lg border border-emerald-100">
            <h2 class="text-4xl md:text-5xl font-bold text-emerald-800 mb-6">
                <?php echo $chairmanMessage['title']; ?>
            </h2>
            <p class="text-xl text-gray-700 leading-relaxed mb-8">
                <?php echo $chairmanMessage['message']; ?>
            </p>
            <a href="<?php echo $chairmanMessage['readMoreLink']; ?>" class="text-emerald-600 hover:text-emerald-700 font-semibold inline-flex items-center group">
                Read More
                <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($servicesData as $service): ?>
                <a href="service-detail.php?slug=<?php echo $service['slug']; ?>">
                    <div class="bg-white border border-gray-200 overflow-hidden group hover:border-emerald-500 transition-all duration-300 rounded-2xl h-full shadow-sm hover:shadow-xl">
                        <div class="relative h-64 overflow-hidden">
                            <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <h3 class="text-2xl font-bold text-white mb-2"><?php echo $service['title']; ?></h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 leading-relaxed mb-4">
                                <?php echo $service['shortDescription']; ?>
                            </p>
                            <span class="text-emerald-600 hover:text-emerald-700 font-semibold inline-flex items-center group-hover:translate-x-1 transition-transform">
                                Learn More
                                <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-white border-y border-gray-200">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <?php foreach ($statsData as $stat): ?>
                <div class="text-center">
                    <div class="text-5xl md:text-6xl font-bold text-emerald-600 mb-2 counter" data-target="<?php echo $stat['value']; ?>">
                        0<?php echo $stat['suffix']; ?>
                    </div>
                    <div class="text-lg font-semibold text-gray-900 tracking-wider">
                        <?php echo $stat['label']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Why Choose Scan Tech Group
            </h2>
            <p class="text-xl text-gray-600">
                Four decades of excellence delivering reliable solutions across multiple sectors
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <?php
            $whyChoose = [
                ['title' => '40+ Years Experience', 'desc' => 'Proven track record of excellence'],
                ['title' => 'Global Presence', 'desc' => 'Operations across 8 countries'],
                ['title' => 'Diverse Portfolio', 'desc' => '6 major business sectors'],
                ['title' => 'Expert Team', 'desc' => '5,000+ skilled professionals'],
                ['title' => 'Innovation Focus', 'desc' => 'Cutting-edge solutions'],
                ['title' => 'Trusted Partner', 'desc' => 'Long-term relationships']
            ];
            foreach ($whyChoose as $item): ?>
                <div class="bg-white p-8 rounded-2xl border border-gray-200 hover:border-emerald-500 transition-all shadow-sm hover:shadow-lg">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo $item['title']; ?></h3>
                    <p class="text-gray-600"><?php echo $item['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-emerald-600 to-emerald-700">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Ready to Partner With Us?
        </h2>
        <p class="text-xl text-emerald-50 mb-8 max-w-2xl mx-auto">
            Let's discuss how Scan Tech Group can help your business achieve its goals
        </p>
        <a href="contact.php">
            <button class="bg-white hover:bg-emerald-50 text-emerald-600 px-8 py-4 text-lg font-semibold rounded-xl inline-flex items-center group transition-all shadow-lg hover:shadow-2xl">
                Get In Touch
                <svg class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
