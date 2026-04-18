<?php
// app/Http/Controllers/ObserverController.php

namespace App\Http\Controllers;

use App\Models\Observation;
use App\Models\PriceReport;
use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ObserverController extends Controller
{
    public function pendingReports()
    {
        if (!Auth::user()->hasRole(['observer', 'admin'])) {
            abort(403, 'Access denied. Observer role required.');
        }

        $pendingReports = PriceReport::with(['station', 'user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        $observerStats = DB::table('observations')
            ->where('observer_id', Auth::id())
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN action = "approved" THEN 1 ELSE 0 END) as approved_count'),
                DB::raw('SUM(CASE WHEN action = "rejected" THEN 1 ELSE 0 END) as rejected_count')
            )
            ->first();

        return view('observer.pending', compact('pendingReports', 'observerStats'));
    }

    public function approve($id, Request $request)
    {
        if (!Auth::user()->hasRole(['observer', 'admin'])) {
            abort(403, 'Access denied. Observer role required.');
        }

        $report = PriceReport::with(['station', 'user'])->findOrFail($id);

        $report->status = 'approved';
        $report->verified_by = Auth::id();
        $report->verified_at = now();
        $report->save();

        Observation::create([
            'price_report_id' => $report->id,
            'observer_id'     => Auth::id(),
            'action'          => 'approved',
            'notes'           => $request->notes,
        ]);

        // ── Send price alert email to the reporter ────────────────────
        $this->sendApprovalEmail($report);

        return redirect()->back()->with('success', 'Report approved and email notification sent!');
    }

    public function reject($id, Request $request)
    {
        if (!Auth::user()->hasRole(['observer', 'admin'])) {
            abort(403, 'Access denied. Observer role required.');
        }

        $request->validate([
            'reason' => 'required|string|min:5'
        ]);

        $report = PriceReport::with(['station', 'user'])->findOrFail($id);

        $report->status      = 'rejected';
        $report->rejection_reason = $request->reason;
        $report->verified_by = Auth::id();
        $report->verified_at = now();
        $report->save();

        Observation::create([
            'price_report_id' => $report->id,
            'observer_id'     => Auth::id(),
            'action'          => 'rejected',
            'notes'           => $request->reason,
        ]);

        // ── Send rejection email to the reporter ──────────────────────
        $this->sendRejectionEmail($report, $request->reason);

        return redirect()->back()->with('success', 'Report rejected.');
    }

    // ── Private helpers ───────────────────────────────────────────────

    private function sendApprovalEmail(PriceReport $report): void
    {
        try {
            $brevo       = app(BrevoMailService::class);
            $reporter    = $report->user;
            $stationName = $report->station->name;
            $fuelType    = $report->fuel_type;
            $price       = number_format($report->price, 2);

            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: 'DM Sans', Arial, sans-serif; background: #f5f5f7; margin: 0; padding: 20px; }
                    .container { max-width: 560px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; border: 1px solid rgba(0,0,0,0.08); }
                    .header { background: linear-gradient(145deg, #001233, #0353a4); color: white; padding: 32px 28px; text-align: center; }
                    .header h1 { margin: 0 0 4px; font-size: 22px; font-weight: 600; }
                    .header p  { margin: 0; font-size: 13px; opacity: .7; }
                    .body { padding: 28px; }
                    .price-box { background: linear-gradient(135deg, #1a9e5c, #0d7a47); color: white; border-radius: 12px; padding: 20px; text-align: center; margin: 20px 0; }
                    .price-box .amount { font-size: 42px; font-weight: 700; line-height: 1; }
                    .price-box .label  { font-size: 13px; opacity: .8; margin-top: 4px; }
                    .badge { display: inline-block; background: #e6f6ee; color: #1a9e5c; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 100px; margin-bottom: 16px; }
                    .btn { display: inline-block; background: #0071e3; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; margin-top: 16px; }
                    .footer { background: #f9f9fb; padding: 20px 28px; text-align: center; font-size: 12px; color: #aeaeb2; border-top: 1px solid rgba(0,0,0,0.06); }
                    .footer a { color: #0071e3; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>BoholGas</h1>
                        <p>Fuel price intelligence for Bohol province</p>
                    </div>
                    <div class='body'>
                        <span class='badge'>Price Report Approved</span>
                        <p style='margin:0 0 8px;color:#1d1d1f;font-size:15px;'>Hi <strong>{$reporter->name}</strong>,</p>
                        <p style='color:#6e6e73;font-size:14px;margin:0 0 20px;'>Your price report has been verified by our observer team and is now live on the map.</p>
                        <div class='price-box'>
                            <div style='font-size:16px;font-weight:600;'>{$stationName}</div>
                            <div style='font-size:13px;opacity:.8;margin:2px 0 8px;'>{$fuelType}</div>
                            <div class='amount'>₱{$price}</div>
                            <div class='label'>per liter · now live</div>
                        </div>
                        <p style='color:#6e6e73;font-size:13px;text-align:center;'>Thank you for helping fellow Boholano drivers save money on fuel!</p>
                        <div style='text-align:center;'>
                            <a href='" . url('/prices/map') . "' class='btn'>View on Price Map</a>
                        </div>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " BoholGas &mdash; Bohol, Philippines</p>
                        <p><a href='" . url('/unsubscribe/' . $reporter->id) . "'>Unsubscribe</a> from price alerts</p>
                    </div>
                </div>
            </body>
            </html>
            ";

            $brevo->send(
                $reporter->email,
                $reporter->name,
                "Your price report at {$stationName} is now live — BoholGas",
                $html
            );

        } catch (\Exception $e) {
            // Log but don't crash the approval flow
            Log::error('Approval email failed', [
                'report_id' => $report->id,
                'error'     => $e->getMessage(),
            ]);
        }
    }

    private function sendRejectionEmail(PriceReport $report, string $reason): void
    {
        try {
            $brevo       = app(BrevoMailService::class);
            $reporter    = $report->user;
            $stationName = $report->station->name;

            $html = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: Arial, sans-serif; background: #f5f5f7; margin: 0; padding: 20px; }
                    .container { max-width: 560px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; border: 1px solid rgba(0,0,0,0.08); }
                    .header { background: linear-gradient(145deg, #001233, #0353a4); color: white; padding: 32px 28px; text-align: center; }
                    .header h1 { margin: 0 0 4px; font-size: 22px; font-weight: 600; }
                    .body { padding: 28px; }
                    .reason-box { background: #fce8e6; border-left: 3px solid #d93025; border-radius: 8px; padding: 14px 16px; margin: 16px 0; font-size: 14px; color: #1d1d1f; }
                    .badge { display: inline-block; background: #fce8e6; color: #d93025; font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 100px; margin-bottom: 16px; }
                    .btn { display: inline-block; background: #0071e3; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; margin-top: 16px; }
                    .footer { background: #f9f9fb; padding: 20px 28px; text-align: center; font-size: 12px; color: #aeaeb2; border-top: 1px solid rgba(0,0,0,0.06); }
                    .footer a { color: #0071e3; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>BoholGas</h1>
                        <p>Fuel price intelligence for Bohol province</p>
                    </div>
                    <div class='body'>
                        <span class='badge'>Report Not Approved</span>
                        <p style='margin:0 0 8px;color:#1d1d1f;font-size:15px;'>Hi <strong>{$reporter->name}</strong>,</p>
                        <p style='color:#6e6e73;font-size:14px;margin:0 0 16px;'>Your price report for <strong>{$stationName}</strong> could not be verified. Here is the reason:</p>
                        <div class='reason-box'>{$reason}</div>
                        <p style='color:#6e6e73;font-size:13px;margin-top:16px;'>Please try again with a clearer photo showing the price display. Tips:</p>
                        <ul style='color:#6e6e73;font-size:13px;padding-left:20px;'>
                            <li>Make sure the price digits are clearly visible</li>
                            <li>Avoid glare or shadows on the display</li>
                            <li>Include the station name or pump in the frame</li>
                        </ul>
                        <div style='text-align:center;'>
                            <a href='" . url('/report/create') . "' class='btn'>Try Reporting Again</a>
                        </div>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " BoholGas &mdash; Bohol, Philippines</p>
                        <p><a href='" . url('/unsubscribe/' . $reporter->id) . "'>Unsubscribe</a> from notifications</p>
                    </div>
                </div>
            </body>
            </html>
            ";

            $brevo->send(
                $reporter->email,
                $reporter->name,
                "Update on your price report at {$stationName} — BoholGas",
                $html
            );

        } catch (\Exception $e) {
            Log::error('Rejection email failed', [
                'report_id' => $report->id,
                'error'     => $e->getMessage(),
            ]);
        }
    }
}
