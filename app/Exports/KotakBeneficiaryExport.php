<?php

namespace App\Exports;

use App\Models\BankDetail;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KotakBeneficiaryExport implements FromCollection, WithHeadings, WithMapping
{
    private int $serial = 0;

    public function __construct(private array $filters = [])
    {
    }

    public function collection(): Collection
    {
        $bankStatus = ($this->filters['bank_status'] ?? 'pending') === 'verified' ? 'verified' : 'pending';
        $bankKycFilter = $this->filters['bank_kyc_status'] ?? 'all';
        $search = $this->filters['search'] ?? null;
        $startDate = $this->filters['start_date'] ?? null;
        $endDate = $this->filters['end_date'] ?? null;

        $query = BankDetail::with('user')
            ->where('status', $bankStatus)
            ->whereNotNull('account_number')
            ->where('account_number', '!=', '');

        if ($search) {
            $query->where(function ($bq) use ($search) {
                $bq->where('bank_name', 'like', "%{$search}%")
                    ->orWhere('account_number', 'like', "%{$search}%")
                    ->orWhere('account_holder_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($bankKycFilter && $bankKycFilter !== 'all') {
            if ($bankKycFilter === 'none') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('user.kyc')
                        ->orWhereHas('user.kyc', fn($kq) => $kq->where('status', 'not_submitted'));
                });
            } else {
                $query->whereHas('user.kyc', fn($kq) => $kq->where('status', $bankKycFilter));
            }
        }

        return $query->latest('id')
            ->get()
            ->unique('user_id')
            ->values();
    }

    public function headings(): array
    {
        return [
            'Sr. No.',
            'Net Banking',
            'Phone Banking',
            'Mobile Banking',
            'Type of Transaction (Funds Transfer / DD)',
            'Nick Name (upto 12 Characters)',
            'Full Name of Beneficiary (Upto 50 characters)',
            'Beneficiary A/c (For Funds Transfer)',
            'Account Type',
            'Payable Location (For DD)',
            'Address of Beneficiary',
            'Transaction Limit',
            'Day Limit',
        ];
    }

    public function map($bankDetail): array
    {
        $this->serial++;
        $user = $bankDetail->user;

        $nickName = $user?->name ? mb_substr(trim($user->name), 0, 12) : '';
        $fullName = $bankDetail->account_holder_name
            ? mb_substr(trim($bankDetail->account_holder_name), 0, 50)
            : mb_substr(trim($user?->name ?? ''), 0, 50);

        return [
            $this->serial,
            'Yes',
            '',
            '',
            'Funds Transfer',
            $nickName,
            $fullName,
            (string) ($bankDetail->account_number ?? ''),
            ucfirst(strtolower((string) ($bankDetail->account_type ?: 'Saving'))),
            '',
            '',
            500000,
            500000,
        ];
    }
}
