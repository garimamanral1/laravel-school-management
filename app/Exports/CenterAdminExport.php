<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class CenterAdminExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
     public function collection()
    {
        return User::with('center')
            ->where('role', 'center_admin')
            ->get()
            ->map(function ($user) {
                return [
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile' => $user->mobile_number,
                    'Assigned Center' => $user->center?->name ?? 'N/A',
                    'status' => $user->status ? 'Active' : 'Inactive',
                ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Mobile Number',
            'Center',
            'Status'
        ];
    }
}
