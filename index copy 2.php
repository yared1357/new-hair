<?php
$pageTitle = "Home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center animated-gradient overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-amber-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-72 h-72 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse" style="animation-delay: 1s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Hero Content -->
            <div class="text-center lg:text-left" data-animate>
                <h2 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                    Welcome to <span class="gradient-text">Eyoba</span>
                </h2>
                <h3 class="text-3xl md:text-4xl font-semibold mb-6 text-gray-300">
                    Men's Hair Styles
                </h3>
                <p class="text-xl text-gray-400 mb-8 max-w-2xl">
                    Experience international standard grooming services. Where style meets precision, and every cut is a masterpiece.
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#contact" class="btn-primary">
                        <i class="fas fa-calendar-check mr-2"></i>Book Appointment
                    </a>
                    <a href="#services" class="btn-secondary">
                        <i class="fas fa-scissors mr-2"></i>View Services
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12">
                    <div class="text-center" data-animate>
                        <h4 class="text-4xl font-bold gradient-text counter" data-target="5000">0</h4>
                        <p class="text-gray-400 text-sm mt-2">Happy Clients</p>
                    </div>
                    <div class="text-center" data-animate>
                        <h4 class="text-4xl font-bold gradient-text counter" data-target="15">0</h4>
                        <p class="text-gray-400 text-sm mt-2">Years Experience</p>
                    </div>
                    <div class="text-center" data-animate>
                        <h4 class="text-4xl font-bold gradient-text counter" data-target="20">0</h4>
                        <p class="text-gray-400 text-sm mt-2">Expert Stylists</p>
                    </div>
                </div>
            </div>
            
            <!-- Hero Image -->
            <div class="relative" data-animate>
                <div class="relative z-10">
                    <div class="glass-effect rounded-3xl p-8 hover-lift">
                        <img src="https://images.unsplash.com/photo-1622286342621-4bd786c2447c?w=600&h=700&fit=crop" 
                             alt="Professional Barber" 
                             class="rounded-2xl w-full h-auto shadow-2xl">
                    </div>
                </div>
                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -left-6 glass-effect rounded-2xl p-6 float-animation">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-full flex items-center justify-center">
                            <i class="fas fa-award text-slate-900 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">Premium</p>
                            <p class="text-sm text-gray-400">Quality Service</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#services" class="text-amber-500">
            <i class="fas fa-chevron-down text-3xl"></i>
        </a>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-12 sm:py-14 bg-slate-900">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="gradient-text">Services</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 text-lg mt-4 max-w-2xl mx-auto">
                We offer a comprehensive range of grooming services tailored to modern men
            </p>
        </div>
        
        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="service-card animate-on-scroll stagger-1" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-cut text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Premium Haircut</h3>
                <p class="text-gray-400 mb-4">
                    Expert precision cuts tailored to your face shape and personal style. Includes consultation and styling.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Style Consultation</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Precision Cutting</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Professional Styling</li>
                </ul>
            </div>
            
            <!-- Service 2 -->
            <div class="service-card animate-on-scroll stagger-2" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-spa text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Beard Grooming</h3>
                <p class="text-gray-400 mb-4">
                    Professional beard trimming, shaping, and maintenance for the perfect look.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Beard Shaping</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Hot Towel Treatment</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Beard Oil Application</li>
                </ul>
            </div>
            
            <!-- Service 3 -->
            <div class="service-card animate-on-scroll stagger-3" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-spray-can text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Hair Styling</h3>
                <p class="text-gray-400 mb-4">
                    Modern styling techniques using premium products for a lasting finish.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Premium Products</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Modern Techniques</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Long-lasting Results</li>
                </ul>
            </div>
            
            <!-- Service 4 -->
            <div class="service-card animate-on-scroll stagger-4" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-tint text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Hair Coloring</h3>
                <p class="text-gray-400 mb-4">
                    Professional hair coloring services with premium, long-lasting color products.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Color Consultation</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Premium Products</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Natural Results</li>
                </ul>
            </div>
            
            <!-- Service 5 -->
            <div class="service-card animate-on-scroll stagger-5" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-user-tie text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Royal Shave</h3>
                <p class="text-gray-400 mb-4">
                    Traditional hot towel shave experience with premium shaving products.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Hot Towel Service</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Straight Razor Shave</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Aftershave Treatment</li>
                </ul>
            </div>
            
            <!-- Service 6 -->
            <div class="service-card animate-on-scroll stagger-6" data-animate>
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-magic text-slate-900 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Facial Treatment</h3>
                <p class="text-gray-400 mb-4">
                    Rejuvenating facial treatments designed specifically for men's skin.
                </p>
                <ul class="text-sm text-gray-500 space-y-2">
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Deep Cleansing</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Skin Analysis</li>
                    <li><i class="fas fa-check text-amber-500 mr-2"></i>Moisturizing</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-12 sm:py-14 bg-slate-800">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="gradient-text">Gallery</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 text-lg mt-4 max-w-2xl mx-auto">
                Explore our portfolio of stunning transformations
            </p>
        </div>
        
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?w=500&h=600&fit=crop" 
                     alt="Haircut Style 1" 
                     class="w-full h-full object-cover">
            </div>
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?w=500&h=600&fit=crop" 
                     alt="Haircut Style 2" 
                     class="w-full h-full object-cover">
            </div>
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?w=500&h=600&fit=crop" 
                     alt="Haircut Style 3" 
                     class="w-full h-full object-cover">
            </div>
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?w=500&h=600&fit=crop" 
                     alt="Haircut Style 4" 
                     class="w-full h-full object-cover">
            </div>
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1620331311520-246422fd82f9?w=500&h=600&fit=crop" 
                     alt="Haircut Style 5" 
                     class="w-full h-full object-cover">
            </div>
            <div class="image-overlay rounded-2xl overflow-hidden h-80 animate-on-scroll" data-animate>
                <img src="https://images.unsplash.com/photo-1621607512214-68297480165e?w=500&h=600&fit=crop" 
                     alt="Haircut Style 6" 
                     class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-12 sm:py-14 bg-slate-900">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="gradient-text">Pricing</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 text-lg mt-4 max-w-2xl mx-auto">
                Transparent pricing for premium services
            </p>
        </div>
        
        <!-- Pricing Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Basic Package -->
            <div class="price-card animate-on-scroll" data-animate>
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold mb-2">Basic</h3>
                    <div class="text-5xl font-bold gradient-text mb-2">$35</div>
                    <p class="text-gray-400">Perfect for quick touch-ups</p>
                </div>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Haircut</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Basic Styling</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Hair Wash</span>
                    </li>
                    <li class="flex items-center text-gray-600">
                        <i class="fas fa-times mr-3"></i>
                        <span>Beard Trim</span>
                    </li>
                </ul>
                <a href="#contact" class="btn-secondary w-full block text-center">Choose Plan</a>
            </div>
            
            <!-- Premium Package -->
            <div class="price-card featured animate-on-scroll" data-animate>
                <div class="absolute top-0 right-0 bg-amber-500 text-slate-900 px-4 py-1 rounded-bl-2xl rounded-tr-2xl font-bold text-sm">
                    POPULAR
                </div>
                <div class="text-center mb-6 mt-4">
                    <h3 class="text-2xl font-bold mb-2">Premium</h3>
                    <div class="text-5xl font-bold gradient-text mb-2">$65</div>
                    <p class="text-gray-400">Most popular choice</p>
                </div>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Premium Haircut</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Professional Styling</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Hair Wash & Treatment</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Beard Grooming</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Hot Towel Service</span>
                    </li>
                </ul>
                <a href="#contact" class="btn-primary w-full block text-center">Choose Plan</a>
            </div>
            
            <!-- Luxury Package -->
            <div class="price-card animate-on-scroll" data-animate>
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold mb-2">Luxury</h3>
                    <div class="text-5xl font-bold gradient-text mb-2">$95</div>
                    <p class="text-gray-400">Ultimate grooming experience</p>
                </div>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Everything in Premium</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Royal Shave</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Facial Treatment</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Scalp Massage</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-amber-500 mr-3"></i>
                        <span>Complimentary Drink</span>
                    </li>
                </ul>
                <a href="#contact" class="btn-secondary w-full block text-center">Choose Plan</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-12 sm:py-14 bg-slate-800">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Client <span class="gradient-text">Testimonials</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 text-lg mt-4 max-w-2xl mx-auto">
                What our satisfied clients say about us
            </p>
        </div>
        
        <!-- Testimonials Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="testimonial-card animate-on-scroll" data-animate>
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">
                    "Best haircut I've ever had! The attention to detail and professionalism is unmatched. Highly recommend Eyoba!"
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-slate-900 font-bold">JD</span>
                    </div>
                    <div>
                        <h4 class="font-bold">John Davis</h4>
                        <p class="text-sm text-gray-400">Business Executive</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate-on-scroll" data-animate>
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">
                    "Amazing service! The stylists really know their craft. I always leave feeling confident and looking sharp."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-slate-900 font-bold">MS</span>
                    </div>
                    <div>
                        <h4 class="font-bold">Michael Smith</h4>
                        <p class="text-sm text-gray-400">Entrepreneur</p>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card animate-on-scroll" data-animate>
                <div class="flex items-center mb-4">
                    <div class="flex text-amber-500">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6 italic">
                    "Premium quality at its finest. The atmosphere is great and the results are always perfect. Worth every penny!"
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-full flex items-center justify-center mr-4">
                        <span class="text-slate-900 font-bold">RJ</span>
                    </div>
                    <div>
                        <h4 class="font-bold">Robert Johnson</h4>
                        <p class="text-sm text-gray-400">Creative Director</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-12 sm:py-14 bg-slate-900">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Get In <span class="gradient-text">Touch</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 text-lg mt-4 max-w-2xl mx-auto">
                Book your appointment today and experience the difference
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            <!-- Contact/Booking Form -->
            <div class="glass-effect rounded-3xl p-8 animate-on-scroll" data-animate>
                <h3 class="text-2xl font-bold mb-6">Book Your Appointment</h3>
                <form id="contact-form" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold mb-2">Full Name *</label>
                            <input type="text" id="name" name="name" 
                                   class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                   placeholder="Your Name" required>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold mb-2">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" 
                                   class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                   placeholder="+1 (555) 000-0000" required>
                        </div>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-semibold mb-2">Email Address <span class="text-gray-500 text-xs">(Optional)</span></label>
                        <input type="email" id="email" name="email" 
                               class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                               placeholder="your@email.com">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="booking_date" class="block text-sm font-semibold mb-2">Preferred Date *</label>
                            <input type="date" id="booking_date" name="booking_date" 
                                   class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                   required>
                        </div>
                        <div>
                            <label for="booking_time" class="block text-sm font-semibold mb-2">Preferred Time *</label>
                            <select id="booking_time" name="booking_time" 
                                    class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                    required>
                                <option value="">Select Time</option>
                                <option value="9:00 AM">9:00 AM</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="1:00 PM">1:00 PM</option>
                                <option value="2:00 PM">2:00 PM</option>
                                <option value="3:00 PM">3:00 PM</option>
                                <option value="4:00 PM">4:00 PM</option>
                                <option value="5:00 PM">5:00 PM</option>
                                <option value="6:00 PM">6:00 PM</option>
                                <option value="7:00 PM">7:00 PM</option>
                                <option value="8:00 PM">8:00 PM</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label for="style_service" class="block text-sm font-semibold mb-2">Select Service *</label>
                        <select id="style_service" name="style_service" 
                                class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                required>
                            <option value="">Choose a Service</option>
                            <option value="Premium Haircut">Premium Haircut</option>
                            <option value="Beard Grooming">Beard Grooming</option>
                            <option value="Hair Styling">Hair Styling</option>
                            <option value="Hair Coloring">Hair Coloring</option>
                            <option value="Royal Shave">Royal Shave</option>
                            <option value="Facial Treatment">Facial Treatment</option>
                            <option value="Basic Package ($35)">Basic Package ($35)</option>
                            <option value="Premium Package ($65)">Premium Package ($65)</option>
                            <option value="Luxury Package ($95)">Luxury Package ($95)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-semibold mb-2">Additional Notes</label>
                        <textarea id="message" name="message" rows="4" 
                                  class="w-full px-4 py-3 bg-slate-800 border border-gray-700 rounded-lg focus:outline-none focus:border-amber-500 transition-colors"
                                  placeholder="Any special requests or preferences..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary w-full">
                        <i class="fas fa-calendar-check mr-2"></i>Book Appointment
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="space-y-8 animate-on-scroll" data-animate>
                <div class="glass-effect rounded-3xl p-8">
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-slate-900 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Visit Us</h4>
                            <p class="text-gray-400">123 Style Street<br>Fashion District, City<br>State, ZIP 12345</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-effect rounded-3xl p-8">
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-slate-900 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Call Us</h4>
                            <p class="text-gray-400">Phone: +1 (555) 123-4567<br>Fax: +1 (555) 123-4568</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-effect rounded-3xl p-8">
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-yellow-400 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-slate-900 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Opening Hours</h4>
                            <p class="text-gray-400">
                                Mon - Fri: 9:00 AM - 8:00 PM<br>
                                Saturday: 9:00 AM - 6:00 PM<br>
                                Sunday: 10:00 AM - 4:00 PM
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
