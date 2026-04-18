@extends('layouts.app')

@section('title', 'Pending Reports — Observer')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span style="font-size:13px;color:var(--text-3);font-weight:500">Observer Panel</span>
                </div>
                <h1 style="font-family:var(--font-display);font-size:32px;font-weight:400;margin:0 0 4px;letter-spacing:-.02em">Pending Verification</h1>
                <p style="font-size:15px;color:var(--text-2);margin:0">Review and verify community-submitted price reports</p>
            </div>

            {{-- Observer stats badge --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:14px 20px;display:flex;gap:24px">
                <div style="text-align:center">
                    <div style="font-size:22px;font-weight:600;color:var(--green);font-family:var(--font-display)">{{ $observerStats->approved_count ?? 0 }}</div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);font-weight:600;margin-top:2px">Approved</div>
                </div>
                <div style="width:1px;background:var(--border)"></div>
                <div style="text-align:center">
                    <div style="font-size:22px;font-weight:600;color:var(--red);font-family:var(--font-display)">{{ $observerStats->rejected_count ?? 0 }}</div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);font-weight:600;margin-top:2px">Rejected</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom:80px">
    <div style="max-width:800px;margin:0 auto">

        @if($pendingReports->count() > 0)

            <div style="display:flex;flex-direction:column;gap:16px">
                @foreach($pendingReports as $report)
                <div class="report-card" id="report-{{ $report->id }}">

                    {{-- Header row --}}
                    <div class="report-card-header">
                        <div style="display:flex;align-items:center;gap:12px">
                            {{-- Petrol drop icon --}}
                            <div style="width:44px;height:44px;background:var(--blue-light);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--blue)">
                                <svg width="18" height="20" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" fill="currentColor" opacity=".3"/>
                                    <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                    <circle cx="10" cy="16" r="2.5" fill="currentColor"/>
                                </svg>
                            </div>
                            <div>
                                <div style="font-size:17px;font-weight:600;color:var(--text-1)">{{ $report->station->name }}</div>
                                <div style="font-size:13px;color:var(--text-3);margin-top:2px;display:flex;align-items:center;gap:4px">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $report->station->municipality }}
                                </div>
                            </div>
                        </div>
                        <span class="report-status-badge">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Pending
                        </span>
                    </div>

                    {{-- Content row --}}
                    <div class="report-card-body">
                        <div class="report-details-grid">
                            <div class="report-detail">
                                <div class="report-detail-label">Fuel Type</div>
                                <div class="report-detail-value">
                                    <span class="fuel-badge fuel-badge-{{ strtolower($report->fuel_type) }}">{{ $report->fuel_type }}</span>
                                </div>
                            </div>
                            <div class="report-detail">
                                <div class="report-detail-label">Reported Price</div>
                                <div class="report-detail-price">₱{{ number_format($report->price, 2) }}<span>/L</span></div>
                            </div>
                            <div class="report-detail">
                                <div class="report-detail-label">Reported By</div>
                                <div class="report-detail-value">
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="width:28px;height:28px;background:var(--blue);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600">{{ substr($report->user->name, 0, 1) }}</div>
                                        {{ $report->user->name }}
                                    </div>
                                </div>
                            </div>
                            <div class="report-detail">
                                <div class="report-detail-label">Submitted At</div>
                                <div class="report-detail-value">{{ $report->created_at->format('M d, Y · h:i A') }}</div>
                            </div>
                        </div>

                        {{-- Photo --}}
                        @if($report->photo_path)
                        <div class="report-photo-wrap">
                            <img src="{{ asset('storage/' . $report->photo_path) }}"
                                 alt="Price photo"
                                 class="report-photo"
                                 onclick="this.classList.toggle('expanded')">
                            <div style="font-size:11px;color:var(--text-3);text-align:center;margin-top:6px">Click to enlarge</div>
                        </div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="report-card-footer">
                        <button onclick="openApproveModal({{ $report->id }})" class="btn-approve">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Approve
                        </button>
                        <button onclick="openRejectModal({{ $report->id }})" class="btn-reject">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Reject
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <div style="margin-top:32px">{{ $pendingReports->links() }}</div>

        @else
            <div class="empty-verify">
                <div class="empty-verify-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
                <h3 style="font-size:20px;font-weight:600;margin:0 0 8px;color:var(--text-1)">All caught up!</h3>
                <p style="font-size:15px;color:var(--text-2);margin:0">No pending reports. Check back later for new price submissions.</p>
            </div>
        @endif

    </div>
</div>

{{-- ── Approve Modal ──────────────────────────────────────────────── --}}
<div id="approveModal" class="modal-backdrop hidden">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title-icon modal-title-icon-green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div>
                <h3 class="modal-title">Approve Report</h3>
                <p class="modal-subtitle">This price will be published to the live feed</p>
            </div>
        </div>
        <form id="approveForm" method="POST">
            @csrf
            <div class="modal-field">
                <label class="modal-label">Notes <span style="color:var(--text-3)">(optional)</span></label>
                <textarea name="notes" class="modal-textarea" rows="3" placeholder="Add any notes for this approval..."></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModals()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-green">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Confirm Approve
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── Reject Modal ─────────────────────────────────────────────────── --}}
<div id="rejectModal" class="modal-backdrop hidden">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title-icon modal-title-icon-red">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </div>
            <div>
                <h3 class="modal-title">Reject Report</h3>
                <p class="modal-subtitle">Please provide a reason for rejection</p>
            </div>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            <div class="modal-field">
                <label class="modal-label">Reason <span style="color:var(--red)">*</span></label>
                <textarea name="reason" class="modal-textarea" rows="3" placeholder="e.g. Photo is blurry, price not visible..." required></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="closeModals()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-red">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Confirm Reject
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* ── Report card ─────────────────────────────────────────────── */
.report-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: box-shadow .2s;
}
.report-card:hover { box-shadow: var(--shadow); }
.report-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
    background: var(--surface-2);
}
.report-status-badge {
    display: flex; align-items: center; gap: 6px;
    background: var(--amber-light); color: var(--amber);
    font-size: 12px; font-weight: 600;
    padding: 5px 10px; border-radius: 100px;
}
.report-card-body {
    padding: 20px;
    display: flex; gap: 20px;
}
.report-details-grid {
    flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
}
.report-detail {}
.report-detail-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-3); margin-bottom: 5px; }
.report-detail-value { font-size: 14px; font-weight: 500; color: var(--text-1); }
.report-detail-price { font-family: var(--font-display); font-size: 26px; color: var(--green); }
.report-detail-price span { font-family: var(--font-sans); font-size: 13px; color: var(--text-3); font-weight: 400; }
.report-photo-wrap { flex-shrink: 0; }
.report-photo {
    width: 120px; height: 120px; object-fit: cover;
    border-radius: var(--radius);
    cursor: zoom-in;
    transition: transform .2s, width .3s, height .3s;
    border: 1px solid var(--border);
}
.report-photo.expanded { width: 240px; height: 240px; cursor: zoom-out; }
.report-card-footer {
    display: flex; gap: 10px;
    padding: 14px 20px;
    border-top: 1px solid var(--border);
    background: var(--surface-2);
}
.btn-approve {
    display: flex; align-items: center; gap: 7px;
    padding: 9px 20px;
    background: var(--green-light); color: var(--green);
    border: 1px solid rgba(26,158,92,.2);
    border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 600;
    font-family: var(--font-sans); cursor: pointer;
    transition: background .15s, transform .1s;
}
.btn-approve:hover { background: #c5edda; }
.btn-approve:active { transform: scale(.98); }
.btn-reject {
    display: flex; align-items: center; gap: 7px;
    padding: 9px 20px;
    background: var(--red-light); color: var(--red);
    border: 1px solid rgba(217,48,37,.15);
    border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 600;
    font-family: var(--font-sans); cursor: pointer;
    transition: background .15s, transform .1s;
}
.btn-reject:hover { background: #fad4d2; }
.btn-reject:active { transform: scale(.98); }

/* Fuel type badges */
.fuel-badge { display: inline-block; font-size: 12px; font-weight: 600; border-radius: 100px; padding: 3px 10px; }
.fuel-badge-diesel  { background: var(--green-light); color: var(--green); }
.fuel-badge-regular { background: var(--blue-light); color: var(--blue); }
.fuel-badge-premium { background: var(--purple-light); color: var(--purple); }

/* Empty state */
.empty-verify {
    text-align: center;
    padding: 80px 32px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
}
.empty-verify-icon {
    width: 72px; height: 72px;
    background: var(--green-light); color: var(--green);
    border-radius: var(--radius-lg);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
}

/* Modal */
.modal-backdrop {
    position: fixed; inset: 0;
    background: rgba(0,0,0,.4);
    backdrop-filter: blur(4px);
    z-index: 500;
    display: flex; align-items: center; justify-content: center;
    padding: 24px;
}
.modal-backdrop.hidden { display: none; }
.modal-box {
    background: var(--surface);
    border-radius: var(--radius-xl);
    width: 100%; max-width: 440px;
    box-shadow: var(--shadow-xl);
    border: 1px solid var(--border-md);
    overflow: hidden;
    animation: modalIn .2s cubic-bezier(.4,0,.2,1);
}
@keyframes modalIn { from { opacity:0; transform: scale(.95) translateY(8px); } to { opacity:1; transform:none; } }
.modal-header {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 22px 22px 18px;
    border-bottom: 1px solid var(--border);
}
.modal-title-icon {
    width: 40px; height: 40px; border-radius: var(--radius);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.modal-title-icon-green { background: var(--green-light); color: var(--green); }
.modal-title-icon-red   { background: var(--red-light); color: var(--red); }
.modal-title    { font-size: 17px; font-weight: 600; margin: 0 0 3px; color: var(--text-1); }
.modal-subtitle { font-size: 13px; color: var(--text-3); margin: 0; }
.modal-field { padding: 18px 22px 0; }
.modal-label { display: block; font-size: 13px; font-weight: 500; color: var(--text-2); margin-bottom: 8px; }
.modal-textarea {
    width: 100%; padding: 10px 12px;
    border: 1px solid var(--border-md);
    border-radius: var(--radius-sm);
    font-family: var(--font-sans); font-size: 14px; color: var(--text-1);
    background: var(--surface);
    resize: vertical; min-height: 88px;
    transition: border-color .15s, box-shadow .15s;
}
.modal-textarea:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px rgba(0,113,227,.12); }
.modal-actions {
    display: flex; gap: 10px; justify-content: flex-end;
    padding: 16px 22px 20px;
}
.btn-green { background: var(--green); color: white; }
.btn-green:hover { background: #0d7a47; }
.btn-red { background: var(--red); color: white; }
.btn-red:hover { background: #b52920; }

@media (max-width: 600px) {
    .report-card-body { flex-direction: column; }
    .report-photo { width: 100%; height: 200px; }
    .report-photo.expanded { width: 100%; height: 300px; }
    .report-details-grid { grid-template-columns: 1fr 1fr; }
}
</style>

<script>
function openApproveModal(reportId) {
    document.getElementById('approveForm').action = '/observer/approve/' + reportId;
    document.getElementById('approveModal').classList.remove('hidden');
}
function openRejectModal(reportId) {
    document.getElementById('rejectForm').action = '/observer/reject/' + reportId;
    document.getElementById('rejectModal').classList.remove('hidden');
}
function closeModals() {
    document.getElementById('approveModal').classList.add('hidden');
    document.getElementById('rejectModal').classList.add('hidden');
}
// Close on backdrop click
document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', e => { if (e.target === backdrop) closeModals(); });
});
// Close on Escape
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });
</script>

@endsection
