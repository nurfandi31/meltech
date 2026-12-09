<?php

namespace Database\Seeders;

use App\Models\OrganizationMember;
use Illuminate\Database\Seeder;

class OrganizationMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Prapta Suharyana, ST, M.Si',
                'position' => 'Direktur',
                'tier' => 1,
                'sort' => 1,
            ],
            [
                'name' => 'Irma Dwi Ardiyati',
                'position' => 'Admin & Keuangan',
                'tier' => 2,
                'sort' => 1,
            ],
            [
                'name' => 'Team',
                'position' => 'Tenaga Ahli',
                'tier' => 2,
                'sort' => 2,
            ],
            [
                'name' => 'Martinus Jati Kumoro, A.Md',
                'position' => 'Divisi Desain',
                'tier' => 3,
                'sort' => 1,
            ],
            [
                'name' => 'Fatka Agung, ST',
                'position' => 'Divisi Pelaksanaan',
                'tier' => 3,
                'sort' => 2,
            ],
            [
                'name' => 'Nurcahyanto, S.Kom, MM',
                'position' => 'Divisi Operasional & Marketing',
                'tier' => 3,
                'sort' => 3,
            ],
        ];

        foreach ($members as $member) {
            OrganizationMember::updateOrCreate(
                ['name' => $member['name'], 'position' => $member['position']],
                $member + ['is_active' => true]
            );
        }
    }
}
