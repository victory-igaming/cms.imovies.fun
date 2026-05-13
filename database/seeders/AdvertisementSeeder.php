<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Advertisement;

class AdvertisementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                "title" => "Premium Julli Ad",
                "videoUrl" => "/ads/ad1.mp4",
                "duration" => "10",
                "category" => 1,
                "status" => 1,
            ],
            [
                "title" => "aviator new updated",
                "videoUrl" => "/ads/ad2.mp4",
                "duration" => "28",
                "category" => 1,
                "status" => 1,
            ],
            [
                "title" => "chickyrun new",
                "videoUrl" => "/ads/ad3.mp4",
                "duration" => "21",
                "category" => 1,
                "status" => 1,
            ],
            [
                "title" => "rummy new",
                "videoUrl" => "/ads/ad4.mp4",
                "duration" => "29",
                "category" => 1,
                "status" => 1,
            ]
        ];

        foreach ($data as $item) {
            Advertisement::create($item);
        }
    }
}
