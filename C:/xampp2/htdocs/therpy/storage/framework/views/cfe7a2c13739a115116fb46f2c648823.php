<?php $__env->startSection('title', 'Asra Circle - Resources'); ?>
<?php $__env->startSection('meta_description', 'A health challenge can change more than the body. Asra Circle connects you with trusted support professionals who help you through the emotional side of the journey.'); ?>

<?php $__env->startSection('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
/* ═══════════════════════════════════════════════
   PREMIUM FRONTEND RESOURCES PAGE
   ═══════════════════════════════════════════════ */

:root {
    --forest: #2D6A4F;
    --forest-light: #40916C;
    --forest-dark: #1B4332;
    --sage: #D8F3DC;
    --sage-light: #E8F5E9;
    --stone: #52796F;
    --charcoal: #1B4332;
    --cream: #FEFAE0;
    --accent: #D4A373;
    --accent-light: #E9C46A;
    --text-primary: #1E293B;
    --text-secondary: #64748B;
    --text-muted: #94A3B8;
    --border: #E2E8F0;
    --radius: 20px;
    --radius-sm: 16px;
    --radius-xs: 12px;
    --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
    --shadow: 0 8px 24px rgba(0,0,0,0.06);
    --shadow-lg: 0 16px 48px rgba(0,0,0,0.08);
}

/* Hero Section */
.resources-hero {
    padding: 80px 0 50px;
    position: relative;
    overflow: hidden;
}

.resources-hero::before {
    content: '';
    position: absolute;
    top: -200px;
    right: -100px;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(45, 106, 79, 0.06) 0%, transparent 70%);
    border-radius: 50%;
}

.resources-hero::after {
    content: '';
    position: absolute;
    bottom: -100px;
    left: -50px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(212, 163, 115, 0.08) 0%, transparent 70%);
    border-radius: 50%;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--sage) 0%, var(--sage-light) 100%);
    color: var(--forest);
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 24px;
    border: 1px solid rgba(45, 106, 79, 0.15);
}

.hero-title {
    font-size: 52px;
    font-weight: 800;
    color: var(--forest-dark);
    line-height: 1.15;
    margin-bottom: 18px;
    letter-spacing: -1.5px;
    position: relative;
}

.hero-title span {
    background: linear-gradient(135deg, var(--forest) 0%, var(--accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-desc {
    font-size: 18px;
    color: var(--stone);
    line-height: 1.7;
    max-width: 560px;
    margin-bottom: 40px;
}

/* Category Tabs */
.cat-tabs-wrapper {
    margin-bottom: 48px;
    position: relative;
}

.cat-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    padding: 6px;
    background: #fff;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
}

.cat-tab {
    padding: 10px 20px;
    border-radius: var(--radius-xs);
    border: none;
    background: transparent;
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.cat-tab:hover {
    background: var(--sage-light);
    color: var(--forest);
}

.cat-tab.active {
    background: linear-gradient(135deg, var(--forest) 0%, var(--forest-light) 100%);
    color: #fff;
    box-shadow: 0 4px 14px rgba(45, 106, 79, 0.25);
}

/* Blog Grid */
.blog-grid-premium {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

/* Blog Card */
.blog-card-premium {
    background: #fff;
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid var(--border);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    display: flex;
    flex-direction: column;
}

.blog-card-premium:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
    border-color: transparent;
}

.blog-card-premium::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--forest), var(--accent));
    transform: scaleX(0);
    transition: transform 0.4s ease;
    border-radius: 0 0 var(--radius) var(--radius);
}

.blog-card-premium:hover::after {
    transform: scaleX(1);
}

/* Image */
.blog-image-container {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.blog-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.blog-card-premium:hover .blog-image-container img {
    transform: scale(1.1);
}

.blog-image-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 30%, rgba(0,0,0,0.5) 100%);
}

/* Floating Badges */
.badge-float {
    position: absolute;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    backdrop-filter: blur(12px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.badge-category {
    bottom: 16px;
    left: 16px;
    color: #fff;
}

.badge-views {
    top: 16px;
    right: 16px;
    background: rgba(255,255,255,0.9);
    color: var(--text-primary);
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    text-transform: none;
    font-weight: 600;
}

/* Card Body */
.blog-card-body {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.blog-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 12px;
}

.blog-meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    color: var(--text-muted);
    font-weight: 500;
}

.blog-title {
    font-size: 19px;
    font-weight: 700;
    color: var(--forest-dark);
    line-height: 1.35;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s ease;
}

.blog-card-premium:hover .blog-title {
    color: var(--forest);
}

.blog-headline {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.65;
    margin-bottom: 18px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}

/* Read More */
.read-more {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--forest);
    text-decoration: none;
    transition: all 0.3s ease;
}

.read-more i {
    transition: transform 0.3s ease;
}

.blog-card-premium:hover .read-more i {
    transform: translateX(4px);
}

.read-more::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--forest);
    transition: width 0.3s ease;
}

.blog-card-premium:hover .read-more::after {
    width: 100%;
}

/* Empty State */
.empty-state-premium {
    grid-column: 1 / -1;
    text-align: center;
    padding: 100px 20px;
    background: linear-gradient(135deg, #fff 0%, var(--sage-light) 100%);
    border-radius: var(--radius);
    border: 2px dashed var(--border);
}

.empty-icon-wrap {
    width: 100px;
    height: 100px;
    border-radius: 28px;
    background: linear-gradient(135deg, var(--forest) 0%, var(--forest-light) 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    margin-bottom: 24px;
    box-shadow: 0 12px 36px rgba(45, 106, 79, 0.2);
    animation: floatHero 4s ease-in-out infinite;
}

@keyframes floatHero {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-12px) rotate(2deg); }
}

.empty-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--forest-dark);
    margin-bottom: 8px;
}

.empty-desc {
    color: var(--stone);
    font-size: 16px;
}

/* Urgent Help Section */
.urgent-section {
    padding: 80px 0;
    position: relative;
}

.urgent-card {
    background: linear-gradient(135deg, #fff 0%, #fef3c7 100%);
    border-radius: var(--radius);
    padding: 48px;
    border: 1px solid rgba(244, 162, 97, 0.2);
    position: relative;
    overflow: hidden;
}

.urgent-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(244, 162, 97, 0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.urgent-title {
    font-size: 32px;
    font-weight: 800;
    color: var(--forest-dark);
    margin-bottom: 12px;
    position: relative;
}

.urgent-desc {
    font-size: 16px;
    color: var(--stone);
    margin-bottom: 32px;
    max-width: 500px;
    position: relative;
}

.alert-premium {
    background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
    border: 1px solid rgba(224, 122, 95, 0.2);
    border-radius: var(--radius-sm);
    padding: 20px 24px;
    display: flex;
    gap: 16px;
    align-items: flex-start;
    margin-bottom: 32px;
    position: relative;
}

.alert-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: var(--danger);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.alert-content h4 {
    font-size: 15px;
    font-weight: 700;
    color: var(--danger);
    margin-bottom: 4px;
}

.alert-content p {
    font-size: 13px;
    color: var(--text-secondary);
    margin: 0;
}

.help-row-premium {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    background: #fff;
    border-radius: var(--radius-xs);
    border: 1px solid var(--border);
    margin-bottom: 12px;
    transition: all 0.3s ease;
    position: relative;
}

.help-row-premium:hover {
    transform: translateX(4px);
    box-shadow: var(--shadow);
    border-color: var(--accent);
}

.help-row-premium b {
    font-size: 15px;
    color: var(--text-primary);
    display: block;
    margin-bottom: 2px;
}

.help-row-premium p {
    font-size: 13px;
    color: var(--text-muted);
    margin: 0;
}

.btn-help {
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.btn-help-primary {
    background: linear-gradient(135deg, var(--danger) 0%, #D9534F 100%);
    /* color: #fff; */
    box-shadow: 0 4px 12px rgba(224, 122, 95, 0.25);
}

.btn-help-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(224, 122, 95, 0.35);
    /* color: #fff; */
}

.btn-help-ghost {
    background: #fff;
    color: var(--forest);
    border: 1.5px solid var(--forest);
}

.btn-help-ghost:hover {
    background: var(--forest);
    color: #fff;
}

.cta-card {
    background: linear-gradient(135deg, var(--sage) 0%, var(--sage-light) 100%);
    border-radius: var(--radius-sm);
    padding: 32px;
    text-align: center;
    margin-top: 24px;
    border: 1px solid rgba(45, 106, 79, 0.1);
}

.cta-card p {
    color: var(--stone);
    font-size: 15px;
    margin-bottom: 16px;
}

.btn-cta {
    background: linear-gradient(135deg, var(--forest) 0%, var(--forest-light) 100%);
    color: #fff;
    border: none;
    padding: 14px 32px;
    border-radius: var(--radius-xs);
    font-weight: 700;
    font-size: 15px;
    transition: all 0.3s ease; 
    box-shadow: 0 4px 16px rgba(45, 106, 79, 0.25);
}

.btn-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(45, 106, 79, 0.35);
    color: #fff;
}

/* Responsive */
@media (max-width: 768px) {
    .resources-hero { padding: 50px 0 30px; }
    .hero-title { font-size: 34px; }
    .hero-desc { font-size: 16px; }
    .blog-grid-premium { grid-template-columns: 1fr; gap: 20px; }
    .urgent-card { padding: 28px; }
    .urgent-title { font-size: 24px; }
    .help-row-premium { flex-direction: column; align-items: flex-start; gap: 12px; }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>



<!-- <section class="resources-hero">
    <div class="wrap" style="max-width: 1200px;">
        <div class="hero-badge">
            <i class="fas fa-sparkles"></i> Curated Resources
        </div>
        <h1 class="hero-title">
            Support, guidance<br>& <span>practical insights.</span>
        </h1>
        <p class="hero-desc">
            Gentle reads to help you through the emotional side of a health journey — for patients, caregivers and families.
        </p>
    </div>
</section> -->


<section class="pad" style="padding-top: 0;">
    <div class="wrap" style="max-width: 1200px;">

        
        <div class="cat-tabs-wrapper">
            <div class="cat-tabs">
                <button class="cat-tab active" data-cat="all" onclick="filterBlogs('all', this)">
                    <i class="fas fa-th-large me-1"></i> All Topics
                </button>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="cat-tab" data-cat="<?php echo e($cat->slug); ?>" onclick="filterBlogs('<?php echo e($cat->slug); ?>', this)">
                    <?php echo e($cat->name); ?>

                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="blog-grid-premium" id="blogGrid">
            <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="blog-card-premium" data-category="<?php echo e($blog->category->slug); ?>" onclick="window.location.href='<?php echo e(route('blog.detail', $blog->slug)); ?>'">

                <div class="blog-image-container">
                    <img src="<?php echo e($blog->featured_image_url); ?>" alt="<?php echo e($blog->title); ?>" loading="lazy">
                    <div class="blog-image-overlay"></div>

                    <span class="badge-float badge-category" style="background: <?php echo e($blog->category->color); ?>;">
                        <?php echo e($blog->category->name); ?>

                    </span>

                    

                     <span class="badge-float badge-views">
                        <i class="far fa-eye"></i> <?php echo e(number_format($blog->views)); ?>

                    </span>  
                </div>

                <div class="blog-card-body">
                    <div class="blog-meta">
                        <span class="blog-meta-item">
                            <i class="far fa-calendar-alt"></i> <?php echo e($blog->created_at->format('M d, Y')); ?>

                        </span>
                        <span class="blog-meta-item">
                            <i class="far fa-clock"></i> <?php echo e(ceil(str_word_count(strip_tags($blog->content)) / 200)); ?> min read
                        </span>
                    </div>

                    <h3 class="blog-title"><?php echo e($blog->title); ?></h3>

                    <p class="blog-headline">
                        <?php echo e($blog->headline ? Str::limit($blog->headline, 120) : $blog->excerpt); ?>

                    </p>

                    <a href="<?php echo e(route('blog.detail', $blog->slug)); ?>" class="read-more">
                        Read Article <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="empty-state-premium">
                <div class="empty-icon-wrap">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3 class="empty-title">No articles yet</h3>
                <p class="empty-desc">Check back soon for helpful resources.</p>
            </div>

            <?php endif; ?>
        </div>
    </div>
</section>


<section class="urgent-section">
    <div class="wrap" style="max-width: 720px;">
        <div class="urgent-card">
            <span class="back" onclick="go('home')" style="display:inline-flex; align-items:center; gap:8px; color:var(--forest); font-weight:600; font-size:14px; margin-bottom:20px; cursor:pointer; transition:all 0.2s;">
                <i class="fas fa-arrow-left"></i> Home
            </span>

            <h1 class="urgent-title">Need urgent help?</h1>
            <p class="urgent-desc">
                Take a slow breath. If things feel overwhelming, support is available immediately below.
            </p>

            <div class="alert-premium">
                <div class="alert-icon">⚠️</div>
                <div class="alert-content">
                    <h4>If you or someone else may be at immediate risk of harm</h4>
                    <p>Please contact emergency services or a local crisis support service immediately. Asra Circle is not an emergency or crisis intervention service.</p>
                </div>
            </div>

            <h3 style="font-size:18px; font-weight:700; color:var(--forest-dark); margin-bottom:16px;">Emergency &amp; crisis support</h3>

            <div class="help-row-premium">
                <div>
                    <b>Emergency services</b>
                    <p>Immediate danger — police, fire, ambulance</p>
                </div>
                <a href="tel:112" class="btn-help btn-help-primary">Call 112 / 911</a>
            </div>

            <div class="help-row-premium">
                <div>
                    <b>Crisis &amp; suicide support</b>
                    <p>Free, confidential, 24/7 listening support</p>
                </div>
                <a href="<?php echo e(route('contact')); ?>" class="btn-help btn-help-ghost">Find your line</a>
            </div>

            <div class="help-row-premium">
                <div>
                    <b>Domestic &amp; safety support</b>
                    <p>Confidential help if you feel unsafe</p>
                </div>
                <a href="<?php echo e(route('contact')); ?>" class="btn-help btn-help-ghost">Get help</a>
            </div>

            <div class="cta-card">
                <p>When you're ready, a support professional can walk with you through what's ahead.</p>
                <a href="<?php echo e(route('contact')); ?>" class="btn-cta" onclick="go('find')">
                    <i class="fas fa-heart me-2"></i> Find ongoing support
                </a>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function filterBlogs(category, btn) {
    // Update active tab
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Filter cards with animation
    const cards = document.querySelectorAll('.blog-card-premium');
    let visibleCount = 0;

    cards.forEach((card, index) => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = '';
            // Staggered fade in
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, visibleCount * 80);
            visibleCount++;
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/homenew/ui/resources.blade.php ENDPATH**/ ?>