 

<?php $__env->startSection('title', 'Withdrawal Requests'); ?>
<?php $__env->startSection('page_title', 'Withdrawal Requests'); ?>
<?php $__env->startSection('content'); ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-header">
    <h1>Withdrawal Requests</h1>
    <p>Manage therapist payout requests</p>
</div>


<div class="admin-stats-row">
    <div class="admin-stat-box">
        <span class="as-icon">⏳</span>
        <div class="as-info">
            <strong><?php echo e($stats['pending']); ?></strong>
            <span>Pending</span>
        </div>
    </div>
    <div class="admin-stat-box">
        <span class="as-icon">✅</span>
        <div class="as-info">
            <strong><?php echo e($stats['approved']); ?></strong>
            <span>Approved</span>
        </div>
    </div>
    <div class="admin-stat-box">
        <span class="as-icon">❌</span>
        <div class="as-info">
            <strong><?php echo e($stats['rejected']); ?></strong>
            <span>Rejected</span>
        </div>
    </div>
    <div class="admin-stat-box" style="background: linear-gradient(135deg, #059669, #10b981); color: #fff;">
        <span class="as-icon">💰</span>
        <div class="as-info">
            <strong>₹<?php echo e(number_format($stats['total_paid'], 2)); ?></strong>
            <span>Total Paid Out</span>
        </div>
    </div>
</div>


<div class="filter-tabs">
    <a href="<?php echo e(route('admin.withdrawals')); ?>" class="tab <?php echo e(request('status') === null ? 'active' : ''); ?>">All</a>
    <a href="<?php echo e(route('admin.withdrawals', ['status' => 0])); ?>" class="tab <?php echo e(request('status') == '0' ? 'active' : ''); ?>">Pending</a>
    <a href="<?php echo e(route('admin.withdrawals', ['status' => 1])); ?>" class="tab <?php echo e(request('status') == '1' ? 'active' : ''); ?>">Approved</a>
    <a href="<?php echo e(route('admin.withdrawals', ['status' => 2])); ?>" class="tab <?php echo e(request('status') == '2' ? 'active' : ''); ?>">Rejected</a>
</div>


<div class="admin-table-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Therapist</th>
                    <th>Amount</th>
                    <th>Bank Details</th>
                    <th>Requested</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div class="td-user">
                            <div class="td-avatar">
                                <?php echo e(substr($w->therapistdetail?->full_name ?? 'T', 0, 1)); ?>

                            </div>
                            <div class="td-user-info">
                                <strong><?php echo e($w->therapistdetail?->full_name ?? 'Unknown'); ?></strong>
                                <span><?php echo e($w->therapistdetail?->email ?? ''); ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong style="font-size: 16px; color: #1f2937;">₹<?php echo e(number_format($w->amount, 2)); ?></strong>
                        <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">
                            Wallet: ₹<?php echo e(number_format($w->therapistdetail?->wallet ?? 0, 2)); ?>

                        </div>
                    </td>
                    <td>
                        <div style="font-size: 13px; line-height: 1.6;">
                            <div><strong><?php echo e($w->bank_name); ?></strong></div>
                            <div><?php echo e($w->account_holder_name); ?></div>
                            <div>Acc: ****<?php echo e(substr($w->bank_account_number, -4)); ?></div>
                            <div>IFSC: <code style="background:#f3f4f6; padding:2px 6px; border-radius:4px;"><?php echo e($w->bank_ifsc_code); ?></code></div>
                            <div>Branch: <?php echo e($w->branch_name); ?></div>
                            <?php if($w->swift_code): ?>
                            <div>SWIFT: <?php echo e($w->swift_code); ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 13px; color: #4b5563;">
                            <?php echo e($w->created_at->format('d M Y')); ?>

                        </div>
                        <div style="font-size: 12px; color: #9ca3af;">
                            <?php echo e($w->created_at->format('h:i A')); ?>

                        </div>
                    </td>
                    <td>
                        <?php if($w->status == 0): ?>
                            <span class="admin-badge admin-badge-pending">Pending</span>
                        <?php elseif($w->status == 1): ?>
                            <span class="admin-badge admin-badge-approved">Approved</span>
                            <div style="font-size: 11px; color: #6b7280; margin-top: 4px;">
                                <?php echo e($w->action_at?->format('d M Y')); ?>

                            </div>
                        <?php else: ?>
                            <span class="admin-badge admin-badge-rejected">Rejected</span>
                            <?php if($w->reject_reason): ?>
                            <div style="font-size: 11px; color: #ef4444; margin-top: 4px; max-width: 150px;" title="<?php echo e($w->reject_reason); ?>">
                                <?php echo e(Str::limit($w->reject_reason, 30)); ?>

                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        
                        <button type="button" class="btn-view-detail" onclick="openViewModal(<?php echo e($w->id); ?>)">
                            👁 View
                        </button>

                        <?php if($w->status == 0): ?>
                            <div style="display: flex; gap: 8px; flex-direction: column; margin-top: 8px;">
                                
                                <form id="approve-form-<?php echo e($w->id); ?>" action="<?php echo e(route('admin.withdrawal.approve', $w->id)); ?>" method="POST" enctype="multipart/form-data" style="display: flex; gap: 8px; align-items: center;">
                                    <?php echo csrf_field(); ?>
                                    <label class="file-btn" onclick="document.getElementById('receipt-<?php echo e($w->id); ?>').click()">
                                        <input type="file" id="receipt-<?php echo e($w->id); ?>" name="payment_receipt" accept="image/*,.pdf" style="display:none;" onchange="updateFileLabel(this, <?php echo e($w->id); ?>)">
                                        <span id="file-label-<?php echo e($w->id); ?>">📎 Receipt</span>
                                    </label>
                                    <button type="button" class="btn-approve" onclick="confirmApprove(<?php echo e($w->id); ?>, <?php echo e($w->amount); ?>)">
                                        Approve
                                    </button>
                                </form>

                                
                                <form id="reject-form-<?php echo e($w->id); ?>" action="<?php echo e(route('admin.withdrawal.reject', $w->id)); ?>" method="POST" class="reject-form">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" id="reject-reason-<?php echo e($w->id); ?>" name="reject_reason">
                                    <button type="button" class="btn-reject" onclick="confirmReject(<?php echo e($w->id); ?>)">
                                        Reject
                                    </button>
                                </form> 
                            </div>
                        <?php elseif($w->status == 1 && $w->payment_receipt): ?>
                            <a href="<?php echo e(asset('public/' . $w->payment_receipt)); ?>" target="_blank" class="btn-view" style="margin-top: 8px;">
                                View Receipt
                            </a>
                        <?php else: ?>
                            <span style="color: #9ca3af; font-size: 13px; margin-top: 8px; display: block;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>

                
                <script>
                    window.withdrawalData_<?php echo e($w->id); ?> = {
                        id: <?php echo e($w->id); ?>,
                        therapist: {
                            name: "<?php echo e($w->therapistdetail?->full_name ?? 'Unknown'); ?>",
                            email: "<?php echo e($w->therapistdetail?->email ?? 'N/A'); ?>",
                            phone: "<?php echo e($w->therapistdetail?->phone ?? 'N/A'); ?>",
                            avatar: "<?php echo e(substr($w->therapistdetail?->full_name ?? 'T', 0, 1)); ?>",
                            wallet: "₹<?php echo e(number_format($w->therapistdetail?->wallet ?? 0, 2)); ?>"
                        },
                        amount: "₹<?php echo e(number_format($w->amount, 2)); ?>",
                        bank: {
                            name: "<?php echo e($w->bank_name); ?>",
                            holder: "<?php echo e($w->account_holder_name); ?>",
                            account: "<?php echo e($w->bank_account_number); ?>",
                            ifsc: "<?php echo e($w->bank_ifsc_code); ?>",
                            branch: "<?php echo e($w->branch_name); ?>",
                            swift: "<?php echo e($w->swift_code ?? 'N/A'); ?>"
                        },
                        status: <?php echo e($w->status); ?>,
                        statusText: "<?php echo e($w->status == 0 ? 'Pending' : ($w->status == 1 ? 'Approved' : 'Rejected')); ?>",
                        statusBadgeClass: "<?php echo e($w->status == 0 ? 'badge-pending' : ($w->status == 1 ? 'badge-approved' : 'badge-rejected')); ?>",
                        requestedAt: "<?php echo e($w->created_at->format('d M Y, h:i A')); ?>",
                        actionAt: "<?php echo e($w->action_at?->format('d M Y, h:i A') ?? 'N/A'); ?>",
                        rejectReason: "<?php echo e($w->reject_reason ?? ''); ?>",
                        receiptUrl: "<?php echo e($w->payment_receipt ? asset('public/' . $w->payment_receipt) : ''); ?>"
                    };
                </script>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="empty-cell">
                        <div style="text-align: center; padding: 60px 20px;">
                            <span style="font-size: 48px;">📭</span>
                            <p style="margin-top: 16px; color: #6b7280;">No withdrawal requests found.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div style="padding: 20px;">
        <?php echo e($withdrawals->appends(request()->query())->links()); ?>

    </div>
</div>


<div id="viewModal" class="modal-overlay">
    <div class="modal-container">
        
        <div class="modal-header">
            <div class="modal-header-left">
                <div class="modal-avatar" id="modalAvatar">T</div>
                <div>
                    <h2 class="modal-title" id="modalTherapistName">Therapist Name</h2>
                    <p class="modal-subtitle" id="modalTherapistEmail">email@example.com</p>
                </div>
            </div>
            <button class="modal-close" onclick="closeViewModal()">✕</button>
        </div>

        
        <div class="modal-body">
            
            <div class="modal-hero-row">
                <div class="modal-hero-card">
                    <div class="modal-hero-label">Withdrawal Amount</div>
                    <div class="modal-hero-value" id="modalAmount">₹0.00</div>
                </div>
                <div class="modal-hero-card">
                    <div class="modal-hero-label">Status</div>
                    <div class="modal-hero-value">
                        <span class="modal-status-badge" id="modalStatusBadge">Pending</span>
                    </div>
                </div>
                <div class="modal-hero-card">
                    <div class="modal-hero-label">Wallet Balance</div>
                    <div class="modal-hero-value" id="modalWallet" style="color: #3b82f6;">₹0.00</div>
                </div>
            </div>

            
            <div class="modal-grid">
                
                <div class="modal-section">
                    <div class="modal-section-title">
                        <span>🏦</span> Bank Details
                    </div>
                    <div class="modal-detail-list">
                        <div class="modal-detail-item">
                            <span class="modal-detail-label">Bank Name</span>
                            <span class="modal-detail-value" id="modalBankName">—</span>
                        </div>
                        <div class="modal-detail-item">
                            <span class="modal-detail-label">Account Holder</span>
                            <span class="modal-detail-value" id="modalAccHolder">—</span>
                        </div>
                        <div class="modal-detail-item">
                            <span class="modal-detail-label">Account Number</span>
                            <span class="modal-detail-value" id="modalAccNumber">—</span>
                        </div>
                        <div class="modal-detail-item">
                            <span class="modal-detail-label">IFSC Code</span>
                            <span class="modal-detail-value code-badge" id="modalIfsc">—</span>
                        </div>
                        <div class="modal-detail-item">
                            <span class="modal-detail-label">Branch</span>
                            <span class="modal-detail-value" id="modalBranch">—</span>
                        </div>
                        <div class="modal-detail-item" id="modalSwiftRow">
                            <span class="modal-detail-label">SWIFT Code</span>
                            <span class="modal-detail-value code-badge" id="modalSwift">—</span>
                        </div>
                    </div>
                </div>

                
                <div class="modal-section">
                    <div class="modal-section-title">
                        <span>📋</span> Request Timeline
                    </div>
                    <div class="modal-timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot active"></div>
                            <div class="timeline-content">
                                <div class="timeline-title">Request Submitted</div>
                                <div class="timeline-time" id="modalRequestedAt">—</div>
                            </div>
                        </div>
                        <div class="timeline-item" id="modalActionTimelineItem">
                            <div class="timeline-dot" id="modalActionDot"></div>
                            <div class="timeline-content">
                                <div class="timeline-title" id="modalActionTitle">Action Taken</div>
                                <div class="timeline-time" id="modalActionAt">—</div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="modal-reject-box" id="modalRejectBox">
                        <div class="modal-section-title" style="color: #991b1b;">
                            <span>🚫</span> Rejection Reason
                        </div>
                        <div class="modal-reason-text" id="modalRejectReason">
                            —
                        </div>
                    </div>

                    
                    <div class="modal-receipt-box" id="modalReceiptBox">
                        <div class="modal-section-title">
                            <span>📎</span> Payment Receipt
                        </div>
                        <a href="#" target="_blank" class="modal-receipt-link" id="modalReceiptLink">
                            View Receipt →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="modal-footer">
            <button class="modal-btn modal-btn-close" onclick="closeViewModal()">Close</button>
            <button class="modal-btn modal-btn-print" onclick="window.print()">🖨 Print</button>
        </div>
    </div>
</div>


<script>
// Flash Messages Toast
document.addEventListener('DOMContentLoaded', function() {
    <?php if(session('success')): ?>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '<?php echo e(session('success')); ?>',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#ecfdf5',
            color: '#065f46',
            iconColor: '#10b981',
            customClass: {
                popup: 'premium-toast premium-toast-success'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    <?php endif; ?>

    <?php if(session('error')): ?>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '<?php echo e(session('error')); ?>',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#fef2f2',
            color: '#991b1b',
            iconColor: '#ef4444',
            customClass: {
                popup: 'premium-toast premium-toast-error'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    <?php endif; ?>
});

// ==================== VIEW MODAL FUNCTIONS ====================
function openViewModal(id) {
    const data = window['withdrawalData_' + id];
    if (!data) return;

    // Fill data
    document.getElementById('modalAvatar').textContent = data.therapist.avatar;
    document.getElementById('modalTherapistName').textContent = data.therapist.name;
    document.getElementById('modalTherapistEmail').textContent = data.therapist.email;
    document.getElementById('modalAmount').textContent = data.amount;
    document.getElementById('modalWallet').textContent = data.therapist.wallet;

    // Status badge
    const badge = document.getElementById('modalStatusBadge');
    badge.textContent = data.statusText;
    badge.className = 'modal-status-badge ' + data.statusBadgeClass;

    // Bank details
    document.getElementById('modalBankName').textContent = data.bank.name;
    document.getElementById('modalAccHolder').textContent = data.bank.holder;
    document.getElementById('modalAccNumber').textContent = data.bank.account;
    document.getElementById('modalIfsc').textContent = data.bank.ifsc;
    document.getElementById('modalBranch').textContent = data.bank.branch;
    
    // SWIFT
    const swiftRow = document.getElementById('modalSwiftRow');
    if (data.bank.swift && data.bank.swift !== 'N/A') {
        swiftRow.style.display = 'flex';
        document.getElementById('modalSwift').textContent = data.bank.swift;
    } else {
        swiftRow.style.display = 'none';
    }

    // Timeline
    document.getElementById('modalRequestedAt').textContent = data.requestedAt;
    document.getElementById('modalActionAt').textContent = data.actionAt;

    const actionDot = document.getElementById('modalActionDot');
    const actionTitle = document.getElementById('modalActionTitle');
    
    if (data.status === 0) {
        actionDot.className = 'timeline-dot';
        actionTitle.textContent = 'Awaiting Action';
        document.getElementById('modalActionAt').textContent = '—';
    } else if (data.status === 1) {
        actionDot.className = 'timeline-dot approved';
        actionTitle.textContent = 'Approved & Paid';
    } else {
        actionDot.className = 'timeline-dot rejected';
        actionTitle.textContent = 'Rejected';
    }

    // Reject reason
    const rejectBox = document.getElementById('modalRejectBox');
    if (data.status === 2 && data.rejectReason) {
        rejectBox.style.display = 'block';
        document.getElementById('modalRejectReason').textContent = data.rejectReason;
    } else {
        rejectBox.style.display = 'none';
    }

    // Receipt
    const receiptBox = document.getElementById('modalReceiptBox');
    if (data.receiptUrl) {
        receiptBox.style.display = 'block';
        document.getElementById('modalReceiptLink').href = data.receiptUrl;
    } else {
        receiptBox.style.display = 'none';
    }

    // Show modal
    document.getElementById('viewModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    document.getElementById('viewModal').classList.remove('active');
    document.body.style.overflow = '';
}

// Close on backdrop click
document.getElementById('viewModal').addEventListener('click', function(e) {
    if (e.target === this) closeViewModal();
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeViewModal();
});

// File label updater
function updateFileLabel(input, id) {
    const label = document.getElementById('file-label-' + id);
    if (input.files && input.files.length > 0) {
        label.textContent = '✓ ' + input.files[0].name.substring(0, 12) + (input.files[0].name.length > 12 ? '...' : '');
        label.style.background = '#d1fae5';
        label.style.color = '#065f46';
        label.style.borderColor = '#10b981';
    }
}

// Premium Approve Confirmation
function confirmApprove(id, amount) {
    const form = document.getElementById('approve-form-' + id);
    const fileInput = document.getElementById('receipt-' + id);
    
    Swal.fire({
        title: 'Approve Withdrawal?',
        html: `
            <div style="text-align: center; margin: 20px 0;">
                <div style="font-size: 64px; margin-bottom: 16px;">💸</div>
                <div style="font-size: 18px; color: #374151; font-weight: 600;">
                    Deduct <span style="color: #059669; font-size: 24px;">₹${Number(amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                </div>
                <div style="font-size: 14px; color: #6b7280; margin-top: 8px;">
                    from therapist wallet and mark as paid
                </div>
                ${!fileInput.files.length ? '<div style="margin-top: 12px; padding: 10px; background: #fff7ed; border-radius: 8px; color: #9a3412; font-size: 13px;">⚠️ No payment receipt attached</div>' : '<div style="margin-top: 12px; padding: 10px; background: #ecfdf5; border-radius: 8px; color: #065f46; font-size: 13px;">✓ Receipt ready</div>'}
            </div>
        `,
        icon: false,
        showCancelButton: true,
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            popup: 'premium-modal premium-modal-approve',
            confirmButton: 'swal-btn swal-btn-approve',
            cancelButton: 'swal-btn swal-btn-cancel',
            actions: 'swal-actions'
        },
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Processing...',
                html: '<div class="premium-loader"><div class="loader-ring"></div><div style="margin-top: 16px; color: #6b7280;">Please wait while we process the payout</div></div>',
                showConfirmButton: false,
                allowOutsideClick: false,
                customClass: {
                    popup: 'premium-modal'
                }
            });
            form.submit();
        }
    });
}

// Premium Reject Confirmation
function confirmReject(id) {
    Swal.fire({
        title: 'Reject Withdrawal?',
        html: `
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="font-size: 56px; margin-bottom: 12px;">🚫</div>
                <div style="font-size: 15px; color: #6b7280;">This action cannot be undone. Please provide a reason.</div>
            </div>
            <textarea id="swal-reason" class="swal-textarea" placeholder="Enter rejection reason..." rows="3"></textarea>
        `,
        icon: false,
        showCancelButton: true,
        confirmButtonText: 'Reject Request',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            popup: 'premium-modal premium-modal-reject',
            confirmButton: 'swal-btn swal-btn-reject',
            cancelButton: 'swal-btn swal-btn-cancel',
            actions: 'swal-actions'
        },
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster'
        },
        preConfirm: () => {
            const reason = document.getElementById('swal-reason').value;
            if (!reason || reason.trim().length < 5) {
                Swal.showValidationMessage('Please enter a valid reason (min 5 characters)');
                return false;
            }
            return reason;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('reject-form-' + id);
            document.getElementById('reject-reason-' + id).value = result.value;
            
            Swal.fire({
                title: 'Rejecting...',
                html: '<div class="premium-loader"><div class="loader-ring loader-ring-red"></div></div>',
                showConfirmButton: false,
                allowOutsideClick: false,
                customClass: {
                    popup: 'premium-modal'
                }
            });
            form.submit();
        }
    });
}
</script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
/* ========== VIEW MODAL STYLES ========== */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(8px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.modal-overlay.active {
    display: flex;
    opacity: 1;
}
.modal-container {
    background: #fff;
    border-radius: 24px;
    width: 100%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 25px 80px rgba(0,0,0,0.2);
    animation: modalSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    transform-origin: center;
}
@keyframes modalSlideIn {
    from { opacity: 0; transform: scale(0.9) translateY(20px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

/* Modal Header */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 24px 28px;
    border-bottom: 1px solid #f3f4f6;
    background: linear-gradient(135deg, #f8fafc, #fff);
    border-radius: 24px 24px 0 0;
}
.modal-header-left {
    display: flex;
    align-items: center;
    gap: 16px;
}
.modal-avatar {
    width: 52px;
    height: 52px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 20px;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}
.modal-title {
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}
.modal-subtitle {
    font-size: 13px;
    color: #6b7280;
    margin: 2px 0 0;
}
.modal-close {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: none;
    background: #f3f4f6;
    color: #6b7280;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.modal-close:hover {
    background: #ef4444;
    color: #fff;
    transform: rotate(90deg);
}

/* Modal Body */
.modal-body {
    padding: 24px 28px;
}

/* Hero Row */
.modal-hero-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.modal-hero-card {
    background: linear-gradient(135deg, #f8fafc, #fff);
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
}
.modal-hero-label {
    font-size: 12px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    margin-bottom: 8px;
}
.modal-hero-value {
    font-size: 22px;
    font-weight: 700;
    color: #1f2937;
}

/* Status Badges */
.modal-status-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
}
.modal-status-badge.badge-pending {
    background: #fef3c7;
    color: #92400e;
}
.modal-status-badge.badge-approved {
    background: #d1fae5;
    color: #065f46;
}
.modal-status-badge.badge-rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* Grid */
.modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
@media (max-width: 640px) {
    .modal-grid { grid-template-columns: 1fr; }
    .modal-hero-row { grid-template-columns: 1fr; }
}

/* Section */
.modal-section {
    background: #f9fafb;
    border-radius: 16px;
    padding: 20px;
    border: 1px solid #e5e7eb;
}
.modal-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Detail List */
.modal-detail-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.modal-detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 12px;
    border-bottom: 1px solid #e5e7eb;
}
.modal-detail-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.modal-detail-label {
    font-size: 13px;
    color: #6b7280;
    font-weight: 500;
}
.modal-detail-value {
    font-size: 13px;
    color: #1f2937;
    font-weight: 600;
    text-align: right;
}
.code-badge {
    background: #f3f4f6;
    padding: 4px 10px;
    border-radius: 6px;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

/* Timeline */
.modal-timeline {
    display: flex;
    flex-direction: column;
    gap: 20px;
    padding-left: 8px;
}
.timeline-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}
.timeline-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #d1d5db;
    border: 3px solid #e5e7eb;
    margin-top: 3px;
    flex-shrink: 0;
    position: relative;
}
.timeline-dot::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 17px;
    width: 2px;
    height: 24px;
    background: #e5e7eb;
    transform: translateX(-50%);
}
.timeline-item:last-child .timeline-dot::after {
    display: none;
}
.timeline-dot.active {
    background: #3b82f6;
    border-color: #bfdbfe;
}
.timeline-dot.approved {
    background: #10b981;
    border-color: #a7f3d0;
}
.timeline-dot.rejected {
    background: #ef4444;
    border-color: #fecaca;
}
.timeline-content {
    flex: 1;
}
.timeline-title {
    font-size: 14px;
    font-weight: 600;
    color: #1f2937;
}
.timeline-time {
    font-size: 12px;
    color: #6b7280;
    margin-top: 2px;
}

/* Reject Box */
.modal-reject-box {
    margin-top: 20px;
    padding: 16px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 12px;
}
.modal-reason-text {
    font-size: 13px;
    color: #991b1b;
    line-height: 1.6;
    margin-top: 8px;
    padding: 12px;
    background: #fff;
    border-radius: 8px;
    border: 1px solid #fecaca;
}

/* Receipt Box */
.modal-receipt-box {
    margin-top: 20px;
    padding: 16px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
}
.modal-receipt-link {
    display: inline-block;
    margin-top: 8px;
    padding: 10px 18px;
    background: #3b82f6;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
}
.modal-receipt-link:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* Modal Footer */
.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding: 20px 28px;
    border-top: 1px solid #f3f4f6;
    background: #f9fafb;
    border-radius: 0 0 24px 24px;
}
.modal-btn {
    padding: 10px 24px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}
.modal-btn-close {
    background: #f3f4f6;
    color: #4b5563;
}
.modal-btn-close:hover {
    background: #e5e7eb;
}
.modal-btn-print {
    background: linear-gradient(135deg, #1f2937, #374151);
    color: #fff;
}
.modal-btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(31, 41, 55, 0.3);
}

/* View Button */
.btn-view-detail {
    padding: 6px 14px;
    background: #f3f4f6;
    color: #4b5563;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.btn-view-detail:hover {
    background: #3b82f6;
    color: #fff;
    border-color: #3b82f6;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

/* Premium Toast Notifications */
.premium-toast {
    border-radius: 16px !important;
    padding: 16px 24px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15) !important;
    border: none !important;
    backdrop-filter: blur(10px);
}
.premium-toast-success {
    border-left: 4px solid #10b981 !important;
}
.premium-toast-error {
    border-left: 4px solid #ef4444 !important;
}

/* Premium Modal Styling */
.premium-modal {
    border-radius: 24px !important;
    padding: 32px !important;
    background: #fff !important;
    box-shadow: 0 25px 80px rgba(0,0,0,0.2) !important;
    border: none !important;
}
.premium-modal-approve .swal-title {
    color: #1f2937 !important;
    font-size: 24px !important;
    font-weight: 700 !important;
}
.premium-modal-reject .swal-title {
    color: #991b1b !important;
    font-size: 24px !important;
    font-weight: 700 !important;
}

/* Custom Buttons */
.swal-actions {
    gap: 12px !important;
    margin-top: 24px !important;
}
.swal-btn {
    padding: 12px 28px !important;
    border-radius: 12px !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    border: none !important;
    outline: none !important;
}
.swal-btn-approve {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3) !important;
}
.swal-btn-approve:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4) !important;
}
.swal-btn-reject {
    background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%) !important;
    color: #fff !important;
    box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3) !important;
}
.swal-btn-reject:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 24px rgba(239, 68, 68, 0.4) !important;
}
.swal-btn-cancel {
    background: #f3f4f6 !important;
    color: #4b5563 !important;
    border: 1px solid #e5e7eb !important;
}
.swal-btn-cancel:hover {
    background: #e5e7eb !important;
    transform: translateY(-1px) !important;
}

/* Textarea in modal */
.swal-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 14px;
    color: #374151;
    resize: none;
    transition: all 0.2s;
    font-family: inherit;
}
.swal-textarea:focus {
    outline: none;
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

/* Premium Loader */
.premium-loader {
    text-align: center;
    padding: 20px;
}
.loader-ring {
    display: inline-block;
    width: 56px;
    height: 56px;
    border: 4px solid #d1fae5;
    border-top: 4px solid #10b981;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}
.loader-ring-red {
    border: 4px solid #fee2e2;
    border-top: 4px solid #ef4444;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Existing styles preserved */
.content-header {
    margin-bottom: 28px;
}
.content-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 4px;
}
.content-header p {
    color: #6b7280;
    font-size: 15px;
}

.admin-stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.admin-stat-box {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
}
.as-icon {
    font-size: 28px;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    border-radius: 12px;
}
.as-info {
    display: flex;
    flex-direction: column;
}
.as-info strong {
    font-size: 22px;
    font-weight: 700;
    color: #1f2937;
}
.as-info span {
    font-size: 13px;
    color: #6b7280;
}

.filter-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
}
.filter-tabs .tab {
    padding: 8px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #6b7280;
    background: #fff;
    text-decoration: none;
    border: 1px solid #e5e7eb;
    transition: all 0.2s;
}
.filter-tabs .tab:hover {
    background: #f9fafb;
}
.filter-tabs .tab.active {
    background: #1f2937;
    color: #fff;
    border-color: #1f2937;
}

.admin-table-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    overflow: hidden;
}
.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.admin-table th {
    text-align: left;
    padding: 16px;
    background: #f9fafb;
    color: #6b7280;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e5e7eb;
}
.admin-table td {
    padding: 20px 16px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: top;
}
.admin-table tr:hover td {
    background: #fafafa;
}

.td-user {
    display: flex;
    align-items: center;
    gap: 12px;
}
.td-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
}
.td-user-info strong {
    display: block;
    color: #1f2937;
    font-size: 14px;
}
.td-user-info span {
    font-size: 12px;
    color: #6b7280;
}

.admin-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}
.admin-badge-pending {
    background: #fef3c7;
    color: #92400e;
}
.admin-badge-approved {
    background: #d1fae5;
    color: #065f46;
}
.admin-badge-rejected {
    background: #fee2e2;
    color: #991b1b;
}

.btn-approve {
    padding: 8px 16px;
    background: #10b981;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-approve:hover {
    background: #059669;
    transform: translateY(-1px);
}
.btn-reject {
    padding: 8px 16px;
    background: #ef4444;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-reject:hover {
    background: #dc2626;
}
.file-btn {
    padding: 8px 12px;
    background: #f3f4f6;
    border-radius: 8px;
    font-size: 12px;
    cursor: pointer;
    color: #4b5563;
    transition: all 0.2s;
    border: 1px dashed #d1d5db;
}
.file-btn:hover {
    background: #e5e7eb;
}
.btn-view {
    padding: 8px 16px;
    background: #3b82f6;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    display: inline-block;
}
.reject-form {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-top: 8px;
}

.empty-cell {
    text-align: center;
}

@media (max-width: 1024px) {
    .admin-stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    .admin-table {
        font-size: 13px;
    }
    .admin-table th, .admin-table td {
        padding: 12px;
    }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/aasracircle.com/resources/views/admin/withdrawals/index.blade.php ENDPATH**/ ?>