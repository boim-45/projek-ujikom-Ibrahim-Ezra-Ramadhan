<?php

namespace App\Helpers;

class SanksiHelper
{
    public static function getSanksiByPoin($totalPoin)
    {
        if ($totalPoin >= 1 && $totalPoin <= 5) {
            return [
                'kategori' => 'Ringan',
                'jenis_sanksi' => 'Dicatat dan Konseling',
                'deskripsi_sanksi' => 'Siswa dicatat dalam buku pelanggaran dan wajib mengikuti konseling dengan guru BK',
                'durasi_hari' => null
            ];
        } elseif ($totalPoin >= 6 && $totalPoin <= 10) {
            return [
                'kategori' => 'Sedang',
                'jenis_sanksi' => 'Peringatan Lisan',
                'deskripsi_sanksi' => 'Siswa diberikan peringatan lisan oleh wali kelas atau guru BK',
                'durasi_hari' => null
            ];
        } elseif ($totalPoin >= 11 && $totalPoin <= 15) {
            return [
                'kategori' => 'Sedang',
                'jenis_sanksi' => 'Peringatan Tertulis',
                'deskripsi_sanksi' => 'Siswa diberikan surat peringatan tertulis dan orang tua diberitahu',
                'durasi_hari' => null
            ];
        } elseif ($totalPoin >= 16 && $totalPoin <= 20) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Panggilan Orang Tua dengan Perjanjian Siswa',
                'deskripsi_sanksi' => 'Orang tua dipanggil ke sekolah dan membuat perjanjian dengan siswa di atas materai',
                'durasi_hari' => null
            ];
        } elseif ($totalPoin >= 21 && $totalPoin <= 25) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Perjanjian Orang Tua',
                'deskripsi_sanksi' => 'Orang tua membuat perjanjian tertulis di atas materai untuk pembinaan siswa',
                'durasi_hari' => null
            ];
        } elseif ($totalPoin >= 26 && $totalPoin <= 30) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Diskors 3 Hari',
                'deskripsi_sanksi' => 'Siswa diskors dari sekolah selama 3 hari dan wajib mengikuti pembinaan',
                'durasi_hari' => 3
            ];
        } elseif ($totalPoin >= 31 && $totalPoin <= 35) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Diskors 7 Hari',
                'deskripsi_sanksi' => 'Siswa diskors dari sekolah selama 7 hari dan wajib mengikuti pembinaan',
                'durasi_hari' => 7
            ];
        } elseif ($totalPoin >= 36 && $totalPoin <= 40) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Diserahkan kepada Orang Tua (2 Minggu)',
                'deskripsi_sanksi' => 'Siswa diserahkan kepada orang tua untuk dibina di rumah selama 2 minggu',
                'durasi_hari' => 14
            ];
        } elseif ($totalPoin >= 41 && $totalPoin <= 90) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Diserahkan kepada Orang Tua (1 Bulan)',
                'deskripsi_sanksi' => 'Siswa diserahkan kepada orang tua untuk dibina di rumah selama 1 bulan',
                'durasi_hari' => 30
            ];
        } elseif ($totalPoin >= 91 && $totalPoin <= 100) {
            return [
                'kategori' => 'Berat',
                'jenis_sanksi' => 'Dikeluarkan',
                'deskripsi_sanksi' => 'Siswa dikeluarkan dari sekolah karena telah mencapai batas maksimal pelanggaran',
                'durasi_hari' => null
            ];
        }
        
        return null;
    }
}