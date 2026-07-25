<?php
$title = "Bookings";
$activeTab = "bookings";
require_once TEMPLATES_DIR . '/layout/header.php';
?>

<div class="max-w-7xl mx-auto space-y-8">
    <!-- Flash Messages -->
    <?php if (!empty($success)): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span><?= htmlspecialchars($success) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Bookings Table Section -->
    <div class="bg-white border border-slate-200/90 rounded-3xl p-6 space-y-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-950 tracking-tight">Scheduled Appointments</h1>
                <p class="text-slate-500 text-xs font-medium mt-0.5">Manage and track your customer appointments, sessions, and forms.</p>
            </div>

            <!-- Filters & Search -->
            <form method="GET" action="<?= APP_URL ?>/bookings" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search name or email..."
                       class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-black">

                <select name="filter" onchange="this.form.submit()"
                        class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-black">
                    <option value="">All Statuses</option>
                    <option value="today" <?= ($filter === 'today') ? 'selected' : '' ?>>Today</option>
                    <option value="upcoming" <?= ($filter === 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                    <option value="completed" <?= ($filter === 'completed') ? 'selected' : '' ?>>Completed</option>
                    <option value="cancelled" <?= ($filter === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-6 py-4">Date & Time</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-xs font-medium">
                                No appointments found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <p class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($b['customer_name']) ?></p>
                                        <p class="text-xs text-slate-500"><?= htmlspecialchars($b['customer_email']) ?></p>
                                        <?php if (!empty($b['responses'])): ?>
                                            <button type="button" onclick="toggleResponses(<?= $b['id'] ?>)" 
                                                    class="inline-flex items-center gap-1.5 mt-1.5 text-[10px] font-extrabold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 hover:text-indigo-900 border border-indigo-100 px-2.5 py-1 rounded-lg w-max transition-colors cursor-pointer select-none">
                                                <span>💬 View Form Answers</span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800 text-xs">
                                    <div><?= htmlspecialchars($b['event_name']) ?></div>
                                    <?php if ($b['is_paid']): ?>
                                        <div class="mt-1.5 flex flex-col gap-1">
                                            <span class="text-[10px] text-slate-500 font-medium">Original Price: $<?= number_format($b['price'], 2) ?></span>
                                            <?php if (!empty($b['promo_code'])): ?>
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="text-[9px] bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded font-extrabold font-mono border border-indigo-100" title="Promo Code Applied">Code: <?= htmlspecialchars($b['promo_code']) ?></span>
                                                    <span class="text-[9px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded font-bold border border-amber-100" title="Discount Amount">-$<?= number_format($b['discount_amount'], 2) ?></span>
                                                    <span class="text-[9px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-extrabold" title="Final Amount Paid">Paid: $<?= number_format($b['final_price'], 2) ?></span>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-[10px] text-emerald-600 font-extrabold">Paid: $<?= number_format($b['price'], 2) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-slate-900 font-semibold text-xs"><?= date('M j, Y', strtotime($b['booking_date'])) ?></p>
                                    <p class="text-[11px] text-slate-500"><?= date('h:i A', strtotime($b['start_time'])) ?> - <?= date('h:i A', strtotime($b['end_time'])) ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <?php
                                    $statusClasses = [
                                        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'awaiting_payment' => 'bg-slate-100 text-slate-500 border-slate-200'
                                    ];
                                    $class = $statusClasses[$b['status']] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border <?= $class ?>">
                                        <?= ucfirst(str_replace('_', ' ', $b['status'])) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <?php if ($b['status'] !== 'cancelled' && $b['status'] !== 'completed' && !empty($b['meeting_link'])): ?>
                                            <a href="<?= htmlspecialchars($b['meeting_link']) ?>" target="_blank"
                                               class="inline-flex items-center gap-1 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 rounded-xl shadow-sm transition-all">
                                                <span>📹 Join Meet</span>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($b['status'] === 'awaiting_payment'): ?>
                                            <form id="confirm-payment-form-<?= $b['id'] ?>" method="POST" action="<?= APP_URL ?>/dashboard/confirm-payment" class="inline-block">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                <button type="button" onclick="confirmPaymentAction(<?= $b['id'] ?>)" class="text-xs text-indigo-700 hover:text-indigo-800 font-bold px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors border border-indigo-200/60">
                                                    Confirm Payment
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($b['status'] === 'confirmed' || $b['status'] === 'pending' || $b['status'] === 'paid'): ?>
                                            <form id="complete-form-<?= $b['id'] ?>" method="POST" action="<?= APP_URL ?>/dashboard/complete" class="inline-block">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                <button type="button" onclick="confirmComplete(<?= $b['id'] ?>)" class="text-xs text-emerald-700 hover:text-emerald-800 font-semibold px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition-colors border border-emerald-200/60">
                                                    Complete
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($b['status'] !== 'cancelled' && $b['status'] !== 'completed'): ?>
                                            <form id="cancel-form-<?= $b['id'] ?>" method="POST" action="<?= APP_URL ?>/dashboard/cancel" class="inline-block">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                <button type="button" onclick="confirmCancel(<?= $b['id'] ?>)" class="text-xs text-red-600 hover:text-red-700 font-semibold px-3 py-1.5 bg-red-50 hover:bg-red-100 rounded-lg transition-colors border border-red-200/60">
                                                    Cancel
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Premium Collapsible Form Field Responses Row -->
                            <?php if (!empty($b['responses'])): ?>
                                <tr id="responses-row-<?= $b['id'] ?>" class="bg-slate-50/50 hidden border-t border-b border-slate-100/80">
                                    <td colspan="5" class="px-4 sm:px-8 py-4">
                                        <div class="w-full max-w-lg bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-sm">📋</span>
                                                    <span class="text-[10px] font-extrabold text-slate-800 uppercase tracking-wider">Custom Form Responses</span>
                                                </div>
                                                <button type="button" onclick="toggleResponses(<?= $b['id'] ?>)" 
                                                        class="text-[10px] font-extrabold text-slate-400 hover:text-slate-600 transition-colors">
                                                    ✕ Close
                                                </button>
                                            </div>
                                            
                                            <!-- Stacked Vertical Question List -->
                                            <div class="space-y-3.5">
                                                <?php foreach ($b['responses'] as $resp): ?>
                                                    <div class="space-y-1 text-left">
                                                        <span class="block text-[10px] font-extrabold uppercase text-slate-400 tracking-wider">
                                                            <?= htmlspecialchars($resp['field_label']) ?>
                                                        </span>
                                                        <div class="bg-slate-50 border border-slate-200/60 px-4 py-2.5 rounded-2xl text-slate-800 text-xs font-semibold leading-relaxed text-left whitespace-pre-wrap">
                                                            <?= htmlspecialchars($resp['value']) ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <!-- Pagination Controls -->
        <?php if (!empty($totalBookings) && $totalPages > 1): ?>
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
                <?php
                $startItem = ($currentPage - 1) * $perPage + 1;
                $endItem = min($currentPage * $perPage, $totalBookings);
                ?>
                <div class="text-xs text-slate-500 font-medium">
                    Showing <strong class="text-slate-900 font-bold"><?= $startItem ?></strong> to <strong class="text-slate-900 font-bold"><?= $endItem ?></strong> of <strong class="text-slate-900 font-bold"><?= $totalBookings ?></strong> appointments
                </div>

                <div class="flex items-center gap-1.5">
                    <?php
                    $queryParams = $_GET;
                    ?>
                    
                    <!-- Previous Page -->
                    <?php if ($currentPage > 1): ?>
                        <?php
                        $queryParams['page'] = $currentPage - 1;
                        $prevUrl = APP_URL . '/bookings?' . http_build_query($queryParams);
                        ?>
                        <a href="<?= $prevUrl ?>" class="px-3.5 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 transition-all hover:border-slate-300">
                            ← Previous
                        </a>
                    <?php else: ?>
                        <button disabled class="px-3.5 py-2 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-300 cursor-not-allowed">
                            ← Previous
                        </button>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <div class="flex items-center gap-1 px-1">
                        <?php
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($totalPages, $currentPage + 2);
                        if ($startPage > 1):
                            $queryParams['page'] = 1;
                        ?>
                            <a href="<?= APP_URL . '/bookings?' . http_build_query($queryParams) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">1</a>
                            <?php if ($startPage > 2): ?>
                                <span class="text-slate-400 text-xs font-bold px-0.5">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                            <?php
                            $queryParams['page'] = $p;
                            $pUrl = APP_URL . '/bookings?' . http_build_query($queryParams);
                            if ($p === $currentPage):
                            ?>
                                <span class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-extrabold bg-slate-950 text-white shadow-sm"><?= $p ?></span>
                            <?php else: ?>
                                <a href="<?= $pUrl ?>" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors"><?= $p ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="text-slate-400 text-xs font-bold px-0.5">...</span>
                            <?php endif; ?>
                            <?php
                            $queryParams['page'] = $totalPages;
                            ?>
                            <a href="<?= APP_URL . '/bookings?' . http_build_query($queryParams) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors"><?= $totalPages ?></a>
                        <?php endif; ?>
                    </div>

                    <!-- Next Page -->
                    <?php if ($currentPage < $totalPages): ?>
                        <?php
                        $queryParams['page'] = $currentPage + 1;
                        $nextUrl = APP_URL . '/bookings?' . http_build_query($queryParams);
                        ?>
                        <a href="<?= $nextUrl ?>" class="px-3.5 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 transition-all hover:border-slate-300">
                            Next →
                        </a>
                    <?php else: ?>
                        <button disabled class="px-3.5 py-2 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-300 cursor-not-allowed">
                            Next →
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- JS for Collapsible responses and SweetAlert2 Confirmations -->
<script>
    function toggleResponses(bookingId) {
        const row = document.getElementById('responses-row-' + bookingId);
        if (row) {
            row.classList.toggle('hidden');
        }
    }

    function confirmPaymentAction(bookingId) {
        Swal.fire({
            title: 'Confirm Payment?',
            text: "Are you sure you want to mark this appointment as PAID? This will approve the booking, sync it with Google Calendar, and send confirmation emails to the client.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5', // Indigo 600
            cancelButtonColor: '#64748b',  // Slate 500
            confirmButtonText: 'Yes, confirm payment!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'rounded-3xl border border-slate-200 shadow-xl font-sans text-left'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('confirm-payment-form-' + bookingId).submit();
            }
        });
    }

    function confirmComplete(bookingId) {
        Swal.fire({
            title: 'Mark as Completed?',
            text: "Are you sure you want to mark this consultation session as completed?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669', // Emerald 600
            cancelButtonColor: '#64748b',  // Slate 500
            confirmButtonText: 'Yes, complete it!',
            cancelButtonText: 'Cancel',
            customClass: {
                popup: 'rounded-3xl border border-slate-200 shadow-xl font-sans text-left'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('complete-form-' + bookingId).submit();
            }
        });
    }

    function confirmCancel(bookingId) {
        Swal.fire({
            title: 'Cancel Appointment?',
            text: "Are you sure you want to cancel this booking? This will also remove the event from Google Calendar.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626', // Red 600
            cancelButtonColor: '#64748b',  // Slate 500
            confirmButtonText: 'Yes, cancel booking!',
            cancelButtonText: 'No, keep it',
            customClass: {
                popup: 'rounded-3xl border border-slate-200 shadow-xl font-sans text-left'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-form-' + bookingId).submit();
            }
        });
    }
</script>

<?php require_once TEMPLATES_DIR . '/layout/footer.php'; ?>
