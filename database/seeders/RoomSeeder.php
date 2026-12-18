<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
public function run(): void
    {
        $rooms = [
            [
                'room_name' => 'Dewan Mutiara',
                'room_code' => 'DM',
                'description' => 'Information about Dewan Mutiara.',
                'location' => 'Kompleks Pengurusan, HPD',
                'pic_name' => 'Nurshuhaida binti Bakhtiar Azam',
                'pic_role' => 'Pembantu Tadbir (P/O) N19',
                'pic_phone' => '06-6487333 / 530',
                'is_active' => true,
            ],
            [
                'room_name' => 'Bilik Teluk Kemang',
                'room_code' => 'BTK',
                'description' => 'Information about Bilik Teluk Kemang.',
                'location' => 'Kompleks Pengurusan, HPD',
                'pic_name' => 'Saifulhisham bin Jumelan',
                'pic_role' => 'Penolong Pegawai Teknologi Maklumat',
                'pic_phone' => '06-6487333 / 528',
                'is_active' => true,
            ],
            [
                'room_name' => 'Bilik Tanjung Tuan',
                'room_code' => 'BTT',
                'description' => 'Information about Bilik Tanjung Tuan.',
                'location' => 'Kompleks Pengurusan, HPD',
                'pic_name' => 'Kashifah binti Mohd Yusop',
                'pic_role' => 'Setiausaha Pejabat',
                'pic_phone' => '06-6487333 / 242',
                'is_active' => true,
            ],
            [
                'room_name' => 'Bilik Gerakan',
                'room_code' => 'BG',
                'description' => 'Information about Bilik Gerakan.',
                'location' => 'Kompleks Pengurusan, HPD',
                'pic_name' => 'Nurshuhaida binti Bakhtiar Azam',
                'pic_role' => 'Pembantu Tadbir (P/O) N19',
                'pic_phone' => '06-6487333 / 530',
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['room_code' => $room['room_code']],
                $room
            );
        }
    }
}
