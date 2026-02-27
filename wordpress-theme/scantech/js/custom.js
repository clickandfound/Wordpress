// Mobile Menu Toggle
jQuery(document).ready(function($) {
    $('#mobile-menu-toggle').on('click', function() {
        $('#mobile-menu').toggleClass('hidden');
    });
    
    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        if (this.hash !== '') {
            e.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 80
            }, 800);
        }
    });
});
