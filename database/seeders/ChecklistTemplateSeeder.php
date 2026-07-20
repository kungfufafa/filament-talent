<?php

namespace Database\Seeders;

use App\Enums\ChecklistType;
use App\Models\ChecklistTemplate;
use Illuminate\Database\Seeder;

class ChecklistTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $in = ChecklistTemplate::query()->firstOrCreate(
            ['name' => 'Default Onboarding IN', 'type' => ChecklistType::In],
            ['company_id' => null, 'is_active' => true],
        );

        if ($in->items()->count() === 0) {
            $inItems = [
                ['section' => 'RECRUITMENT', 'label' => 'CV'],
                ['section' => 'RECRUITMENT', 'label' => 'Application Form'],
                ['section' => 'RECRUITMENT', 'label' => 'Hasil Psikotest'],
                ['section' => 'RECRUITMENT', 'label' => 'Form Interview User'],
                ['section' => 'RECRUITMENT', 'label' => 'Background Check'],
                ['section' => 'RECRUITMENT', 'label' => 'Offering Letter'],
                ['section' => 'PERSONALIA', 'label' => 'SPK (PKWT)'],
                ['section' => 'PERSONALIA', 'label' => 'SPK (PKWTT)'],
                ['section' => 'PERSONALIA', 'label' => 'NDA'],
                ['section' => 'PERSONALIA', 'label' => 'Update Karyawan IN'],
                ['section' => 'PERSONALIA', 'label' => 'Input Data ke Talenta'],
                ['section' => 'TRAINING', 'label' => 'Company Culture'],
                ['section' => 'TRAINING', 'label' => 'On-boarding Karyawan Baru'],
                ['section' => 'GA', 'label' => 'ID Card / Assets'],
            ];

            foreach ($inItems as $index => $item) {
                $in->items()->create([
                    ...$item,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        $out = ChecklistTemplate::query()->firstOrCreate(
            ['name' => 'Default Offboarding OUT', 'type' => ChecklistType::Out],
            ['company_id' => null, 'is_active' => true],
        );

        if ($out->items()->count() === 0) {
            $outItems = [
                ['section' => 'PERSONALIA', 'label' => 'Update Karyawan OUT'],
                ['section' => 'PERSONALIA', 'label' => 'Cek Loan Karyawan'],
                ['section' => 'PERSONALIA', 'label' => 'Cek Cicilan Karyawan'],
                ['section' => 'PERSONALIA', 'label' => 'Exit Clearance Form'],
                ['section' => 'PERSONALIA', 'label' => 'Update Talenta'],
                ['section' => 'PERSONALIA', 'label' => 'Paklaring'],
                ['section' => 'GA', 'label' => 'Asset HP'],
                ['section' => 'GA', 'label' => 'Asset Laptop'],
                ['section' => 'GA', 'label' => 'Asset Lainnya'],
                ['section' => 'GA', 'label' => 'ID Card'],
                ['section' => 'GA', 'label' => 'Akses Parkir'],
                ['section' => 'BUSDEV', 'label' => 'Penonaktifan Email User'],
                ['section' => 'BUSDEV', 'label' => 'Update Struktur Organisasi'],
            ];

            foreach ($outItems as $index => $item) {
                $out->items()->create([
                    ...$item,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
