<?php $__empty_1 = true; $__currentLoopData = $therapists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div class="therapist-card">
    <div class="left-section">
        <div class="t-photo">
            <?php if($t->profile_photo): ?>
                <img src="<?php echo e(asset('public/'.$t->profile_photo)); ?>" alt="<?php echo e($t->full_name); ?>">
            <?php else: ?>
                <div class="t-placeholder"><?php echo e(strtoupper(substr($t->first_name,0,1))); ?></div>
            <?php endif; ?>
        </div>
        <div class="photo-meta">
            <span>📈 <?php echo e($t->experience ?: '0'); ?> Years</span>
            <span>💰 <?php echo e($t->fee ? '₹'.$t->fee : 'Free'); ?></span>
        </div>
    </div>
    <div class="t-info">
        <h4><?php echo e($t->full_name); ?></h4>
        <p class="t-spec"><?php echo e($t->specialization ?: 'Support Professional'); ?></p>

        <?php
        $languages = json_decode($t->language, true);
        ?>

        <div class="t-meta">
            <span>🌐 <?php echo e(is_array($languages) ? implode(', ', $languages) : ($t->language ?: 'English')); ?></span>
        </div>

        <p class="t-bio"><?php echo e(Str::limit($t->bio, 100)); ?></p>

        <div class="t-actions">
            <a href="<?php echo e(route('therapist.profile', $t->id)); ?>" class="btn btn-soft btn-sm">View Profile</a>
            <a href="<?php echo e(route('booking.create', $t->user_id)); ?>" class="btn btn-primary btn-sm">Book Session</a>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="no-results">
    <h3>No professionals found</h3>
    <p>Try adjusting your filters or search terms.</p>
    <a href="javascript:void(0)" class="btn btn-ghost" onclick="resetAllFilters()">Clear all filters</a>
</div>
<?php endif; ?>

<?php if($therapists->hasPages()): ?>
<div class="ajax-pagination">
    <nav>
        <?php if($therapists->onFirstPage()): ?>
            <span class="disabled">← Previous</span>
        <?php else: ?>
            <a href="<?php echo e($therapists->previousPageUrl()); ?>" data-page="<?php echo e($therapists->currentPage() - 1); ?>">← Previous</a>
        <?php endif; ?>

        <?php $__currentLoopData = $therapists->getUrlRange(1, $therapists->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($page == $therapists->currentPage()): ?>
                <span class="active"><?php echo e($page); ?></span>
            <?php else: ?>
                <a href="<?php echo e($url); ?>" data-page="<?php echo e($page); ?>"><?php echo e($page); ?></a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($therapists->hasMorePages()): ?>
            <a href="<?php echo e($therapists->nextPageUrl()); ?>" data-page="<?php echo e($therapists->currentPage() + 1); ?>">Next →</a>
        <?php else: ?>
            <span class="disabled">Next →</span>
        <?php endif; ?>
    </nav>
</div>
<?php endif; ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/customer/partials/therapist_cards.blade.php ENDPATH**/ ?>