<?php $__env->startSection('title', 'My Availability'); ?>

<?php $__env->startSection('content'); ?>

<div class="ph-head" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);">
    <div class="wrap">
        <h1>My Availability</h1>
        <p>Set your weekly schedule for client bookings.</p>
    </div>
</div>

<section class="pad">
    <div class="wrap" style="max-width: 700px;">

        <div class="availability-card">
            <h3 style="margin-bottom: 24px;">Weekly Schedule</h3>

            <?php
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                // JS ke liye existing slots ka data prepare kar rahe hain
                $slotsData = [];
                foreach($days as $day) {
                    $slotsData[$day] = $availabilities->where('day_name', $day)->map(function($s) {
                        return ['start' => $s->start_time, 'end' => $s->end_time, 'id' => $s->id];
                    })->values()->toArray();
                }
            ?>

            <?php $__currentLoopData = $days; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $daySlots = $availabilities->where('day_name', $day)->sortBy('start_time');
                ?>

                <div class="day-row" data-day="<?php echo e($day); ?>">
                    <div class="day-name"><?php echo e($day); ?></div>
                    <div class="day-slots">
                        <?php if($daySlots->count() > 0): ?>
                            <?php $__currentLoopData = $daySlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="time-slot" data-start="<?php echo e($slot->start_time); ?>" data-end="<?php echo e($slot->end_time); ?>">
                                    <?php echo e(\Carbon\Carbon::parse($slot->start_time)->format('h:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($slot->end_time)->format('h:i A')); ?>

                                    <button type="button" class="slot-remove" onclick="removeSlot(<?php echo e($slot->id); ?>)">×</button>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <span class="no-slot">No slots added</span>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-soft btn-sm" onclick="addSlot('<?php echo e($day); ?>')">+ Add</button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div id="slotModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
            <div style="background:#fff; border-radius:16px; padding:28px; max-width:400px; width:90%; position:relative;">
                <h3 style="margin-bottom:20px;">Add Time Slot — <span id="modalDayDisplay" style="color:#667eea;"></span></h3>
                
                <div class="field">
                    <label>Day</label>
                    <input type="text" id="modalDay" class="form-control" readonly style="background:#f5f5f5;">
                </div>
                
                <div class="form-row">
                    <div class="field">
                        <label>Start Time</label>
                        <input type="time" id="modalStart" class="form-control" onchange="clearFieldError('start')">
                        <span class="field-err" id="err-start"></span>
                    </div>
                    <div class="field">
                        <label>End Time</label>
                        <input type="time" id="modalEnd" class="form-control" onchange="clearFieldError('end')">
                        <span class="field-err" id="err-end"></span>
                    </div>
                </div>

                <div style="background:#f8fafc; border-radius:10px; padding:14px; margin-bottom:20px; font-size:12px; color:#64748b; line-height:1.6;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#667eea" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        <span>Minimum <strong>1 hour</strong> slot required</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#667eea" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <span><strong>1 hour gap</strong> required between slots</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#667eea" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>Overlapping slots not allowed</span>
                    </div>
                </div>
                
                <div style="display:flex; gap:12px;">
                    <button type="button" class="btn btn-ghost btn-block" onclick="closeModal()">Cancel</button>
                    <button type="button" class="btn btn-primary btn-block" id="saveBtn" onclick="saveSlot()">
                        <span id="saveText">Save</span>
                        <span id="saveLoader" style="display:none;">Saving...</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
.availability-card {
    background: #fff;
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
}
.day-row {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s;
}
.day-row:hover {
    background: #fafbff;
    border-radius: 12px;
    padding-left: 12px;
    padding-right: 12px;
    margin: 0 -12px;
}
.day-row:last-child {
    border-bottom: none;
}
.day-name {
    width: 100px;
    font-weight: 700;
    color: #1a1a2e;
    font-size: 15px;
    flex-shrink: 0;
}
.day-slots {
    flex: 1;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.time-slot {
    background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%);
    color: #3730a3;
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #c7d2fe;
    animation: chipIn 0.3s ease;
}
@keyframes chipIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
.slot-remove {
    background: rgba(255,255,255,0.7);
    border: none;
    color: #dc2626;
    cursor: pointer;
    font-size: 16px;
    padding: 0;
    width: 22px;
    height: 22px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.slot-remove:hover {
    background: #dc2626;
    color: #fff;
}
.no-slot {
    color: #aaa;
    font-size: 13px;
    font-style: italic;
}
.field {
    margin-bottom: 16px;
}
.field label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #333;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.form-control {
    width: 100%;
    padding: 12px 14px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 15px;
    font-family: inherit;
    box-sizing: border-box;
    transition: all 0.3s;
}
.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}
.form-control.error {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.field-err {
    display: block;
    color: #ef4444;
    font-size: 12px;
    margin-top: 6px;
    font-weight: 600;
    min-height: 18px;
}
.btn-soft {
    background: #f3f4f6;
    color: #4b5563;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
}
.btn-soft:hover {
    background: #667eea;
    color: #fff;
}
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}
.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}
.btn-ghost {
    background: #fff;
    color: #666;
    border: 2px solid #e5e7eb;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
}
.btn-ghost:hover {
    border-color: #667eea;
    color: #667eea;
}
@media (max-width: 640px) {
    .day-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .day-name {
        width: auto;
    }
    .day-slots {
        width: 100%;
    }
}
</style>

<script>
// Existing slots data from server
const existingSlots = <?php echo json_encode($slotsData, 15, 512) ?>;

function timeToMinutes(time) {
    const [h, m] = time.split(':').map(Number);
    return h * 60 + m;
}

function formatTime(time) {
    const [h, m] = time.split(':').map(Number);
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h % 12 || 12;
    return h12 + ':' + String(m).padStart(2, '0') + ' ' + ampm;
}

// Toast wrapper — tera layout function use karega
function notify(msg, type = 'success') {
    // Agar tere layout mein showToast() hai
    if (typeof window.showToast === 'function') {
        window.showToast(msg, type);
    } 
    // Agar toastr use karta hai
    else if (typeof toastr !== 'undefined') {
        toastr[type](msg);
    } 
    // Agar Swal (SweetAlert) hai
    else if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'success' ? 'Success' : 'Error',
            text: msg,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } 
    else {
        alert((type === 'error' ? 'Error: ' : '') + msg);
    }
}

function addSlot(day) {
    document.getElementById('modalDay').value = day;
    document.getElementById('modalDayDisplay').textContent = day;
    document.getElementById('modalStart').value = '';
    document.getElementById('modalEnd').value = '';
    clearAllErrors();
    document.getElementById('slotModal').style.display = 'flex';
    setTimeout(() => document.getElementById('modalStart').focus(), 100);
}

function closeModal() {
    document.getElementById('slotModal').style.display = 'none';
    clearAllErrors();
}

function clearAllErrors() {
    document.querySelectorAll('.field-err').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));
}

function clearFieldError(field) {
    document.getElementById('err-' + field).textContent = '';
    document.getElementById('modal' + field.charAt(0).toUpperCase() + field.slice(1)).classList.remove('error');
}

function showFieldError(field, msg) {
    const input = document.getElementById('modal' + field.charAt(0).toUpperCase() + field.slice(1));
    const err = document.getElementById('err-' + field);
    if (input) input.classList.add('error');
    if (err) err.textContent = msg;
}

// ====== FULL VALIDATION + OVERLAP + 1 HOUR GAP ======
function validateSlot(day, start, end) {
    // 1. Required check
    if (!start) return { field: 'start', msg: 'Please select start time' };
    if (!end) return { field: 'end', msg: 'Please select end time' };

    const s = timeToMinutes(start);
    const e = timeToMinutes(end);

    // 2. End must be after start
    if (e <= s) {
        return { field: 'end', msg: 'End time must be after start time' };
    }

    // 3. Minimum 30 minutes
    if (e - s < 60) {
        return { field: 'end', msg: 'Slot must be at least 1 hour long' };
    }

    // 4. Overlap + 1 hour gap check
    const daySlots = existingSlots[day] || [];
    for (const slot of daySlots) {
        const exS = timeToMinutes(slot.start);
        const exE = timeToMinutes(slot.end);

        // Overlap check
        if (s < exE && e > exS) {
            return {
                field: 'end',
                msg: 'Overlaps with existing slot ' + formatTime(slot.start) + ' – ' + formatTime(slot.end)
            };
        }

const GAP = 60;

// BEFORE existing slot
if (e <= exS) {
    if (exS - e < GAP && exS - e !== 0) {
        return {
            field: 'end',
            msg: 'Must have 1 hour gap before ' + formatTime(slot.start)
        };
    }
}

// AFTER existing slot
else if (s >= exE) {
    if (s - exE < GAP && s - exE !== 0) {
        return {
            field: 'start',
            msg: 'Must have 1 hour gap after ' + formatTime(slot.end)
        };
    }
}

        // 1 hour gap check
//        if (e <= exS) {
//            // New slot is BEFORE existing slot
//            if (exS - e < 61) {
//                return {
//                    field: 'end',
//                    msg: 'Must have 1 hour gap before ' + formatTime(slot.start) + ' (ends at ' + formatTime(slot.end) + ')'
//                };
//            }
//        } else if (s >= exE) {
//            // New slot is AFTER existing slot
//            if (s - exE < 61) {
//                return {
//                    field: 'start',
//                    msg: 'Must have 1 hour gap after ' + formatTime(slot.end) + ' (starts at ' + formatTime(slot.start) + ')'
//                };
//            }
//        }
    }

    return null; // All good
}

function saveSlot() {
    const day = document.getElementById('modalDay').value;
    const start = document.getElementById('modalStart').value;
    const end = document.getElementById('modalEnd').value;
    const saveBtn = document.getElementById('saveBtn');
    const saveText = document.getElementById('saveText');
    const saveLoader = document.getElementById('saveLoader');

    // Clear previous errors
    clearAllErrors();

    // Run full validation
    const error = validateSlot(day, start, end);
    if (error) {
        showFieldError(error.field, error.msg);
        // Shake animation
        const modalBox = document.querySelector('#slotModal > div');
        modalBox.style.animation = 'shake 0.4s ease';
        setTimeout(() => modalBox.style.animation = '', 400);
        return;
    }

    // Loading state
    saveBtn.disabled = true;
    saveText.style.display = 'none';
    saveLoader.style.display = 'inline';

    fetch("<?php echo e(route('counsellor.availability.store')); ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            day_name: day,
            start_time: start,
            end_time: end
        })
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then(data => {
        notify(data.message || 'Slot added successfully!', 'success');
        setTimeout(() => location.reload(), 600);
    })
    .catch(err => {
        saveBtn.disabled = false;
        saveText.style.display = 'inline';
        saveLoader.style.display = 'none';

        if (err.errors) {
            // Server validation errors
            if (err.errors.start_time) showFieldError('start', err.errors.start_time[0]);
            if (err.errors.end_time) showFieldError('end', err.errors.end_time[0]);
            if (err.errors.time) showFieldError('end', err.errors.time[0]);
            if (err.errors.day_name) notify(err.errors.day_name[0], 'error');
        } else {
            notify(err.message || 'Failed to save slot. Please try again.', 'error');
        }
    });
}

function removeSlot(id) {
    if (!confirm('Are you sure you want to remove this slot?')) return;

    fetch(`/counsellor/availability/${id}`, {
        method: "DELETE",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            "Accept": "application/json"
        }
    })
    .then(res => res.json())
    .then(data => {
        notify(data.message || 'Slot removed successfully!', 'success');
        // Smooth remove without full reload
        const chip = document.querySelector(`.time-slot button[onclick="removeSlot(${id})"]`)?.closest('.time-slot');
        if (chip) {
            chip.style.transition = 'all 0.3s ease';
            chip.style.opacity = '0';
            chip.style.transform = 'scale(0.8)';
            setTimeout(() => {
                chip.remove();
                // Check if day is now empty
                const dayRow = document.querySelector(`[data-day="${chip.closest('.day-row').dataset.day}"] .day-slots`);
                if (dayRow && dayRow.children.length === 0) {
                    dayRow.innerHTML = '<span class="no-slot">No slots added</span>';
                }
            }, 300);
        } else {
            location.reload();
        }
    })
    .catch(err => {
        notify('Failed to delete slot', 'error');
    });
}

// Close modal on backdrop click
document.getElementById('slotModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Escape key to close
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

// Add shake animation
const style = document.createElement('style');
style.textContent = `
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    20% { transform: translateX(-8px); }
    40% { transform: translateX(8px); }
    60% { transform: translateX(-4px); }
    80% { transform: translateX(4px); }
}
`;
document.head.appendChild(style);
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/counsellor/availability.blade.php ENDPATH**/ ?>