<?php $__env->startSection('title', 'Aasra Circle'); ?>
<?php $__env->startSection('meta_description', 'A health challenge can change more than the body. Aasra Circle connects you with trusted support professionals who help you through the emotional side of the journey.'); ?>

<?php $__env->startSection('content'); ?>


        <div class="wrap">
            <span class="eyebrow">For caregivers</span>
            <h1 style="font-size:clamp(32px,5.5vw,54px);max-width:760px">
                The people who care for everyone often care for themselves last.
            </h1>
            <p class="muted mt" style="font-size:18px;max-width:580px">
                Behind every patient is often someone carrying invisible weight. Caregiving can be deeply
                meaningful — but also exhausting, lonely, and overwhelming. You deserve support too.
            </p>
            <div class="cg-roles">
                <span class="chip" style="cursor: pointer;">A spouse</span>
                <span class="chip" style="cursor: pointer;">A parent</span>
                <span class="chip" style="cursor: pointer;">A child</span>
                <span class="chip" style="cursor: pointer;">A sibling</span>
                <span class="chip" style="cursor: pointer;">A friend</span>
            </div>
            <a class="btn btn-amber mt" href="<?php echo e(route('healthcare')); ?>">Explore Caregiver Support →</a>
        </div>
    </section>
    <section class="pad">
        <div class="wrap">
            <div class="init-card">
                <span class="ring r1"></span><span class="ring r2"></span>
                <span class="eyebrow" style="background:rgba(255,255,255,.2);color:#fff">Our caregiver initiative</span>
                <h2>Because support should not stop with the patient.</h2>
                <p>At Aasra Circle, caring for caregivers is part of our commitment to the community. Through our caregiver support initiative, eligible caregivers may access:</p>
                <div class="init-perks">
                    <div class="perk">💛 Specially priced support sessions</div>
                    <div class="perk">🤝 Caregiver support programs</div>
                    <div class="perk">📣 Community wellbeing campaigns</div>
                    <div class="perk">📚 Resources made for caregivers</div>
                </div>
                <a class="btn btn-ghost" onclick="go('contact')">See if you're eligible →</a>
            </div>
        </div>
    </section>
    <section class="pad why-exist">
        <div class="wrap">
            <div class="story">
                <div class="story-art" style="background:linear-gradient(150deg,var(--sand),var(--sage-soft))"></div>
                <div>
                    <h3>You can't pour from an empty cup.</h3>
                    <p class="muted">Caregiver burnout is real, and it's quiet. Aasra Circle gives you a confidential space to set down the weight for a while — with someone who understands the exhaustion, the guilt, and the love all tangled together.</p>
                    <a class="btn btn-primary mt" href="<?php echo e(route('healthcare')); ?>">Find caregiver support →</a>
                </div>
            </div>
        </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/homenew/ui/caregiver.blade.php ENDPATH**/ ?>