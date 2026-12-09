<?php

namespace App\Exports;

use App\Models\WithdrawalRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KotakBeneficiaryExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected int $rowNumber = 0;

    public function collection()
    {
        return WithdrawalRequest::where('status', 'pending')
            ->with('user.bankDetail')
            ->get()
            ->unique('user_id')
            ->filter(fn ($withdrawal) => $withdrawal->user !== null)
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
            'Payable Location (For DD)',
            'Address of Beneficiary',
            'Transaction Limit',
            'Day Limit',
        ];
    }

    public function map($withdrawal): array
    {
        $this->rowNumber++;
        $user = $withdrawal->user;
        $bankDetail = $user->bankDetail;

        $nickName = mb_substr($user->name ?? '', 0, 12);
        $fullName = mb_substr($bankDetail->account_holder_name ?? ($user->name ?? ''), 0, 50);
        $accountNumber = (string) ($bankDetail->account_number ?? '');

        return [
            $this->rowNumber,
            'Yes',
            '',
            '',
            'Funds Transfer',
            $nickName,
            $fullName,
            $accountNumber,
            '',
            '',
            500000,
            500000,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
