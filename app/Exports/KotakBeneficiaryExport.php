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

    public function collection(): Collection
    {
        $rows = BankDetail::with('user')
            ->where('status', 'pending')
            ->whereNull('kotak_exported_at')
            ->whereNotNull('account_number')
            ->where('account_number', '!=', '')
            ->orderBy('id', 'asc')
            ->get()
            ->unique('user_id')
            ->values();

        if ($rows->isNotEmpty()) {
            BankDetail::whereIn('id', $rows->pluck('id'))
                ->update(['kotak_exported_at' => now()]);
        }

        return $rows;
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
            '',
            '',
            500000,
            500000,
        ];
    }
}
