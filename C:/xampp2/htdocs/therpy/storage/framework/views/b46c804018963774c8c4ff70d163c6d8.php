<?php $__env->startSection('title', $blog->title . ' - Asra Circle'); ?>
<?php $__env->startSection('meta_description', $blog->headline ?? $blog->excerpt); ?>

<?php $__env->startSection('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css">
<style>
/* ═══════════════════════════════════════════════
   PREMIUM BLOG DETAIL PAGE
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
    --shadow: 0 8px 24px rgba(0,0,0,0.06);
    --shadow-lg: 0 16px 48px rgba(0,0,0,0.08);
}

/* Breadcrumb */
.breadcrumb-premium {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}

.breadcrumb-premium a {
    color: var(--forest);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.breadcrumb-premium a:hover {
    color: var(--forest-dark);
    transform: translateX(-2px);
}

.breadcrumb-premium .sep {
    color: var(--text-muted);
    font-size: 10px;
}

.breadcrumb-premium .current {
    color: var(--text-secondary);
    font-weight: 500;
}

/* Category Badge */
.cat-badge-detail {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 30px;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Title */
.blog-detail-title {
    font-size: 42px;
    font-weight: 800;
    color: var(--forest-dark);
    line-height: 1.2;
    margin-bottom: 16px;
    letter-spacing: -1px;
}

/* Headline */
.blog-detail-headline {
    font-size: 19px;
    color: var(--stone);
    line-height: 1.7;
    margin-bottom: 32px;
    font-weight: 400;
}

/* Author Bar */
.author-bar {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 36px;
    padding-bottom: 28px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
}

.author-avatar-detail {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--forest) 0%, var(--forest-light) 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(45, 106, 79, 0.2);
}

.author-info-detail {
    flex: 1;
}

.author-name-detail {
    font-weight: 700;
    font-size: 15px;
    color: var(--text-primary);
}

.author-date {
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 2px;
}

.blog-stats {
    display: flex;
    gap: 20px;
    margin-left: auto;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-secondary);
    font-weight: 500;
    background: var(--sage-light);
    padding: 8px 16px;
    border-radius: 20px;
}

.stat-item i {
    color: var(--forest);
}

/* Featured Image */
.featured-image-wrap {
    border-radius: var(--radius);
    overflow: hidden;
    margin-bottom: 48px;
    box-shadow: var(--shadow-lg);
    position: relative;
}

.featured-image-wrap::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100px;
    background: linear-gradient(180deg, transparent, rgba(0,0,0,0.05));
    pointer-events: none;
}

.featured-image-wrap img {
    width: 100%;
    height: auto;
    display: block;
}

/* Blog Content */
.blog-content-premium {
    font-size: 17px;
    line-height: 1.85;
    color: var(--text-primary);
}

.blog-content-premium h2 {
    font-size: 28px;
    font-weight: 800;
    color: var(--forest-dark);
    margin: 48px 0 20px;
    letter-spacing: -0.5px;
    position: relative;
    padding-bottom: 12px;
}

.blog-content-premium h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--forest), var(--accent));
    border-radius: 2px;
}

.blog-content-premium h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--forest-dark);
    margin: 36px 0 16px;
    letter-spacing: -0.3px;
}

.blog-content-premium h4 {
    font-size: 19px;
    font-weight: 700;
    color: var(--forest);
    margin: 28px 0 12px;
}

.blog-content-premium p {
    margin-bottom: 20px;
    color: var(--text-secondary);
}

.blog-content-premium ul,
.blog-content-premium ol {
    margin-bottom: 20px;
    padding-left: 28px;
}

.blog-content-premium li {
    margin-bottom: 10px;
    color: var(--text-secondary);
    position: relative;
}

.blog-content-premium ul li::marker {
    color: var(--forest);
    font-size: 1.2em;
}

.blog-content-premium img {
    max-width: 100%;
    border-radius: var(--radius-sm);
    margin: 28px 0;
    box-shadow: var(--shadow);
}

.blog-content-premium blockquote {
    border-left: 4px solid var(--forest);
    padding: 20px 28px;
    margin: 28px 0;
    background: linear-gradient(135deg, var(--sage-light) 0%, #fff 100%);
    border-radius: 0 var(--radius-xs) var(--radius-xs) 0;
    color: var(--stone);
    font-style: italic;
    font-size: 18px;
    line-height: 1.7;
}

.blog-content-premium blockquote p {
    margin: 0;
    color: var(--forest-dark);
}

.blog-content-premium a {
    color: var(--forest);
    text-decoration: none;
    font-weight: 600;
    border-bottom: 2px solid var(--sage);
    transition: all 0.2s ease;
}

.blog-content-premium a:hover {
    border-bottom-color: var(--forest);
}

.blog-content-premium table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 28px 0;
    border-radius: var(--radius-xs);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.blog-content-premium th {
    background: linear-gradient(135deg, var(--forest) 0%, var(--forest-light) 100%);
    color: #fff;
    padding: 14px 18px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
}

.blog-content-premium td {
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
    color: var(--text-secondary);
}

.blog-content-premium tr:last-child td {
    border-bottom: none;
}

.blog-content-premium tr:nth-child(even) {
    background: var(--sage-light);
}

.blog-content-premium pre {
    background: var(--charcoal);
    color: #fff;
    padding: 20px;
    border-radius: var(--radius-xs);
    overflow-x: auto;
    font-size: 14px;
    margin: 24px 0;
}

.blog-content-premium code {
    background: var(--sage-light);
    color: var(--forest);
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.9em;
    font-weight: 600;
}

/* Back Button */
.back-section {
    margin-top: 60px;
    padding-top: 32px;
    border-top: 1px solid var(--border);
}

.btn-back-detail {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: linear-gradient(135deg, var(--sage-light) 0%, #fff 100%);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xs);
    color: var(--forest);
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-back-detail:hover {
    background: var(--forest);
    border-color: var(--forest);
    color: #fff;
    transform: translateX(-4px);
    box-shadow: 0 4px 16px rgba(45, 106, 79, 0.2);
}

/* Share Section */
.share-section {
    margin-top: 32px;
    padding: 24px;
    background: linear-gradient(135deg, var(--sage-light) 0%, #fff 100%);
    border-radius: var(--radius-sm);
    border: 1px solid rgba(45, 106, 79, 0.1);
}

.share-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--forest);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 12px;
}

.share-btns {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 1.5px solid var(--border);
    background: #fff;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.share-btn.twitter:hover { background: #1DA1F2; border-color: #1DA1F2; color: #fff; }
.share-btn.facebook:hover { background: #4267B2; border-color: #4267B2; color: #fff; }
.share-btn.linkedin:hover { background: #0077B5; border-color: #0077B5; color: #fff; }
.share-btn.copy:hover { background: var(--forest); border-color: var(--forest); color: #fff; }

/* Responsive */
@media (max-width: 768px) {
    .blog-detail-title { font-size: 28px; }
    .blog-detail-headline { font-size: 16px; }
    .author-bar { flex-direction: column; align-items: flex-start; }
    .blog-stats { margin-left: 0; margin-top: 12px; }
    .blog-content-premium { font-size: 16px; }
    .blog-content-premium h2 { font-size: 22px; }
    .blog-content-premium h3 { font-size: 19px; }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="pad" style="padding-top: 40px;">
    <div class="wrap" style="max-width: 800px;">

        
        <nav class="breadcrumb-premium">
            <a href="<?php echo e(route('home')); ?>"><i class="fas fa-home"></i> Home</a>
            <span class="sep"><i class="fas fa-chevron-right"></i></span>
            <a href="<?php echo e(route('resource')); ?>"><i class="fas fa-book-open"></i> Resources</a>
            <span class="sep"><i class="fas fa-chevron-right"></i></span>
            <span class="current"><?php echo e(Str::limit($blog->title, 35)); ?></span>
        </nav>

        
        <span class="cat-badge-detail" style="background: <?php echo e($blog->category->color); ?>;">
            <i class="fas fa-tag"></i> <?php echo e($blog->category->name); ?>

        </span>

        
        <h1 class="blog-detail-title"><?php echo e($blog->title); ?></h1>

        
        <?php if($blog->headline): ?>
        <p class="blog-detail-headline"><?php echo e($blog->headline); ?></p>
        <?php endif; ?>

        
        <div class="author-bar">
            <div class="author-avatar-detail">
                <?php echo e(substr($blog->author->name ?? 'A', 0, 1)); ?>

            </div>
            <div class="author-info-detail">
                <div class="author-name-detail"><?php echo e($blog->author->name ?? 'Asra Circle Team'); ?></div>
                <div class="author-date"><?php echo e($blog->created_at->format('F d, Y')); ?> · <?php echo e(ceil(str_word_count(strip_tags($blog->content)) / 200)); ?> min read</div>
            </div>
            <div class="blog-stats">
                <span class="stat-item">
                    <i class="far fa-eye"></i> <?php echo e(number_format($blog->views)); ?> views
                </span>
            </div>
        </div>

        
        <?php if($blog->featured_image): ?>
        <div class="featured-image-wrap">
            <img src="<?php echo e($blog->featured_image_url); ?>" alt="<?php echo e($blog->title); ?>">
        </div>
        <?php endif; ?>

        
        <article class="blog-content-premium">
            <?php echo $blog->content; ?>

        </article>

        
        <div class="share-section">
            <div class="share-label">Share this article</div>
            <div class="share-btns">
                <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(request()->url())); ?>&text=<?php echo e(urlencode($blog->title)); ?>" target="_blank" class="share-btn twitter" title="Share on Twitter">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(request()->url())); ?>" target="_blank" class="share-btn facebook" title="Share on Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo e(urlencode(request()->url())); ?>" target="_blank" class="share-btn linkedin" title="Share on LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <button class="share-btn copy" onclick="copyLink()" title="Copy Link">
                    <i class="fas fa-link"></i>
                </button>
            </div>
        </div>

        
        <div class="back-section">
            <a href="<?php echo e(route('resource')); ?>" class="btn-back-detail">
                <i class="fas fa-arrow-left"></i> Back to Resources
            </a>
        </div>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        const btn = document.querySelector('.share-btn.copy');
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.style.background = '#22c55e';
        btn.style.borderColor = '#22c55e';
        btn.style.color = '#fff';
        setTimeout(() => {
            btn.innerHTML = original;
            btn.style.background = '';
            btn.style.borderColor = '';
            btn.style.color = '';
        }, 2000);
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/homenew/ui/blog_detail.blade.php ENDPATH**/ ?>