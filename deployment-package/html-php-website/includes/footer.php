    <!-- Footer -->
    <footer class="bg-gradient-to-br from-emerald-50 via-green-50 to-gray-50 border-t-2 border-emerald-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- About Column -->
                <div class="lg:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-bold text-xl">STG</span>
                        </div>
                        <span class="text-2xl font-bold text-gray-900">Scan Tech Group</span>
                    </div>
                    <p class="text-gray-600 mb-6 leading-relaxed max-w-md">
                        A diversified UAE-based enterprise delivering innovation, reliability, and growth across industries worldwide for over 40 years.
                    </p>
                    <div class="flex items-center space-x-2">
                        <div class="flex items-center space-x-4">
                            <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                                <span class="font-bold text-emerald-600">40+</span>
                                <span class="text-xs text-gray-500 ml-1">Years</span>
                            </div>
                            <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                                <span class="font-bold text-emerald-600">8</span>
                                <span class="text-xs text-gray-500 ml-1">Countries</span>
                            </div>
                            <div class="px-4 py-2 bg-white border-2 border-emerald-200 rounded-xl shadow-sm">
                                <span class="font-bold text-emerald-600">20+</span>
                                <span class="text-xs text-gray-500 ml-1">Companies</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold text-lg mb-6 text-emerald-700">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="text-gray-600 hover:text-emerald-600 transition-colors">Home</a></li>
                        <li><a href="services.php" class="text-gray-600 hover:text-emerald-600 transition-colors">Services</a></li>
                        <li><a href="about.php" class="text-gray-600 hover:text-emerald-600 transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="text-gray-600 hover:text-emerald-600 transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="font-bold text-lg mb-6 text-emerald-700">Our Services</h4>
                    <ul class="space-y-3">
                        <?php foreach ($servicesData as $service): ?>
                            <li>
                                <a href="service-detail.php?slug=<?php echo $service['slug']; ?>" class="text-gray-600 hover:text-emerald-600 transition-colors text-sm">
                                    <?php echo $service['title']; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="mt-12 pt-8 border-t-2 border-emerald-100">
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-semibold mb-1 text-emerald-800">Location</h5>
                            <p class="text-gray-600 text-sm">Business Bay, Dubai, UAE</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-semibold mb-1 text-emerald-800">Phone</h5>
                            <p class="text-gray-600 text-sm">+971 4 XXX XXXX</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="font-semibold mb-1 text-emerald-800">Email</h5>
                            <p class="text-gray-600 text-sm">info@scantechgroup.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="text-center pt-8 border-t-2 border-emerald-100">
                <p class="text-gray-500 text-sm">
                    &copy; <?php echo date('Y'); ?> Scan Tech Group. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
