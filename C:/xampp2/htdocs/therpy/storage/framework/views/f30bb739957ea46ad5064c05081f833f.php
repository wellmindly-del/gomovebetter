

<?php $__env->startSection('title', 'Contact'); ?>

<?php $__env->startSection('content'); ?>


    <div class="ph-head">
        <div class="wrap">
            <h1>Get in touch</h1>
            <p>Whether you're a patient, a caregiver, a family member, or a healthcare professional — we're glad you're here.</p>
        </div>
    </div>
    <section class="pad">
        <div class="wrap">
            <div class="contact-grid">
               <div class="contact-card">
    <h3 style="font-size:24px;margin-bottom:18px">Send us a message</h3>  

    <form action="<?php echo e(route('contact.store')); ?>" method="POST" id="contactForm"> 
        <?php echo csrf_field(); ?>

        <div class="field">
            <label>Name <span style="color: red;">*</span></label>
            <input type="text" name="name" id="name" placeholder="Your name">
        </div>

        <div class="field">
            <label>Email <span style="color: red;">*</span></label>
            <input type="email" name="email" id="email" placeholder="you@email.com">
        </div>

        <div class="field">
            <label>I am a… <span style="color: red;">*</span></label>
            <select name="user_type" id="user_type">
                <option value="">Select</option>
                <option value="Patient or family member">Patient or family member</option>
                <option value="Caregiver">Caregiver</option>
                <option value="Healthcare professional (partnership)">Healthcare professional (partnership)</option>
                <option value="Support professional applicant">Support professional applicant</option>
            </select>
        </div>

        <div class="field">
            <label>Message <span style="color: red;">*</span></label>
            <textarea rows="4" name="message" id="message" placeholder="How can we help?"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-block submitBtn">
            Send message
        </button>
    </form>
</div>
                <div>
                    <div class="contact-card" style="margin-bottom:18px">
                        <h3 style="font-size:20px;margin-bottom:6px">💬 WhatsApp</h3>
                        <p class="muted">Quick questions? Message us any day, 8am–8pm.</p>
                    </div>
                    <div class="contact-card" style="margin-bottom:18px">
                        <h3 style="font-size:20px;margin-bottom:6px">✉️ Email</h3>
                        <p class="muted">hello@asracircle.com — we reply within a day.</p>
                    </div>
                    <div class="contact-card" style="background:var(--sage-tint)">
                        <h3 style="font-size:20px;margin-bottom:6px">🚨 Need support now?</h3>
                        <p class="muted" style="margin-bottom:14px">If you're in distress, you don't have to wait.</p>
                        <button class="btn btn-soft btn-sm" onclick="go('immediate')">Immediate support →</button>
                    </div>
                </div>
            </div> 
        </div>
    </section>
<script>
$(document).ready(function () {

    $(document).on('keyup change', '#contactForm input, #contactForm textarea, #contactForm select', function () {
        if ($(this).val().trim() !== '') {
            $(this).css('border', '');
        }
    });

    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }



});
</script>
<script>
// ═══════════════════════════════════════
// GLOBAL TOAST FUNCTION (scope ke bahar)
// ═══════════════════════════════════════
function showToast(message, type = 'success') {
    const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️'
    };
    
    const container = document.getElementById('toast-container');
    if (!container) {
        console.error('toast-container nahi mila!');
        alert(message); // fallback
        return;
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${icons[type] || 'ℹ️'}</div>
        <div class="toast-message">${message}</div>
        <div class="toast-close">&times;</div>
    `;

    container.appendChild(toast);

    const removeToast = () => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 300);
    };

    toast.querySelector('.toast-close').addEventListener('click', removeToast);
    setTimeout(removeToast, 5000);
}

// ═══════════════════════════════════════
// EMAIL VALIDATION
// ═══════════════════════════════════════
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

// ═══════════════════════════════════════
// FORM VALIDATION & SUBMIT
// ═══════════════════════════════════════
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    if (!form) return;

    // Red border hatao on input
    const fields = form.querySelectorAll('input, select, textarea');
    fields.forEach(field => {
        field.addEventListener('keyup', clearBorder);
        field.addEventListener('change', clearBorder);
    });

    function clearBorder() {
        if (this.value.trim() !== '') {
            this.style.border = '';
        }
    }

    // Form submit handler
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        let errors = [];
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const userType = document.getElementById('user_type').value;
        const message = document.getElementById('message').value.trim();

        // Reset all borders
        fields.forEach(f => f.style.border = '');

        if (!name) {
            errors.push("Name is required");
            document.getElementById('name').style.border = '2px solid red';
        }

        if (!email) {
            errors.push("Email is required");
            document.getElementById('email').style.border = '2px solid red';
        } else if (!isValidEmail(email)) {
            errors.push("Enter valid email");
            document.getElementById('email').style.border = '2px solid red';
        }

        if (!userType) {
            errors.push("Please select user type");
            document.getElementById('user_type').style.border = '2px solid red';
        }

        if (!message) {
            errors.push("Message is required");
            document.getElementById('message').style.border = '2px solid red';
        }

        if (errors.length > 0) {
            showToast(errors.join("<br>"), "error");
            return false;
        }

        // ✅ AJAX Submit — page reload nahi hoga
        const formData = new FormData(form);
        const submitBtn = form.querySelector('.submitBtn');
        const originalText = submitBtn.innerText;
        
        submitBtn.disabled = true;
        submitBtn.innerText = 'Sending...';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => {
            if (response.ok) {
                showToast('Message sent successfully!', 'success');
                form.reset();
                fields.forEach(f => f.style.border = '');
            } else {
                throw new Error('Server error');
            }
        })
        .catch(err => {
            showToast('Something went wrong. Please try again.', 'error');
            console.error(err);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerText = originalText;
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/contact_usnew.blade.php ENDPATH**/ ?>