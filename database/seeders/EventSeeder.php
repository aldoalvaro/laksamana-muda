<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'nama_event' => 'Acoustic Night with Local Artists',
                'deskripsi' => 'Nikmati malam yang penuh dengan musik akustik dari musisi lokal berbakat. Gratis untuk semua pengunjung!',
                'lokasi' => 'Laksamana Muda Cafe - Indoor Stage',
                'tanggal_mulai' => Carbon::now()->addDays(3),
                'tanggal_selesai' => Carbon::now()->addDays(3),
                'tipe_event' => 'music',
            ],
            [
                'nama_event' => 'Coffee Tasting Workshop',
                'deskripsi' => 'Belajar tentang berbagai jenis kopi, teknik brewing, dan cara merasakan notes dalam kopi. Dipandu oleh barista profesional.',
                'lokasi' => 'Laksamana Muda Cafe - Main Hall',
                'tanggal_mulai' => Carbon::now()->addDays(7),
                'tanggal_selesai' => Carbon::now()->addDays(7),
                'tipe_event' => 'workshop',
            ],
            [
                'nama_event' => 'Live Jazz Performance',
                'deskripsi' => 'Malam jazz yang menenangkan dengan band jazz ternama kota Pekanbaru. Reservasi direkomendasikan.',
                'lokasi' => 'Laksamana Muda Cafe - Outdoor Stage',
                'tanggal_mulai' => Carbon::now()->addDays(10),
                'tanggal_selesai' => Carbon::now()->addDays(10),
                'tipe_event' => 'music',
            ],
            [
                'nama_event' => 'Art Exhibition - Local Painters',
                'deskripsi' => 'Pameran seni dari pelukis lokal Pekanbaru. Karya seni dapat dibeli dan dikoleksi.',
                'lokasi' => 'Laksamana Muda Cafe - Gallery Space',
                'tanggal_mulai' => Carbon::now()->addDays(5),
                'tanggal_selesai' => Carbon::now()->addDays(12),
                'tipe_event' => 'art',
            ],
            [
                'nama_event' => 'Open Mic Night',
                'deskripsi' => 'Kesempatan untuk tampil di panggung! Daftar di tempat untuk perform (musik, puisi, stand-up comedy, dll)',
                'lokasi' => 'Laksamana Muda Cafe - Indoor Stage',
                'tanggal_mulai' => Carbon::now()->addDays(14),
                'tanggal_selesai' => Carbon::now()->addDays(14),
                'tipe_event' => 'music',
            ],
            [
                'nama_event' => 'Board Games Tournament',
                'deskripsi' => 'Turnamen board games dengan hadiah menarik. Berbagai permainan tersedia: Catur, Uno, Monopoly, dan lainnya.',
                'lokasi' => 'Laksamana Muda Cafe - Game Zone',
                'tanggal_mulai' => Carbon::now()->addDays(6),
                'tanggal_selesai' => Carbon::now()->addDays(6),
                'tipe_event' => 'sport',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
