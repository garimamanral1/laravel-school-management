<?php

namespace App\Exports;

use App\Models\MembershipPlanSubscription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return MembershipPlanSubscription::with(['customer.user.center', 'plan'])
            ->get()
            ->map(fn($s) => [
                $s->customer?->customer_id,
                $s->customer?->user?->name,
                $s->customer?->father_name,
                $s->customer?->user?->mobile_number,
                $s->customer?->user?->email,
                $s->customer?->dob,
                $s->plan?->name,
                $s->customer?->user?->center?->name,
                $s->customer?->state,
                $s->customer?->district,
            ]);
    }

    public function headings(): array
    {
        return [
            'Customer ID',
            'Name',
            'Father Name',
            'Mobile',
            'Email',
            'DOB',
            'Plan',
            'Center',
            'State',
            'District'
        ];
    }
}