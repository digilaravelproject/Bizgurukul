<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WalletService;
use App\Repositories\WalletRepository;
use Illuminate\Support\Facades\Mail;
use App\Mail\WithdrawalApprovedMail;
use App\Exports\KotakBeneficiaryExport;
use Maatwebsite\Excel\Facades\Excel;

class PayoutController extends Controller
{
    protected WalletService $walletService;
    protected WalletRepository $walletRepo;

    public function __construct(WalletService $walletService, WalletRepository $walletRepo)
    {
        $this->walletService = $walletService;
        $this->walletRepo = $walletRepo;
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $withdrawals = $this->walletRepo->getAllWithdrawalRequests($perPage);

        if ($request->ajax()) {
            return view('admin.payouts.partials.payout_table', compact('withdrawals'))->render();
        }

        return view('admin.payouts.index', compact('withdrawals'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'required|string',
            'reference_number' => 'nullable|string',
            'payment_method' => 'required|string',
            'admin_note' => 'nullable|string',
        ]);

        try {
            $this->walletService->approveWithdrawal($id, $request->all());

            // Notify user of approval
            try {
                $withdrawal = \App\Models\WithdrawalRequest::with('user.bankDetail')->find($id);
                if ($withdrawal && $withdrawal->user) {
                    $user = $withdrawal->user;
                    $bankName = $user->bankDetail ? $user->bankDetail->bank_name : $request->input('payment_method', 'Bank Account');
                    Mail::to($user->email)->queue(new WithdrawalApprovedMail(
                        $user->name,
                        number_format($withdrawal->amount, 2),
                        $bankName
                    ));
                }
            } catch (\Throwable $ignored) {}

            return back()->with('success', 'Withdrawal approved successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string',
        ]);

        try {
            $this->walletService->rejectWithdrawal($id, $request->admin_note);
            return back()->with('success', 'Withdrawal rejected successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function earlyApproveCommission(Request $request, $id)
    {
        try {
            $this->walletService->manuallyApproveCommission($id);
            if ($request->ajax()) {
                return response()->json(['status' => true, 'message' => 'Commission manually approved and made available.']);
            }
            return back()->with('success', 'Commission manually approved and made available.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function exportKotakBeneficiaries()
    {
        return Excel::download(
            new KotakBeneficiaryExport(),
            'kotak_beneficiaries_' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function checkNew()
    {
        try {
            $latestId = \App\Models\WithdrawalRequest::max('id') ?? 0;
            return response()->json([
                'status' => true,
                'latest_id' => $latestId
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
