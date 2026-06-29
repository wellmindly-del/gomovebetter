 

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
                        <?php if($w->status == 0): ?>
                            <div style="display: flex; gap: 8px; flex-direction: column;">
                                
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
                            <a href="<?php echo e(asset('public/' . $w->payment_receipt)); ?>" target="_blank" class="btn-view">
                                View Receipt
                            </a>
                        <?php else: ?>
                            <span style="color: #9ca3af; font-size: 13px;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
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
            // Loading state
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
<?php echo $__env->make('admin.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/admin/withdrawals/index.blade.php ENDPATH**/ ?>