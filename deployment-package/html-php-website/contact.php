<?php
require_once 'data/content.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-80 mt-20 bg-gradient-to-r from-emerald-900 to-emerald-700">
    <div class="relative h-full container mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
        <div class="max-w-3xl">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-4">
                <?php echo $contactData['title']; ?>
            </h1>
            <p class="text-xl text-emerald-100">
                <?php echo $contactData['subtitle']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <div class="bg-gray-900 border border-gray-700 hover:border-emerald-600 transition-all rounded-lg p-6">
                <div class="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2"><?php echo $contactData['headquarters']['title']; ?></h3>
                <p class="text-gray-400"><?php echo $contactData['headquarters']['address']; ?></p>
            </div>

            <div class="bg-gray-900 border border-gray-700 hover:border-emerald-600 transition-all rounded-lg p-6">
                <div class="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Phone</h3>
                <p class="text-gray-400"><?php echo $contactData['phone']; ?></p>
            </div>

            <div class="bg-gray-900 border border-gray-700 hover:border-emerald-600 transition-all rounded-lg p-6">
                <div class="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Email</h3>
                <p class="text-gray-400"><?php echo $contactData['email']; ?></p>
            </div>

            <div class="bg-gray-900 border border-gray-700 hover:border-emerald-600 transition-all rounded-lg p-6">
                <div class="w-14 h-14 bg-emerald-600/20 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-white text-lg mb-2">Working Hours</h3>
                <p class="text-gray-400"><?php echo $contactData['workingHours']; ?></p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-gray-900 border border-gray-700 rounded-lg p-8">
                <h2 class="text-3xl text-white font-bold mb-2">Send us a Message</h2>
                <p class="text-gray-400 mb-8">Fill out the form below and we'll get back to you as soon as possible</p>
                
                <form id="contact-form" method="POST" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-white mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="John Doe">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-white mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="john@company.com">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-white mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="+971 XX XXX XXXX">
                        </div>
                        
                        <div>
                            <label for="company" class="block text-white mb-2">Company Name</label>
                            <input type="text" id="company" name="company" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="Your Company">
                        </div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-white mb-2">Subject *</label>
                        <input type="text" id="subject" name="subject" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="How can we help you?">
                    </div>
                    
                    <div>
                        <label for="message" class="block text-white mb-2">Message *</label>
                        <textarea id="message" name="message" required rows="6" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 text-white rounded-lg focus:border-emerald-600 focus:outline-none" placeholder="Tell us more about your requirements..."></textarea>
                    </div>
                    
                    <div id="success-message" class="hidden flex items-center space-x-2 text-emerald-400 bg-emerald-900/30 p-4 rounded-lg border border-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="font-medium">Message sent successfully! We'll get back to you soon.</span>
                    </div>
                    
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 text-lg font-semibold rounded-lg transition-all">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-8 text-center">Find Us</h2>
            <div class="bg-gray-800 border border-gray-700 rounded-lg overflow-hidden h-96 flex items-center justify-center">
                <div class="text-center">
                    <svg class="h-16 w-16 text-emerald-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-xl text-white font-semibold mb-2"><?php echo $contactData['headquarters']['title']; ?></p>
                    <p class="text-gray-400"><?php echo $contactData['headquarters']['address']; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
