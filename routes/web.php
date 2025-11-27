<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\MonitoringController as MainMonitoringController;
use App\Http\Controllers\Admin\LaporanController;

use App\Http\Controllers\Admin\Master\JenisPelanggaranController;
use App\Http\Controllers\Admin\Master\JenisPrestasiController;

use App\Http\Controllers\Admin\Master\KelasController;
use App\Http\Controllers\Admin\Master\SiswaController;
use App\Http\Controllers\Admin\Master\GuruController;
use App\Http\Controllers\Admin\Master\TahunAjaranController;




// Admin & Kesiswaan Routes
Route::middleware(['role:admin,kesiswaan'])->group(function () {
    Route::get('/index', [IndexController::class, 'index']);
    Route::get('/user', [UserController::class, 'user']);
    Route::post('/user', [UserController::class, 'store']);
    Route::put('/user/{id}', [UserController::class, 'update']);
    Route::delete('/user/{id}', [UserController::class, 'destroy']);

    Route::get('/monitoring', [MonitoringController::class, 'monitoring']);

    Route::get('/backup', [\App\Http\Controllers\Admin\BackupController::class, 'index']);
    Route::post('/backup/create', [\App\Http\Controllers\Admin\BackupController::class, 'backup']);
    Route::post('/backup/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore']);
    Route::get('/backup/download/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'download']);
    Route::delete('/backup/delete/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'delete']);
});

// Admin Only - Laporan Excel
Route::middleware(['role:admin'])->group(function () {
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanAdminController::class, 'index']);
    Route::post('/laporan/generate', [\App\Http\Controllers\Admin\LaporanAdminController::class, 'generate']);
});

// Admin Only Routes
Route::middleware(['role:admin'])->prefix('admin')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index']);
});

// Monitoring Routes (Admin, Kepsek, Kesiswaan) - READ ONLY
Route::middleware(['role:admin,kepsek,kesiswaan'])->prefix('monitoring')->group(function () {
    Route::get('/', [MainMonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('/siswa/{id}', [MainMonitoringController::class, 'show'])->name('monitoring.show');
});

// Admin Only - Delete Verified Data
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::delete('/data/pelanggaran/{id}', [\App\Http\Controllers\Admin\DataController::class, 'deletePelanggaran']);
    Route::delete('/data/prestasi/{id}', [\App\Http\Controllers\Admin\DataController::class, 'deletePrestasi']);
    Route::delete('/konseling/{id}', [\App\Http\Controllers\Admin\KonselingController::class, 'destroy']);
});

// Monitoring Detail Routes (Direct Access)
Route::middleware(['role:admin,kepsek,kesiswaan'])->group(function () {
    Route::get('/pelanggaran_siswa', [\App\Http\Controllers\MonitoringDetailController::class, 'pelanggaran']);
    Route::get('/prestasi_siswa', [\App\Http\Controllers\MonitoringDetailController::class, 'prestasi']);
    Route::get('/sanksi_siswa', [\App\Http\Controllers\Admin\SanksiController::class, 'index']);
    Route::get('/konseling_siswa', [\App\Http\Controllers\MonitoringDetailController::class, 'konseling']);
    Route::get('/pelaksanaan_sanksi', [\App\Http\Controllers\MonitoringDetailController::class, 'pelaksanaanSanksi']);
});

// Update Sanksi - Kesiswaan Only
Route::middleware(['role:kesiswaan'])->group(function () {
    Route::put('/sanksi_siswa/{id}', [\App\Http\Controllers\Admin\SanksiController::class, 'update']);
});

// Delete Sanksi - Admin Only
Route::middleware(['role:admin'])->group(function () {
    Route::delete('/sanksi_siswa/{id}', [\App\Http\Controllers\Admin\SanksiController::class, 'destroy']);
});

Route::get('/jenis_pelanggaran', [JenisPelanggaranController::class, 'jenis_pelanggaran']);
Route::post('/jenis_pelanggaran', [JenisPelanggaranController::class, 'store']);
Route::put('/jenis_pelanggaran/{id}', [JenisPelanggaranController::class, 'update']);
Route::delete('/jenis_pelanggaran/{id}', [JenisPelanggaranController::class, 'destroy']);

Route::get('/jenis_prestasi', [JenisPrestasiController::class, 'jenis_prestasi']);
Route::post('/jenis_prestasi', [JenisPrestasiController::class, 'store']);
Route::put('/jenis_prestasi/{id}', [JenisPrestasiController::class, 'update']);
Route::delete('/jenis_prestasi/{id}', [JenisPrestasiController::class, 'destroy']);



Route::get('/kelas', [KelasController::class, 'kelas']);
Route::post('/kelas', [KelasController::class, 'store']);
Route::put('/kelas/{id}', [KelasController::class, 'update']);
Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);

Route::get('/siswa', [SiswaController::class, 'siswa']);
Route::post('/siswa', [SiswaController::class, 'store']);
Route::put('/siswa/{id}', [SiswaController::class, 'update']);
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);

Route::get('/guru', [GuruController::class, 'guru']);
Route::post('/guru', [GuruController::class, 'store']);
Route::put('/guru/{id}', [GuruController::class, 'update']);
Route::delete('/guru/{id}', [GuruController::class, 'destroy']);

Route::get('/tahun_ajaran', [TahunAjaranController::class, 'tahun_ajaran']);
Route::post('/tahun_ajaran', [TahunAjaranController::class, 'store']);
Route::put('/tahun_ajaran/{id}', [TahunAjaranController::class, 'update']);
Route::delete('/tahun_ajaran/{id}', [TahunAjaranController::class, 'destroy']);

Route::get('/orangtua', [\App\Http\Controllers\Admin\Master\OrangtuaController::class, 'orangtua']);
Route::post('/orangtua', [\App\Http\Controllers\Admin\Master\OrangtuaController::class, 'store']);
Route::put('/orangtua/{id}', [\App\Http\Controllers\Admin\Master\OrangtuaController::class, 'update']);
Route::delete('/orangtua/{id}', [\App\Http\Controllers\Admin\Master\OrangtuaController::class, 'destroy']);





// Routes untuk Guru
Route::middleware(['role:guru'])->prefix('guru')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Guru\IndexController::class, 'index']);
    Route::get('/pelanggaran', [\App\Http\Controllers\Guru\PelanggaranController::class, 'pelanggaran']);
    Route::post('/pelanggaran', [\App\Http\Controllers\Guru\PelanggaranController::class, 'store']);
    Route::get('/siswa', [\App\Http\Controllers\Guru\SiswaController::class, 'index']);
    Route::get('/messages', [\App\Http\Controllers\Guru\MessageController::class, 'index'])->name('guru.messages');
    Route::post('/messages/send', [\App\Http\Controllers\Guru\MessageController::class, 'send'])->middleware('message.access');
    Route::get('/laporan', [\App\Http\Controllers\Guru\LaporanController::class, 'laporan']);
    Route::get('/laporan-excel', [\App\Http\Controllers\Guru\LaporanGuruController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\Guru\LaporanGuruController::class, 'generate']);
    Route::get('/profile', [\App\Http\Controllers\Guru\ProfileController::class, 'index']);
});

// Routes untuk BK
Route::middleware(['role:bk'])->prefix('bk')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\BK\DashboardController::class, 'index']);
    Route::get('/bimbingan', [\App\Http\Controllers\BK\BimbinganController::class, 'index']);
    Route::post('/bimbingan', [\App\Http\Controllers\BK\BimbinganController::class, 'store']);
    Route::put('/bimbingan/{id}', [\App\Http\Controllers\BK\BimbinganController::class, 'update']);
    Route::delete('/bimbingan/{id}', [\App\Http\Controllers\BK\BimbinganController::class, 'destroy']);
    Route::get('/history', [\App\Http\Controllers\BK\HistoryController::class, 'index']);
    Route::get('/sanksi', [\App\Http\Controllers\BK\PelaksanaanSanksiController::class, 'index']);
    Route::get('/sanksi/{id}', [\App\Http\Controllers\BK\PelaksanaanSanksiController::class, 'show']);
    Route::post('/sanksi/{sanksi_id}/pelaksanaan', [\App\Http\Controllers\BK\PelaksanaanSanksiController::class, 'storePelaksanaan']);
    Route::put('/sanksi/pelaksanaan/{id}', [\App\Http\Controllers\BK\PelaksanaanSanksiController::class, 'updatePelaksanaan']);
    Route::get('/laporan', [\App\Http\Controllers\BK\LaporanController::class, 'index']);
    Route::post('/laporan/generate', [\App\Http\Controllers\BK\LaporanController::class, 'generate']);
    Route::get('/laporan-excel', [\App\Http\Controllers\BK\LaporanBKController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\BK\LaporanBKController::class, 'generate']);
    Route::get('/profile', [\App\Http\Controllers\BK\ProfileController::class, 'index']);
});

// Routes untuk Kesiswaan
Route::middleware(['role:kesiswaan'])->prefix('kesiswaan')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Kesiswaan\DashboardController::class, 'index']);
    Route::get('/pelanggaran', [\App\Http\Controllers\Kesiswaan\PelanggaranController::class, 'index'])->name('kesiswaan.pelanggaran');
    Route::post('/pelanggaran', [\App\Http\Controllers\Kesiswaan\PelanggaranController::class, 'store'])->name('kesiswaan.pelanggaran.store');
    Route::get('/prestasi', [\App\Http\Controllers\Kesiswaan\PrestasiController::class, 'index'])->name('kesiswaan.prestasi');
    Route::post('/prestasi', [\App\Http\Controllers\Kesiswaan\PrestasiController::class, 'store'])->name('kesiswaan.prestasi.store');
    Route::get('/verifikasi', [\App\Http\Controllers\Kesiswaan\VerifikasiController::class, 'index'])->name('kesiswaan.verifikasi');
    Route::post('/verifikasi/pelanggaran/{id}', [\App\Http\Controllers\Kesiswaan\VerifikasiController::class, 'verifikasiPelanggaran']);
    Route::post('/verifikasi/prestasi/{id}', [\App\Http\Controllers\Kesiswaan\VerifikasiController::class, 'verifikasiPrestasi']);
    Route::get('/history', [\App\Http\Controllers\Kesiswaan\HistoryController::class, 'historySendiri']);
    Route::get('/history-all', [\App\Http\Controllers\Kesiswaan\HistoryController::class, 'historyAll']);
    Route::get('/monitoring', [\App\Http\Controllers\Kesiswaan\MonitoringController::class, 'index'])->name('kesiswaan.monitoring');
    Route::get('/monitoring/{id}', [\App\Http\Controllers\Kesiswaan\MonitoringController::class, 'show'])->name('kesiswaan.monitoring.show');
    Route::post('/monitoring/catatan/{pelanggaran}', [\App\Http\Controllers\Kesiswaan\MonitoringController::class, 'addCatatan'])->name('kesiswaan.monitoring.add-catatan');
    Route::delete('/monitoring/catatan/{id}', [\App\Http\Controllers\Kesiswaan\MonitoringController::class, 'deleteCatatan'])->name('kesiswaan.monitoring.delete-catatan');
    Route::get('/laporan', [\App\Http\Controllers\Kesiswaan\LaporanController::class, 'index']);
    Route::post('/laporan/generate', [\App\Http\Controllers\Kesiswaan\LaporanController::class, 'generate']);
    Route::get('/laporan-excel', [\App\Http\Controllers\Kesiswaan\LaporanKesiswaanController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\Kesiswaan\LaporanKesiswaanController::class, 'generate']);
    Route::get('/profile', [\App\Http\Controllers\Kesiswaan\ProfileController::class, 'index']);
});

// Routes untuk Ortu
Route::middleware(['role:ortu', 'ortu.access'])->prefix('ortu')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Ortu\DashboardController::class, 'index']);
    Route::get('/notifikasi', [\App\Http\Controllers\Ortu\NotifikasiController::class, 'index']);
    Route::get('/messages', [\App\Http\Controllers\Ortu\MessageController::class, 'index'])->name('ortu.messages');
    Route::post('/messages/send', [\App\Http\Controllers\Ortu\MessageController::class, 'send'])->middleware('message.access');
    Route::get('/progress', [\App\Http\Controllers\Ortu\ProgressController::class, 'index']);
    Route::get('/laporan', [\App\Http\Controllers\Ortu\LaporanController::class, 'index']);
    Route::post('/laporan/generate', [\App\Http\Controllers\Ortu\LaporanController::class, 'generate']);
    Route::get('/siswa/pelanggaran', [\App\Http\Controllers\Ortu\SiswaController::class, 'pelanggaran']);
    Route::get('/siswa/prestasi', [\App\Http\Controllers\Ortu\SiswaController::class, 'prestasi']);
    Route::get('/profile', [\App\Http\Controllers\Ortu\ProfileController::class, 'index']);
});

// Routes untuk Siswa
Route::middleware(['role:siswa', 'siswa.access'])->prefix('siswa')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Siswa\DashboardController::class, 'index']);
    Route::get('/violation', [\App\Http\Controllers\Siswa\ViolationController::class, 'index'])->name('siswa.violation');
    Route::get('/achievement', [\App\Http\Controllers\Siswa\AchievementController::class, 'index'])->name('siswa.achievement');
    Route::get('/sanction', [\App\Http\Controllers\Siswa\SanctionController::class, 'index'])->name('siswa.sanction');
    Route::get('/personal', [\App\Http\Controllers\Siswa\PersonalController::class, 'index'])->name('siswa.personal');

    Route::post('/laporan/generate', [\App\Http\Controllers\Siswa\LaporanController::class, 'generate']);
    Route::get('/laporan-excel', [\App\Http\Controllers\Siswa\LaporanSiswaController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\Siswa\LaporanSiswaController::class, 'generate']);
});

// Routes untuk Kepsek
Route::middleware(['role:kepsek'])->prefix('kepsek')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Kepsek\DashboardController::class, 'index']);
    Route::get('/data', [\App\Http\Controllers\Kepsek\DataController::class, 'index']);
    Route::get('/sanction-monitor', [\App\Http\Controllers\Kepsek\SanctionMonitorController::class, 'index']);
    Route::get('/analytics', [\App\Http\Controllers\Kepsek\AnalyticsController::class, 'index']);
    Route::get('/laporan', [\App\Http\Controllers\Kepsek\LaporanController::class, 'index']);
    Route::post('/laporan/generate', [\App\Http\Controllers\Kepsek\LaporanController::class, 'generate']);
    Route::get('/laporan-excel', [\App\Http\Controllers\Kepsek\LaporanKepsekController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\Kepsek\LaporanKepsekController::class, 'generate']);
    Route::get('/profile', [\App\Http\Controllers\Kepsek\ProfileController::class, 'index']);
});

// Routes untuk Wali Kelas
Route::middleware(['role:wali'])->prefix('wali')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Wali\IndexController::class, 'index']);
    Route::get('/siswa', [\App\Http\Controllers\Wali\SiswaController::class, 'index']);
    Route::get('/siswa/{id}', [\App\Http\Controllers\Wali\SiswaController::class, 'detail']);
    Route::get('/pelanggaran', [\App\Http\Controllers\Wali\PelanggaranController::class, 'index']);
    Route::post('/pelanggaran', [\App\Http\Controllers\Wali\PelanggaranController::class, 'store']);
    Route::get('/messages', [\App\Http\Controllers\Wali\MessageController::class, 'index'])->name('wali.messages');
    Route::post('/messages/send', [\App\Http\Controllers\Wali\MessageController::class, 'send'])->middleware('message.access');
    Route::get('/laporan', [\App\Http\Controllers\Wali\LaporanController::class, 'laporan']);
    Route::post('/laporan/generate', [\App\Http\Controllers\Wali\LaporanController::class, 'generatePDF']);
    Route::get('/laporan-excel', [\App\Http\Controllers\Wali\LaporanWaliController::class, 'index']);
    Route::post('/laporan-excel/generate', [\App\Http\Controllers\Wali\LaporanWaliController::class, 'generate']);
    Route::get('/profile', [\App\Http\Controllers\Wali\ProfileController::class, 'index']);
});

// Profile Route (All authenticated users)
Route::middleware(['auth'])->get('/profile', [\App\Http\Controllers\ProfileController::class, 'index']);

// Auth Routes
Route::get('/', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm']);
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout']);
