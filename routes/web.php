<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ChairmanPostController;
use App\Http\Controllers\Admin\ChairmanProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinancialReportController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\IncomingLetterController;
use App\Http\Controllers\Admin\LeaderController;
use App\Http\Controllers\Admin\LetterController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MeetingMinuteController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VideoGalleryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChairmanArchiveController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Frontend Portal)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/berita', [PublicController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/struktur-organisasi', [PublicController::class, 'organization'])->name('organization.public');
Route::get('/ketua-dari-masa-ke-masa', [PublicController::class, 'leaders'])->name('leaders.public');
Route::get('/anggota', [PublicController::class, 'members'])->name('members.public');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery.public');
Route::get('/galeri-video', [PublicController::class, 'videoGallery'])->name('gallery.videos');
Route::get('/cctv', [PublicController::class, 'cctv'])->name('cctv.public');
Route::post('/kontak/kirim', [PublicController::class, 'storeInbox'])->name('inbox.store')->middleware('throttle:10,1');
Route::get('/verifikasi-surat/{hash}', [PublicController::class, 'verifyLetter'])->name('letter.verify');

// Halaman Khusus: Arsip Karya Tulisan & Profil Ketua (Akses Langsung: /wardoyo)
Route::get('/wardoyo', [ChairmanArchiveController::class, 'index'])->name('chairman.archive.index');
Route::get('/wardoyo/{slug}', [ChairmanArchiveController::class, 'show'])->name('chairman.archive.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Management Information System (MIS Admin Dashboard)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Modul Pembukuan / Laporan Keuangan Kegiatan PWI (Admin & Bendahara)
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::get('/laporan-keuangan', [FinancialReportController::class, 'index'])->name('financial-reports.index');
        Route::get('/laporan-keuangan/tambah', [FinancialReportController::class, 'create'])->name('financial-reports.create');
        Route::get('/laporan-keuangan/create', [FinancialReportController::class, 'create']);
        Route::post('/laporan-keuangan', [FinancialReportController::class, 'store'])->name('financial-reports.store');
        Route::get('/laporan-keuangan/{id}', [FinancialReportController::class, 'show'])->name('financial-reports.show');
        Route::get('/laporan-keuangan/{id}/edit', [FinancialReportController::class, 'edit'])->name('financial-reports.edit');
        Route::put('/laporan-keuangan/{id}', [FinancialReportController::class, 'update'])->name('financial-reports.update');
        Route::delete('/laporan-keuangan/{id}', [FinancialReportController::class, 'destroy'])->name('financial-reports.destroy');
        Route::get('/laporan-keuangan/{id}/cetak', [FinancialReportController::class, 'print'])->name('financial-reports.print');
    });

    // Seluruh Modul Lainnya (Khusus Administrator)
    Route::middleware('role:admin')->group(function () {
        // Dashboard & Laporan
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/analitik-pengunjung', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/laporan/cetak', [DashboardController::class, 'printReport'])->name('members.print-report');

        // Modul Anggota
        Route::get('/anggota', [MemberController::class, 'index'])->name('members.index');
        Route::post('/anggota', [MemberController::class, 'store'])->name('members.store');
        Route::get('/anggota/tidak-aktif', [MemberController::class, 'inactive'])->name('members.inactive');
        Route::put('/anggota/{id}', [MemberController::class, 'update'])->name('members.update');
        Route::delete('/anggota/{id}', [MemberController::class, 'destroy'])->name('members.destroy');
        Route::post('/anggota/{id}/toggle-status', [MemberController::class, 'toggleStatus'])->name('members.toggle');
        Route::post('/anggota/toggle-publik', [MemberController::class, 'togglePublicDirectory'])->name('members.toggle-public');

        // Modul Media
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{id}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Modul Struktur Organisasi
        Route::get('/struktur-organisasi', [OrganizationController::class, 'index'])->name('organization.index');
        Route::post('/struktur-organisasi', [OrganizationController::class, 'store'])->name('organization.store');
        Route::put('/struktur-organisasi/{id}', [OrganizationController::class, 'update'])->name('organization.update');
        Route::delete('/struktur-organisasi/{id}', [OrganizationController::class, 'destroy'])->name('organization.destroy');

        // Modul Ketua Dari Masa ke Masa
        Route::get('/ketua-dari-masa-ke-masa', [LeaderController::class, 'index'])->name('leaders.index');
        Route::post('/ketua-dari-masa-ke-masa', [LeaderController::class, 'store'])->name('leaders.store');
        Route::match(['put', 'post'], '/ketua-dari-masa-ke-masa/{leader}', [LeaderController::class, 'update'])->name('leaders.update');
        Route::delete('/ketua-dari-masa-ke-masa/{leader}', [LeaderController::class, 'destroy'])->name('leaders.destroy');
        Route::get('/ketua-dari-masa-ke-masa/{leader}', function () {
            return redirect()->route('admin.leaders.index');
        });

        // Aliases for /admin/leaders (Prevent 404 when form submits or navigated directly)
        Route::get('/leaders', [LeaderController::class, 'index']);
        Route::post('/leaders', [LeaderController::class, 'store']);
        Route::match(['put', 'post'], '/leaders/{leader}', [LeaderController::class, 'update']);
        Route::delete('/leaders/{leader}', [LeaderController::class, 'destroy']);
        Route::get('/leaders/{leader}', function () {
            return redirect()->route('admin.leaders.index');
        });

        // Modul Surat Keluar (Administrasi)
        Route::get('/surat-keluar', [LetterController::class, 'index'])->name('letters.index');
        Route::get('/surat-keluar/buat', [LetterController::class, 'create'])->name('letters.create');
        Route::post('/surat-keluar', [LetterController::class, 'store'])->name('letters.store');
        Route::post('/surat-keluar/konversi', [LetterController::class, 'convertAndStore'])->name('letters.convert');
        Route::post('/surat-keluar/preview-konversi', [LetterController::class, 'previewConvert'])->name('letters.preview_convert');
        Route::get('/surat-keluar/{id}/export-docx', [LetterController::class, 'exportDocx'])->name('letters.export_docx');
        Route::get('/surat-keluar/{id}/edit', [LetterController::class, 'edit'])->name('letters.edit');
        Route::put('/surat-keluar/{id}', [LetterController::class, 'update'])->name('letters.update');
        Route::delete('/surat-keluar/{id}', [LetterController::class, 'destroy'])->name('letters.destroy');
        Route::post('/surat-keluar/{id}/toggle-status', [LetterController::class, 'toggleStatus'])->name('letters.toggle');
        Route::get('/surat-keluar/{id}/cetak', [LetterController::class, 'print'])->name('letters.print');

        // Modul Surat Masuk (Administrasi)
        Route::get('/surat-masuk', [IncomingLetterController::class, 'index'])->name('incoming-letters.index');
        Route::post('/surat-masuk', [IncomingLetterController::class, 'store'])->name('incoming-letters.store');
        Route::put('/surat-masuk/{id}', [IncomingLetterController::class, 'update'])->name('incoming-letters.update');
        Route::delete('/surat-masuk/{id}', [IncomingLetterController::class, 'destroy'])->name('incoming-letters.destroy');

        // Modul Notulen Rapat & Absensi (Fitur Baru PRD v2.0)
        Route::get('/notulen-rapat', [MeetingMinuteController::class, 'index'])->name('meetings.index');
        Route::get('/notulen-rapat/tambah', [MeetingMinuteController::class, 'create'])->name('meetings.create');
        Route::get('/notulen-rapat/create', [MeetingMinuteController::class, 'create']);
        Route::post('/notulen-rapat', [MeetingMinuteController::class, 'store'])->name('meetings.store');
        Route::get('/notulen-rapat/{id}', [MeetingMinuteController::class, 'show'])->name('meetings.show');
        Route::get('/notulen-rapat/{id}/edit', [MeetingMinuteController::class, 'edit'])->name('meetings.edit');
        Route::put('/notulen-rapat/{id}', [MeetingMinuteController::class, 'update'])->name('meetings.update');
        Route::delete('/notulen-rapat/{id}', [MeetingMinuteController::class, 'destroy'])->name('meetings.destroy');
        Route::get('/notulen-rapat/{id}/cetak', [MeetingMinuteController::class, 'print'])->name('meetings.print');

        // Modul Buku Tamu / Inbox
        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::get('/inbox/{id}', [InboxController::class, 'show'])->name('inbox.show');
        Route::delete('/inbox/{id}', [InboxController::class, 'destroy'])->name('inbox.destroy');

        // Modul CMS Berita
        Route::get('/berita', [PostController::class, 'publishIndex'])->name('posts.index');
        Route::get('/berita/publish', [PostController::class, 'publishIndex'])->name('posts.publish');
        Route::get('/berita/draft', [PostController::class, 'draftIndex'])->name('posts.draft');
        Route::get('/berita/tambah', [PostController::class, 'create'])->name('posts.create');
        Route::get('/berita/create', [PostController::class, 'create']);
        Route::post('/berita', [PostController::class, 'store'])->name('posts.store');
        Route::get('/berita/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/berita/{id}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/berita/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::post('/berita/{id}/toggle-publish', [PostController::class, 'togglePublish'])->name('posts.toggle');

        // Modul Arsip Karya Ketua (Wardoyo)
        Route::get('/arsip-ketua', [ChairmanPostController::class, 'index'])->name('chairman_posts.index');
        Route::get('/arsip-ketua/tambah', [ChairmanPostController::class, 'create'])->name('chairman_posts.create');
        Route::get('/arsip-ketua/create', [ChairmanPostController::class, 'create']);
        Route::post('/arsip-ketua', [ChairmanPostController::class, 'store'])->name('chairman_posts.store');
        Route::get('/arsip-ketua/{id}/edit', [ChairmanPostController::class, 'edit'])->name('chairman_posts.edit');
        Route::put('/arsip-ketua/{id}', [ChairmanPostController::class, 'update'])->name('chairman_posts.update');
        Route::delete('/arsip-ketua/{id}', [ChairmanPostController::class, 'destroy'])->name('chairman_posts.destroy');

        // Modul Profil & Portofolio Ketua
        Route::get('/profil-ketua', [ChairmanProfileController::class, 'edit'])->name('chairman_profile.edit');
        Route::post('/profil-ketua', [ChairmanProfileController::class, 'update'])->name('chairman_profile.update');

        // Modul Galeri Foto
        Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
        Route::post('/galeri', [GalleryController::class, 'store'])->name('galleries.store');
        Route::put('/galeri/{id}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galeri/{id}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        // Modul Galeri Video (YouTube)
        Route::get('/galeri-video', [VideoGalleryController::class, 'index'])->name('video_galleries.index');
        Route::post('/galeri-video', [VideoGalleryController::class, 'store'])->name('video_galleries.store');
        Route::put('/galeri-video/{id}', [VideoGalleryController::class, 'update'])->name('video_galleries.update');
        Route::delete('/galeri-video/{id}', [VideoGalleryController::class, 'destroy'])->name('video_galleries.destroy');
        Route::get('/galeri-video/fetch-info', [VideoGalleryController::class, 'fetchInfo'])->name('video_galleries.fetch_info');

        // Modul Pengaturan
        Route::get('/pengaturan/data-pwi', [SettingController::class, 'office'])->name('settings.office');
        Route::post('/pengaturan/data-pwi', [SettingController::class, 'updateOffice'])->name('settings.office.update');
        Route::get('/pengaturan/ganti-sandi', [SettingController::class, 'password'])->name('settings.password');
        Route::post('/pengaturan/ganti-sandi', [SettingController::class, 'updatePassword'])->name('settings.password.update');
    });
});
