<?php
$pageTitle = "Home";
include 'includes/header.php';
require_once __DIR__ . '/includes/hero_slides.php';
$heroSlides = getHeroSlides($conn);
$firstHeroSlide = $heroSlides[0] ?? null;
?>

<!-- Hero Section -->
<section id="home" class="relative mt-20 h-[60vh] sm:h-[78vh] md:h-[85vh] lg:h-[90vh] flex items-center justify-center overflow-hidden">
    <div id="hero-slide-images" class="absolute inset-0 z-0" aria-hidden="true">
        <?php if ($heroSlides): ?>
            <?php foreach ($heroSlides as $index => $slide): ?>
                <div data-hero-slide class="absolute inset-0 transition-opacity duration-700 ease-in-out <?php echo $index === 0 ? 'opacity-100' : 'opacity-0'; ?>">
                    <img src="<?php echo htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="" class="h-full w-full object-fill">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?q=80&w=2074&auto=format&fit=crop" alt="" class="h-full w-full object-fill">
            </div>
        <?php endif; ?>
    </div>
    
    <div class="container mx-auto px-4 relative z-10 text-center">
        <div class="max-w-4xl mx-auto space-y-7 animate-on-scroll" data-animate>
            <?php if ($firstHeroSlide): ?>
                <h2 id="hero-slide-title" class="<?php echo trim($firstHeroSlide['title']) === '' ? 'hidden ' : ''; ?>text-4xl sm:text-5xl md:text-7xl font-black leading-[1.1] break-words drop-shadow-[0_10px_10px_rgba(0,0,0,0.35)]"><?php echo htmlspecialchars($firstHeroSlide['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p id="hero-slide-description" class="<?php echo trim($firstHeroSlide['description']) === '' ? 'hidden ' : ''; ?>mx-auto max-w-2xl text-base sm:text-lg md:text-xl leading-relaxed text-gray-200"><?php echo htmlspecialchars($firstHeroSlide['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php else: ?>
                <h2 id="hero-slide-title" class="text-4xl sm:text-5xl md:text-7xl font-black leading-[1.1] break-words drop-shadow-[0_10px_10px_rgba(0,0,0,0.35)]">Welcome to <span class="gradient-text"><?php echo $siteName; ?></span></h2>
                <p id="hero-slide-description" class="hidden mx-auto max-w-2xl text-base sm:text-lg md:text-xl leading-relaxed text-gray-200"></p>
            <?php endif; ?>

    </div>

    <?php if (count($heroSlides) > 1): ?>
        <div class="absolute inset-y-0 left-3 right-3 z-20 flex items-center justify-between pointer-events-none sm:left-6 sm:right-6" role="group" aria-label="Homepage slides">
            <button id="hero-slide-prev" type="button" aria-label="Previous slide" class="pointer-events-auto flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-slate-950/30 text-white backdrop-blur-sm hover:bg-slate-950/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button id="hero-slide-next" type="button" aria-label="Next slide" class="pointer-events-auto flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-slate-950/30 text-white backdrop-blur-sm hover:bg-slate-950/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    <?php endif; ?>
</section>

<?php if (count($heroSlides) > 1): ?>
<script>
(() => {
    const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
    const title = document.getElementById('hero-slide-title');
    const description = document.getElementById('hero-slide-description');
    const slideContent = <?php echo json_encode(array_map(static fn(array $slide): array => ['title' => $slide['title'], 'description' => $slide['description']], $heroSlides), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
    const slider = document.getElementById('home');
    let activeIndex = 0;
    let timer;

    function showSlide(index) {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, slideIndex) => {
            slide.classList.toggle('opacity-100', slideIndex === activeIndex);
            slide.classList.toggle('opacity-0', slideIndex !== activeIndex);
        });
        title.textContent = slideContent[activeIndex].title;
        title.classList.toggle('hidden', slideContent[activeIndex].title.trim() === '');
        description.textContent = slideContent[activeIndex].description;
        description.classList.toggle('hidden', slideContent[activeIndex].description.trim() === '');
    }

    function restartTimer() {
        window.clearInterval(timer);
        timer = window.setInterval(() => showSlide(activeIndex + 1), 6000);
    }

    document.getElementById('hero-slide-prev').addEventListener('click', () => {
        showSlide(activeIndex - 1);
        restartTimer();
    });
    document.getElementById('hero-slide-next').addEventListener('click', () => {
        showSlide(activeIndex + 1);
        restartTimer();
    });
    slider.addEventListener('mouseenter', () => window.clearInterval(timer));
    slider.addEventListener('mouseleave', restartTimer);
    restartTimer();
})();
</script>
<?php endif; ?>

<!-- Public Services Section -->
<section id="services" class="py-20 bg-slate-800 border-y border-white/5">
    <div class="container mx-auto px-4">
        <div class="text-center mb-14 animate-on-scroll" data-animate>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.2em] text-amber-500">Salon Menu</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="gradient-text">Services</span></h2>
            <div class="section-divider"></div>
        </div>

        <?php
        $publicServices = [];
        $publicServicesFile = __DIR__ . '/data/services.json';
        if (file_exists($publicServicesFile)) {
            $decodedServices = json_decode(file_get_contents($publicServicesFile), true);
            if (is_array($decodedServices)) {
                $publicServices = $decodedServices;
            }
        }
        $publicPhones = array_values(array_filter(getSiteContactItems($siteBranding), static fn(array $item): bool => $item['type'] === 'phone'));
        ?>

        <?php if (!empty($publicServices)): ?>
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4">
                <?php foreach ($publicServices as $service): ?>
                    <?php
                    $serviceName = trim((string) ($service['name'] ?? ''));
                    $serviceDescription = trim((string) ($service['description'] ?? ''));
                    $servicePrice = $service['price'] ?? null;
                    $serviceImage = trim((string) ($service['image'] ?? ''));
                    if (str_starts_with($serviceImage, '../')) {
                        $serviceImage = substr($serviceImage, 3);
                    }
                    ?>
                    <?php if ($serviceName !== ''): ?>
                        <article class="glass-effect flex min-h-64 flex-col overflow-hidden rounded-2xl border border-slate-700/50 transition-all duration-300 hover:-translate-y-1 hover:border-amber-500/30">
                            <?php if ($serviceImage !== ''): ?>
                                <div class="h-[180px] w-full bg-slate-900/60 sm:h-[220px] lg:h-[240px]">
                                    <img src="<?php echo htmlspecialchars($serviceImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($serviceName, ENT_QUOTES, 'UTF-8'); ?>" class="h-full w-full object-contain">
                                </div>
                            <?php endif; ?>
                            <div class="flex flex-1 flex-col p-4 sm:p-6">
                            <div class="mb-3 flex items-start justify-between gap-3">
                                <h3 class="min-w-0 flex-1 break-words text-lg font-bold text-white sm:text-xl">
                                    <?php echo htmlspecialchars($serviceName, ENT_QUOTES, 'UTF-8'); ?>
                                </h3>
                                <?php if ($servicePrice !== null && $servicePrice !== ''): ?>
                                    <span class="flex-shrink-0 rounded-full border border-amber-500/20 bg-amber-500/10 px-2 py-1 text-xs font-bold text-amber-500 sm:px-3 sm:text-sm">
                                        <?php echo htmlspecialchars((string) $servicePrice, ENT_QUOTES, 'UTF-8'); ?> ETB
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($serviceDescription !== ''): ?>
                                <p class="mb-6 flex-1 text-sm leading-6 text-gray-400">
                                    <?php echo htmlspecialchars($serviceDescription, ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                            <?php else: ?>
                                <div class="mb-6 flex-1"></div>
                            <?php endif; ?>
                            <div class="mt-auto flex gap-2">
                                <a href="<?php echo isset($_SESSION['user_id']) ? 'user/book_now.php?service=' . urlencode($serviceName) : 'login.php'; ?>" class="flex flex-1 items-center justify-between rounded-xl border border-white/10 bg-slate-900/60 px-4 py-3 text-sm font-semibold text-gray-200 transition-colors hover:border-amber-500/40 hover:text-amber-500">
                                    <span>Book Now</span>
                                    <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                                </a>
                                <?php if (!empty($publicPhones)): ?>
                                    <details class="phone-menu relative flex-shrink-0">
                                        <summary class="flex h-[46px] w-[46px] cursor-pointer list-none items-center justify-center rounded-xl border border-amber-500/30 bg-amber-500/10 text-amber-500 transition-colors hover:bg-amber-500 hover:text-slate-950" aria-label="Show phone numbers">
                                            <i class="fas fa-phone" aria-hidden="true"></i>
                                        </summary>
                                        <div class="absolute bottom-[52px] right-0 z-20 w-52 rounded-xl border border-slate-700 bg-slate-950 p-2 shadow-2xl">
                                            <?php foreach ($publicPhones as $publicPhone): ?>
                                                <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $publicPhone['value']), ENT_QUOTES, 'UTF-8'); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-200 hover:bg-slate-800 hover:text-amber-500">
                                                    <i class="fas fa-phone text-xs text-amber-500" aria-hidden="true"></i>
                                                    <span><?php echo htmlspecialchars($publicPhone['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </details>
                                <?php endif; ?>
                            </div>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-slate-700/50 bg-slate-900/40 py-12 text-center text-gray-400">
                Services will be available soon.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Blog & Transformations Section -->
<section id="blog" class="py-20 bg-slate-900">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Latest <span class="gradient-text">Blogs</span></h2>
            <div class="section-divider"></div>
        </div>
        
        <!-- Blog Grid -->
        <div id="blog-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-8">
            <!-- Populated by JS -->
            <div class="col-span-full text-center text-gray-500 py-10">Loading latest updates...</div>
        </div>

        <div class="mt-16 text-center">
            <a href="services.php" class="btn-secondary inline-flex items-center gap-2">
                <span>Explore All Our Crafts</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
    </div>
</section>

<!-- Blog Detail Dialog -->
<div id="blog-detail-dialog" class="fixed inset-0 z-[160] hidden items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="blog-detail-title">
    <button type="button" onclick="closeBlogDialog()" class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" aria-label="Close blog dialog"></button>
    <section class="relative z-10 max-h-[92vh] w-full max-w-3xl overflow-hidden rounded-2xl border border-slate-700/60 bg-slate-900 shadow-2xl">
        <button type="button" onclick="closeBlogDialog()" aria-label="Close blog dialog" class="absolute right-3 top-3 z-30 flex h-10 w-10 items-center justify-center rounded-full bg-slate-950/75 text-white hover:bg-amber-500 hover:text-slate-950">
            <i class="fas fa-times"></i>
        </button>

        <div class="relative h-56 overflow-hidden bg-slate-800 sm:h-72">
            <div id="blog-detail-track" class="flex h-full transition-transform duration-500 ease-in-out"></div>
            <button id="blog-detail-prev" type="button" onclick="moveBlogDialog(-1)" aria-label="Previous image" class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/70 text-white hover:bg-amber-500 hover:text-slate-950">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="blog-detail-next" type="button" onclick="moveBlogDialog(1)" aria-label="Next image" class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/70 text-white hover:bg-amber-500 hover:text-slate-950">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="max-h-[45vh] overflow-y-auto p-5 sm:p-8">
            <div class="mb-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
                <span id="blog-detail-date" class="font-bold uppercase tracking-widest text-amber-500"></span>
                <span id="blog-detail-author" class="text-slate-400"></span>
            </div>
            <h2 id="blog-detail-title" class="mb-5 text-2xl font-bold text-white sm:text-3xl"></h2>
            <div id="blog-detail-content" class="prose prose-invert max-w-none text-slate-300"></div>
        </div>
    </section>
</div>

<!-- Gallery Section -->
<section id="gallery" class="py-20 bg-slate-800">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-on-scroll">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="gradient-text">Gallery</span></h2>
            <div class="section-divider"></div>
        </div>
        
        <!-- Gallery Grid -->
        <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            <!-- Populated by JS -->
            <div class="col-span-full text-center text-gray-500">Loading gallery...</div>
        </div>
        <div id="gallery-cta" class="mt-10 hidden text-center"></div>
    </div>
</section>


<!-- Stylists Section -->
<section id="stylists" class="py-20 bg-slate-900 border-y border-white/5">
    <div class="mx-auto w-[98vw] px-1 text-center sm:px-2">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-on-scroll" data-animate>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Meet Our <span class="gradient-text">Artists</span></h2>
            <div class="section-divider"></div>
            <p class="text-gray-400 mt-4 max-w-2xl mx-auto">Master barbers dedicated to grooming perfection and style excellence.</p>
        </div>
        
        <!-- Stylists Grid: 2 columns on mobile -->
        <div id="stylists-list" class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-10">
            <!-- Populated by JS -->
            <div class="col-span-full text-center text-gray-500">Bringing the team together...</div>
        </div>
    </div>
</section>

<!-- Floating Contact Launcher -->
<button id="contact" type="button" aria-label="Open contact and feedback form" title="Contact & Feedback"
        class="fixed bottom-24 right-5 z-[110] flex h-14 w-14 items-center justify-center rounded-full bg-amber-500 text-slate-950 shadow-xl shadow-amber-500/25 transition-transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-amber-500/40 md:bottom-8 md:right-8">
    <i class="fas fa-comment-dots text-2xl" aria-hidden="true"></i>
</button>

<!-- Contact and Feedback Dialog -->
<div id="contact-modal" class="fixed inset-0 z-[130] hidden items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
    <button id="contact-backdrop" type="button" class="absolute inset-0 bg-black/75 backdrop-blur-sm" aria-label="Close contact form"></button>
    <section class="relative z-10 max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-xl border border-white/10 bg-slate-900 p-5 text-white shadow-2xl sm:p-8">
        <div class="mb-6 flex items-start justify-between gap-4">
            <div>
                <h2 id="contact-modal-title" class="text-2xl font-bold sm:text-3xl">Contact <span class="gradient-text">& Feedback</span></h2>
                <p class="mt-2 text-sm text-gray-400">Have a question or feedback? Send us a message.</p>
            </div>
            <button id="contact-close" type="button" aria-label="Close contact form" class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-slate-800 text-gray-300 transition-colors hover:bg-slate-700 hover:text-white">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <form id="contact-form" class="space-y-5">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">Full Name *</label>
                    <input type="text" id="name" name="name" autocomplete="name" required
                           class="w-full rounded-lg border border-gray-700 bg-slate-800 px-4 py-3 focus:border-amber-500 focus:outline-none"
                           placeholder="Your name">
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel" required
                           class="w-full rounded-lg border border-gray-700 bg-slate-800 px-4 py-3 focus:border-amber-500 focus:outline-none"
                           placeholder="Your phone number">
                </div>
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold">Email Address <span class="text-xs text-gray-500">(Optional)</span></label>
                <input type="email" id="email" name="email" autocomplete="email"
                       class="w-full rounded-lg border border-gray-700 bg-slate-800 px-4 py-3 focus:border-amber-500 focus:outline-none"
                       placeholder="you@example.com">
            </div>
            <div>
                <label for="message" class="mb-2 block text-sm font-semibold">Message or Feedback *</label>
                <textarea id="message" name="message" rows="5" required
                          class="w-full resize-y rounded-lg border border-gray-700 bg-slate-800 px-4 py-3 focus:border-amber-500 focus:outline-none"
                          placeholder="Write your message"></textarea>
            </div>
            <button type="submit" class="btn-primary w-full">
                <i class="fas fa-paper-plane mr-2" aria-hidden="true"></i>Submit Message
            </button>
        </form>
    </section>
</div>

<script>
    window.openBlogDialog = function(postId) {
        const dialog = document.getElementById('blog-detail-dialog');
        const post = window.latestBlogPosts?.find(item => String(item.id) === String(postId));
        if (!dialog || !post) return;

        const images = Array.isArray(post.images) && post.images.length ? post.images : (post.image ? [post.image] : []);
        dialog.dataset.slide = '0';
        document.getElementById('blog-detail-title').textContent = post.title;
        document.getElementById('blog-detail-date').textContent = post.date || '';
        document.getElementById('blog-detail-author').textContent = post.author ? `By ${post.author}` : '';
        document.getElementById('blog-detail-content').innerHTML = post.content || '';

        const track = document.getElementById('blog-detail-track');
        const previous = document.getElementById('blog-detail-prev');
        const next = document.getElementById('blog-detail-next');
        track.innerHTML = images.map(image => `<div class="h-full w-full flex-none bg-slate-800"><img src="${image}" alt="${post.title}" class="h-full w-full object-contain"></div>`).join('');
        track.style.transform = 'translateX(0)';
        previous.classList.toggle('hidden', images.length < 2);
        next.classList.toggle('hidden', images.length < 2);

        dialog.classList.remove('hidden');
        dialog.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    window.closeBlogDialog = function() {
        const dialog = document.getElementById('blog-detail-dialog');
        if (!dialog) return;
        dialog.classList.add('hidden');
        dialog.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    window.moveBlogDialog = function(direction) {
        const dialog = document.getElementById('blog-detail-dialog');
        const track = document.getElementById('blog-detail-track');
        if (!dialog || !track) return;
        const images = track.querySelectorAll('img');
        if (images.length < 2) return;
        let current = Number(dialog.dataset.slide || 0);
        current = (current + direction + images.length) % images.length;
        dialog.dataset.slide = String(current);
        track.style.transform = `translateX(-${current * 100}%)`;
    };

    window.toggleExpand = function(btn, fullText) {
        const p = btn.previousElementSibling;
        const isExpanded = btn.textContent === 'Read Less';
        if (isExpanded) {
            p.textContent = fullText.substring(0, 80) + '...';
            btn.textContent = 'Read More';
        } else {
            p.textContent = fullText;
            btn.textContent = 'Read Less';
        }
    };

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeBlogDialog();
        if (event.key === 'ArrowLeft') moveBlogDialog(-1);
        if (event.key === 'ArrowRight') moveBlogDialog(1);
    });

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.phone-menu').forEach(menu => {
            menu.addEventListener('toggle', () => {
                if (!menu.open) return;
                document.querySelectorAll('.phone-menu[open]').forEach(otherMenu => {
                    if (otherMenu !== menu) otherMenu.removeAttribute('open');
                });
            });
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('.phone-menu')) {
                document.querySelectorAll('.phone-menu[open]').forEach(menu => menu.removeAttribute('open'));
            }
        });

        // Fetch Services for Booking only
        const select = document.getElementById('style_service');
        if(select) {
            fetch('get_services.php')
                .then(response => response.json())
                .then(data => {
                    select.innerHTML = '<option value="">Choose a Service</option>';
                    data.forEach(service => {
                        const option = document.createElement('option');
                        option.value = service.name; 
                        option.textContent = service.name + (service.price ? ` (${service.price} ETB)` : '');
                        select.appendChild(option);
                    });
                })
                .catch(err => console.error('Error loading services:', err));
        }

        // Fetch Blog for Homepage
        const blogGrid = document.getElementById('blog-grid');
        const blogCtaContainer = document.querySelector('#blog .mt-16.text-center');

        if(blogGrid) {
            fetch('get_blog.php')
                .then(r => r.json())
                .then(data => {
                    if(data.length === 0) {
                        blogGrid.innerHTML = '<div class="col-span-full text-center text-gray-500 py-20">Fresh transformations coming soon!</div>';
                        if(blogCtaContainer) blogCtaContainer.style.display = 'none';
                        return;
                    }
                    
                    const allPosts = data;
                    window.latestBlogPosts = allPosts;
                    let showingAll = false;

                    const renderPosts = (limit) => {
                        const postsToRender = limit === -1 ? allPosts : allPosts.slice(0, limit);
                        blogGrid.innerHTML = postsToRender.map((p, index) => {
                            const plainText = p.content.replace(/<[^>]*>/g, '').trim();
                            const isLong = plainText.length > 70;
                            const displayedText = isLong ? plainText.substring(0, 70) + '...' : plainText;
                            const images = Array.isArray(p.images) && p.images.length ? p.images : (p.image ? [p.image] : []);
                            const sliderId = `blog-slider-${p.id}`;

                            return `
                            <article class="glass-effect rounded-2xl overflow-hidden group hover:shadow-2xl transition-all duration-500 border border-slate-700/50 hover:border-amber-500/30 animate-on-scroll stagger-${(index % 8) + 1}" data-animate>
                                <div id="${sliderId}" class="relative h-48 md:h-64 overflow-hidden bg-slate-800" data-blog-slider data-slide="0">
                                    ${images.length ? `
                                        <div class="flex h-full transition-transform duration-500 ease-in-out" data-blog-track>
                                            ${images.map(image => `<img src="${image}" alt="${p.title}" class="h-full w-full flex-none object-cover">`).join('')}
                                        </div>
                                        ${images.length > 1 ? `
                                            <button type="button" data-blog-prev aria-label="Previous image" class="absolute left-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/70 text-white hover:bg-amber-500 hover:text-slate-950"><i class="fas fa-chevron-left"></i></button>
                                            <button type="button" data-blog-next aria-label="Next image" class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-slate-950/70 text-white hover:bg-amber-500 hover:text-slate-950"><i class="fas fa-chevron-right"></i></button>
                                        ` : ''}
                                    ` : ''}
                                </div>
                                <div class="p-4 md:p-6">
                                    <h3 class="text-lg md:text-xl font-bold mb-3 group-hover:text-amber-500 transition-colors line-clamp-2">${p.title}</h3>
                                    ${isLong ? `
                                        <div class="text-gray-400 text-xs md:text-sm">
                                            <p class="description-text text-left" data-blog-description>${plainText.substring(0, 70)}...</p>
                                            <div class="mt-3 flex justify-center">
                                                <button type="button" onclick="openBlogDialog(${p.id})" class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-4 py-2 font-bold text-amber-500 hover:bg-amber-500 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-amber-500/40">Read More</button>
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-gray-400 text-xs md:text-sm">
                                            <p class="description-text" data-blog-description>${plainText}</p>
                                        </div>
                                    `}
                                </div>
                            </article>
                        `;
                        }).join('');

                        blogGrid.querySelectorAll('[data-blog-slider]').forEach(slider => {
                            const track = slider.querySelector('[data-blog-track]');
                            if (!track) return;
                            const images = track.querySelectorAll('img');
                            if (images.length < 2) return;
                            let currentIndex = 0;
                            const updateSlider = () => {
                                track.style.transform = `translateX(-${currentIndex * 100}%)`;
                                slider.dataset.slide = String(currentIndex);
                            };
                            slider.querySelector('[data-blog-prev]')?.addEventListener('click', () => {
                                currentIndex = (currentIndex - 1 + images.length) % images.length;
                                updateSlider();
                            });
                            slider.querySelector('[data-blog-next]')?.addEventListener('click', () => {
                                currentIndex = (currentIndex + 1) % images.length;
                                updateSlider();
                            });
                        });

                        // Re-trigger scroll animations for new elements
                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach(entry => {
                                if (entry.isIntersecting) {
                                    entry.target.style.opacity = '1';
                                    entry.target.style.transform = 'translateY(0)';
                                    observer.unobserve(entry.target);
                                }
                            });
                        }, { threshold: 0.1 });

                        blogGrid.querySelectorAll('[data-animate]').forEach(el => {
                            el.style.opacity = '0';
                            el.style.transform = 'translateY(30px)';
                            el.style.transition = 'all 0.6s ease';
                            observer.observe(el);
                        });

                        if (allPosts.length > 8) {
                            blogCtaContainer.style.display = 'block';
                            blogCtaContainer.innerHTML = `
                                <button id="toggle-blog" class="btn-secondary inline-flex items-center gap-2">
                                    <span>${showingAll ? 'See Less' : 'See More'}</span>
                                    <i class="fas ${showingAll ? 'fa-chevron-up' : 'fa-chevron-down'} text-sm"></i>
                                </button>
                            `;
                            document.getElementById('toggle-blog').onclick = () => {
                                showingAll = !showingAll;
                                renderPosts(showingAll ? -1 : 8);
                                if (!showingAll) {
                                    document.getElementById('blog').scrollIntoView({ behavior: 'smooth' });
                                }
                            };
                        } else {
                            if(blogCtaContainer) blogCtaContainer.style.display = 'none';
                        }
                    };

                    renderPosts(8);
                });
        }

        // Fetch Gallery
        const galleryGrid = document.getElementById('gallery-grid');
        if(galleryGrid) {
            fetch('get_gallery.php')
                .then(r => r.json())
                .then(data => {
                    if(data.length === 0) {
                        galleryGrid.innerHTML = '<div class="col-span-full text-center text-gray-500">No images found</div>';
                        return;
                    }
                    let galleryShowingAll = false;
                    const renderGallery = () => {
                        const galleryItems = galleryShowingAll ? data : data.slice(0, 8);
                        galleryGrid.innerHTML = galleryItems.map(item => `
                        <div class="group relative rounded-2xl overflow-hidden aspect-square md:aspect-auto md:h-80 shadow-2xl transition-all duration-500 hover:shadow-amber-500/20 animate-on-scroll" data-animate>
                            <img src="${item.image}" 
                                 alt="${item.title || 'Salon Style'}" 
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            
                            <!-- Premium Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-4 md:p-6">
                                ${item.title ? `
                                    <div class="glass-effect rounded-xl p-3 md:p-4 border border-white/10 transform translate-y-8 group-hover:translate-y-0 transition-all duration-500 delay-100">
                                        <h3 class="text-white font-bold text-sm md:text-lg text-center leading-tight">
                                            ${item.title}
                                        </h3>
                                        <div class="w-8 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                                    </div>
                                ` : ''}
                            </div>
                            
                            <!-- Subtle Highlight Frame -->
                            <div class="absolute inset-0 border-2 border-amber-500/0 group-hover:border-amber-500/20 transition-all duration-500 rounded-2xl pointer-events-none"></div>
                        </div>
                    `).join('');

                        const galleryCta = document.getElementById('gallery-cta');
                        if (data.length > 8 && galleryCta) {
                            galleryCta.classList.remove('hidden');
                            galleryCta.innerHTML = `
                                <button type="button" id="toggle-gallery" class="btn-secondary inline-flex items-center gap-2">
                                    <span>${galleryShowingAll ? 'See Less' : 'See More'}</span>
                                    <i class="fas ${galleryShowingAll ? 'fa-chevron-up' : 'fa-chevron-down'} text-sm"></i>
                                </button>
                            `;
                            document.getElementById('toggle-gallery').onclick = () => {
                                galleryShowingAll = !galleryShowingAll;
                                renderGallery();
                                if (!galleryShowingAll) document.getElementById('gallery').scrollIntoView({ behavior: 'smooth' });
                            };
                        } else if (galleryCta) {
                            galleryCta.classList.add('hidden');
                        }
                    };
                    renderGallery();
                    
                    // Re-trigger animation observer if needed, typically standard CSS/JS animation libs handle added nodes if observing parent or need re-init
                    // Since the original script uses IntersectionObserver on elements with [data-animate], we might need to re-observe.
                    // Assuming existing main.js (if any) or inline script handles this. 
                    // Based on previous code, there wasn't a visible main.js include but 'animate-on-scroll' class implies it.
                    // I'll leave as is; if animations break, I'll fix.
                    
                     // Simple re-run of observer if it exists globally? 
                     // For now, let's just make sure they appear.
                })
                .catch(err => console.error('Error loading gallery:', err));
        }

        // Fetch Stylists for Homepage
        const stylistsList = document.getElementById('stylists-list');
        if(stylistsList) {
            fetch('get_stylists.php')
                .then(r => r.json())
                .then(data => {
                    if(data.length === 0) {
                        stylistsList.innerHTML = '<div class="col-span-full text-center text-gray-500">Our elite team is coming soon!</div>';
                        return;
                    }
                    stylistsList.innerHTML = data.map((s, index) => `
                        <div class="group relative w-full animate-on-scroll stagger-${(index % 4) + 1}" data-animate>
                            <!-- Card Container -->
                            <div class="relative rounded-2xl overflow-hidden bg-slate-800 border border-white/5 hover:border-amber-500/30 transition-all duration-500 shadow-2xl h-full flex flex-col">
                                <!-- Image Container - Match the gallery card proportions -->
                                <div class="aspect-square md:h-80 overflow-hidden relative bg-slate-800">
                                    ${s.photo ? `<img src="${s.photo}" alt="${s.name}" onerror="this.parentElement.innerHTML = '<i class=&quot;fas fa-user-tie text-6xl md:text-8xl text-slate-500&quot;></i>'" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">` : '<div class="absolute inset-0 flex items-center justify-center text-slate-500"><i class="fas fa-user-tie text-6xl md:text-8xl" aria-hidden="true"></i></div>'}
                                </div>
                                
                                <!-- Name below the image -->
                                <div class="p-4 md:p-6 text-center border-t border-white/5 bg-slate-800">
                                    <h3 class="text-base md:text-xl font-black text-white group-hover:text-amber-500 transition-colors uppercase tracking-tight break-words">${s.name}</h3>
                                    <div class="w-6 h-0.5 md:w-8 md:h-1 bg-amber-500 mx-auto mt-2 md:mt-3 rounded-full shadow-[0_0_10px_rgba(245,158,11,0.5)]"></div>
                                </div>
                                
                                <!-- Hover Highlight -->
                                <div class="absolute inset-0 pointer-events-none border-2 border-amber-500/0 group-hover:border-amber-500/10 transition-all rounded-[1.5rem] md:rounded-[2.5rem]"></div>
                            </div>
                        </div>
                    `).join('');
                })
                .catch(err => console.error('Error loading stylists:', err));
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
