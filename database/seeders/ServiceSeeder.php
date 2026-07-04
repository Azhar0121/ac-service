<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            [
                'name' => 'Cuci AC',
                'slug' => 'cuci-ac',
                'image' => 'service1.jpg',
                'short_description' => 'Membersihkan unit indoor dan outdoor agar AC kembali dingin serta hemat listrik.',
                'description' => 'Layanan cuci AC meliputi pembersihan evaporator, blower, filter, kondensor, pengecekan saluran pembuangan, dan pengujian performa pendinginan setelah proses selesai.',
                'starting_price' => 75000,
                'icon' => 'bi-wind',
                'display_order' => 1,
            ],

            [
                'name' => 'Servis AC',
                'slug' => 'servis-ac',
                'image' => 'service2.jpg',
                'short_description' => 'Pemeriksaan dan perbaikan kerusakan AC oleh teknisi berpengalaman.',
                'description' => 'Meliputi pemeriksaan menyeluruh terhadap komponen AC, identifikasi kerusakan, perbaikan, serta pengujian agar unit kembali berfungsi optimal.',
                'starting_price' => 150000,
                'icon' => 'bi-tools',
                'display_order' => 2,
            ],

            [
                'name' => 'Isi Freon',
                'slug' => 'isi-freon',
                'image' => 'service3.jpg',
                'short_description' => 'Pengisian freon sesuai jenis AC untuk menjaga performa pendinginan.',
                'description' => 'Pengisian freon dilakukan menggunakan alat standar dan disesuaikan dengan tipe refrigeran pada AC agar performa pendinginan tetap maksimal.',
                'starting_price' => 200000,
                'icon' => 'bi-droplet-half',
                'display_order' => 3,
            ],

            [
                'name' => 'Bongkar & Pasang AC',
                'slug' => 'bongkar-pasang-ac',
                'image' => 'service4.jpg',
                'short_description' => 'Layanan bongkar, pindah lokasi, dan pemasangan kembali secara aman.',
                'description' => 'Melayani pembongkaran AC, pemindahan ke lokasi baru, serta pemasangan kembali dengan memperhatikan keamanan instalasi dan kualitas hasil pekerjaan.',
                'starting_price' => 350000,
                'icon' => 'bi-arrow-left-right',
                'display_order' => 4,
            ],

            [
                'name' => 'Instalasi AC Baru',
                'slug' => 'instalasi-ac-baru',
                'image' => 'service5.jpg',
                'short_description' => 'Pemasangan AC baru untuk rumah, kantor, apartemen, dan tempat usaha.',
                'description' => 'Pemasangan AC baru dilakukan oleh teknisi berpengalaman dengan memperhatikan posisi unit, jalur pipa, instalasi listrik, dan uji coba sistem.',
                'starting_price' => 400000,
                'icon' => 'bi-building-add',
                'display_order' => 5,
            ],

            [
                'name' => 'Maintenance Berkala',
                'slug' => 'maintenance-berkala',
                'image' => 'service6.jpg',
                'short_description' => 'Perawatan rutin agar AC tetap bekerja optimal dan memiliki umur pakai lebih lama.',
                'description' => 'Maintenance berkala meliputi inspeksi, pembersihan, pengecekan tekanan freon, kelistrikan, serta pengujian performa untuk menjaga AC tetap dalam kondisi terbaik.',
                'starting_price' => 100000,
                'icon' => 'bi-calendar-check',
                'display_order' => 6,
            ]

        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                [
                    'slug' => $service['slug']
                ],

                [
                    'name' => $service['name'],
                    'image' => $service['image'],
                    'short_description' => $service['short_description'],
                    'description' => $service['description'],
                    'starting_price' => $service['starting_price'],
                    'is_active' => true,
                    'icon' => $service['icon'],
                    'display_order' => $service['display_order'],
                ]

            );

        }
    }
}