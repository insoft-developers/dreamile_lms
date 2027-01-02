<?php

namespace App\Exports;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MahasiswaExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?string $search;

    public function __construct(?string $search = null)
    {
        $this->search = $search;
    }

    public function query(): Builder
    {
        return Customer::query()
            ->leftJoin(
                'dc_student_accounts as accounts',
                'customers.id',
                '=',
                'accounts.customer_id'
            )
            ->where('customers.status', 'deal')
            ->when($this->search, function ($query) {
                $search = trim($this->search);

                $query->where(function ($q) use ($search) {
                    $q->where('customers.fullname', 'like', "%{$search}%")
                        ->orWhere('customers.email', 'like', "%{$search}%")
                        ->orWhere('customers.phone_number', 'like', "%{$search}%")
                        ->orWhere('customers.school_from', 'like', "%{$search}%")
                        ->orWhere('accounts.email', 'like', "%{$search}%");
                });
            })
            ->select(
                'customers.id',
                'customers.fullname',
                'customers.email',
                'customers.phone_number',
                'customers.school_from',
                'customers.class',
                'customers.major',
                'accounts.email as login_email',
                'accounts.is_active as account_active'
            )
            ->orderBy('customers.fullname');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'Email',
            'No. Telepon',
            'Asal Sekolah',
            'Kelas',
            'Jurusan',
            'Email Login',
            'Status Akun',
        ];
    }

    public function map($student): array
    {
        static $number = 0;
        $number++;

        return [
            $number,
            $student->fullname,
            $student->email,
            $student->phone_number,
            $student->school_from,
            $student->class,
            $student->major,
            $student->login_email,
            $student->account_active === null
                ? 'Belum memiliki akun'
                : ($student->account_active ? 'Aktif' : 'Nonaktif'),
        ];
    }
}
