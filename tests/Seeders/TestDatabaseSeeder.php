<?php

namespace Tests\Seeders;

use App\Models\Building;
use App\Models\Major;
use App\Models\Room;
use Database\Seeders\DemoAccountSeeder;
use Database\Seeders\DemoInventorySeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Database\Seeder;

class TestDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MasterDataSeeder::class,
        ]);

        $this->seedTestRooms();

        $this->call([
            PermissionSeeder::class,
            SuperAdminSeeder::class,
            DemoAccountSeeder::class,
            DemoInventorySeeder::class,
        ]);
    }

    private function seedTestRooms(): void
    {
        $buildings = collect(['H', 'I'])
            ->mapWithKeys(fn (string $code): array => [
                $code => Building::updateOrCreate(
                    ['code' => $code],
                    ['name' => 'Gedung '.$code, 'is_active' => true]
                ),
            ]);

        $buildings = $buildings->merge(
            Building::whereIn('code', ['G', 'H', 'I'])->get()->keyBy('code')
        );

        $majors = Major::query()->pluck('id', 'code');

        $rooms = [
            ['TP', 'G', 1, 1, true, 'Lab Teknik Pengelasan 1'],
            ['TP', 'G', 1, 5, true, 'Lab Teknik Pengelasan 2'],
            [null, 'G', 1, 3, false, 'Ruang Guru'],
            ['DKV', 'G', 2, 1, true, 'Lab Desain Komunikasi Visual 1'],
            ['DKV', 'G', 2, 2, true, 'Lab Desain Komunikasi Visual 2'],
            ['RPL', 'H', 1, 1, true, 'Lab Rekayasa Perangkat Lunak 1'],
            ['RPL', 'H', 1, 2, true, 'Lab Rekayasa Perangkat Lunak 2'],
            ['KLN', 'H', 2, 1, true, 'Lab Kuliner 1'],
            ['DKV', 'H', 2, 2, true, 'Studio Multimedia'],
            ['TKP', 'H', 2, 3, true, 'Lab Teknik Konstruksi Perumahan 1'],
            ['TKP', 'H', 2, 4, true, 'Lab Teknik Konstruksi Perumahan 2'],
            ['RPL', 'I', 1, 1, false, 'Ruang Kelas X RPL'],
            ['DKV', 'I', 1, 2, false, 'Ruang Kelas XI DKV'],
            ['KLN', 'I', 1, 3, false, 'Ruang Kelas XII Kuliner'],
            ['TP', 'I', 1, 4, false, 'Ruang Kelas X Teknik Pengelasan'],
            ['TKP', 'I', 1, 5, false, 'Ruang Kelas XI Teknik Konstruksi Perumahan'],
            [null, 'I', 1, 6, false, 'Ruang Tata Usaha'],
            [null, 'I', 1, 7, false, 'Gudang Sarana Prasarana'],
        ];

        foreach ($rooms as [$majorCode, $buildingCode, $floor, $roomNo, $isLab, $name]) {
            /** @var Building $building */
            $building = $buildings[$buildingCode];

            Room::updateOrCreate(
                ['building_id' => $building->id, 'floor' => $floor, 'room_no' => $roomNo],
                [
                    'major_id' => $majorCode !== null ? $majors[$majorCode] : null,
                    'building_letter' => $building->code,
                    'floor' => $floor,
                    'room_no' => $roomNo,
                    'is_lab' => $isLab,
                    'code' => sprintf('%s%d-%02d', $building->code, $floor, $roomNo),
                    'name' => $name,
                ]
            );
        }
    }
}
