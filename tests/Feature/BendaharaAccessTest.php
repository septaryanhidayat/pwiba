<?php

namespace Tests\Feature;

use App\Models\FinancialReport;
use App\Models\FinancialReportItem;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BendaharaAccessTest extends TestCase
{
    use RefreshDatabase;

    private const TEST_BENDAHARA_PASSWORD = 'SecretBendaharaTest#2026';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'auth.bendahara.password' => null,
            'auth.bendahara.password_hash' => Hash::make(self::TEST_BENDAHARA_PASSWORD),
        ]);
    }

    protected function bendaharaEmail(): string
    {
        return (string) config('auth.bendahara.email', 'bendahara@pwiba.or.id');
    }

    protected function makeBendaharaUser(): User
    {
        $user = new User;
        $user->forceFill([
            'id' => (int) config('auth.bendahara.id', 999001),
            'name' => (string) config('auth.bendahara.name', 'Bendahara PWI Banyuasin'),
            'email' => $this->bendaharaEmail(),
            'password' => (string) config('auth.bendahara.password_hash'),
        ]);
        $user->exists = false;

        return $user;
    }

    public function test_bendahara_can_login_without_existing_database_user_row_and_session_persists(): void
    {
        $this->assertDatabaseMissing('users', ['email' => $this->bendaharaEmail()]);

        $loginResponse = $this->post(route('login.post'), [
            'email' => $this->bendaharaEmail(),
            'password' => self::TEST_BENDAHARA_PASSWORD,
        ]);

        $loginResponse->assertRedirect(route('admin.financial-reports.index'));
        $this->assertAuthenticated();
        $this->assertSame($this->bendaharaEmail(), auth()->user()?->email);
        $this->assertTrue(auth()->user()?->isBendahara());
        $this->assertFalse(auth()->user()?->isAdmin());
        $this->assertDatabaseMissing('users', ['email' => $this->bendaharaEmail()]);

        $indexResponse = $this->get(route('admin.financial-reports.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Laporan Keuangan Kegiatan PWI', false);
    }

    public function test_bendahara_login_works_with_remember_me_and_logout_without_touching_database(): void
    {
        $loginResponse = $this->post(route('login.post'), [
            'email' => strtoupper($this->bendaharaEmail()),
            'password' => self::TEST_BENDAHARA_PASSWORD,
            'remember' => 'on',
        ]);

        $loginResponse->assertRedirect(route('admin.financial-reports.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseMissing('users', ['email' => $this->bendaharaEmail()]);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => $this->bendaharaEmail()]);
    }

    public function test_bendahara_login_supports_plain_env_password_override(): void
    {
        config(['auth.bendahara.password' => 'CustomEnvSecret#99']);

        $failed = $this->post(route('login.post'), [
            'email' => $this->bendaharaEmail(),
            'password' => self::TEST_BENDAHARA_PASSWORD,
        ]);

        $failed->assertSessionHasErrors('email');
        $this->assertGuest();

        $succeeded = $this->post(route('login.post'), [
            'email' => $this->bendaharaEmail(),
            'password' => 'CustomEnvSecret#99',
        ]);

        $succeeded->assertRedirect(route('admin.financial-reports.index'));
        $this->assertAuthenticated();
    }

    public function test_bendahara_login_rejects_wrong_password(): void
    {
        $response = $this->from(route('login'))->post(route('login.post'), [
            'email' => $this->bendaharaEmail(),
            'password' => 'WrongPassword123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_bendahara_login_ignores_forbidden_intended_url_and_allows_financial_intended_url(): void
    {
        $forbiddenIntended = $this->withSession(['url.intended' => route('admin.posts.index')])
            ->post(route('login.post'), [
                'email' => $this->bendaharaEmail(),
                'password' => self::TEST_BENDAHARA_PASSWORD,
            ]);

        $forbiddenIntended->assertRedirect(route('admin.financial-reports.index'));

        $this->post(route('logout'));

        $allowedIntended = $this->withSession(['url.intended' => route('admin.financial-reports.create')])
            ->post(route('login.post'), [
                'email' => $this->bendaharaEmail(),
                'password' => self::TEST_BENDAHARA_PASSWORD,
            ]);

        $allowedIntended->assertRedirect(route('admin.financial-reports.create'));
    }

    public function test_authenticated_bendahara_visiting_login_is_redirected_to_financial_reports(): void
    {
        $bendahara = $this->makeBendaharaUser();

        $response = $this->actingAs($bendahara)->get(route('login'));

        $response->assertRedirect(route('admin.financial-reports.index'));
    }

    public function test_bendahara_sidebar_and_public_navbar_only_expose_bookkeeping_navigation(): void
    {
        $bendahara = $this->makeBendaharaUser();

        $adminPage = $this->actingAs($bendahara)->get(route('admin.financial-reports.index'));
        $adminPage->assertStatus(200);
        $adminPage->assertSee('Panel Pembukuan', false);
        $adminPage->assertSee('Bendahara Aktif', false);
        $adminPage->assertSee('Laporan Keuangan', false);
        $adminPage->assertSee('Buat Laporan Baru', false);
        $adminPage->assertDontSee('CMS Berita', false);
        $adminPage->assertDontSee('Anggota & Media', false);
        $adminPage->assertDontSee('Persuratan Resmi', false);
        $adminPage->assertDontSee('Pengaturan Portal', false);
        $adminPage->assertDontSee('Notulen & Absensi', false);
        $adminPage->assertDontSee('Statistik Pengunjung', false);

        $publicHome = $this->actingAs($bendahara)->get(route('home'));
        $publicHome->assertStatus(200);
        $publicHome->assertSee('Panel Pembukuan', false);
        $publicHome->assertSee(route('admin.financial-reports.index'), false);
        $publicHome->assertDontSee('Panel Admin', false);
    }

    public function test_bendahara_can_perform_full_bookkeeping_crud_and_print(): void
    {
        $bendahara = $this->makeBendaharaUser();

        $this->actingAs($bendahara)->get(route('admin.financial-reports.index'))->assertStatus(200);
        $this->actingAs($bendahara)->get(route('admin.financial-reports.create'))->assertStatus(200);
        $this->actingAs($bendahara)->get('/admin/laporan-keuangan/create')->assertStatus(200);

        $storeResponse = $this->actingAs($bendahara)->post(route('admin.financial-reports.store'), [
            'judul_kegiatan' => 'PEMBUKUAN KAS KEGIATAN KONFERCAB PWI',
            'lanjutan_nama_kegiatan' => 'PWI KABUPATEN BANYUASIN',
            'hari_tanggal' => 'Kamis, 10 Desember 2026',
            'tempat' => 'Pangkalan Balai',
            'tempat_tanggal_ttd' => 'Pangkalan Balai, 10 Desember 2026',
            'nama_mengetahui' => 'Wardoyo, S.I.Kom',
            'jabatan_mengetahui' => 'Ketua PWI Banyuasin',
            'nama_bendahara' => 'Ridho Andi Sucipto, M.Pd',
            'jabatan_bendahara' => 'Bendahara',
            'keterangan' => 'Bukti kuitansi lengkap.',
            'penerimaan' => [
                ['tanggal' => '10/12/2026', 'uraian' => 'Saldo Kas Awal', 'jumlah' => '5.000.000'],
            ],
            'pengeluaran' => [
                ['tanggal' => '10/12/2026', 'uraian' => 'Konsumsi Rapat', 'jumlah' => '1.250.000'],
            ],
        ]);

        $storeResponse->assertRedirect(route('admin.financial-reports.index'));

        $report = FinancialReport::where('judul_kegiatan', 'PEMBUKUAN KAS KEGIATAN KONFERCAB PWI')->first();
        $this->assertNotNull($report);
        $this->assertEquals(3750000.0, (float) $report->saldo);

        $this->actingAs($bendahara)->get(route('admin.financial-reports.show', $report->id))->assertStatus(200);
        $this->actingAs($bendahara)->get(route('admin.financial-reports.edit', $report->id))->assertStatus(200);
        $this->actingAs($bendahara)->get(route('admin.financial-reports.print', $report->id))->assertStatus(200);

        $updateResponse = $this->actingAs($bendahara)->put(route('admin.financial-reports.update', $report->id), [
            'judul_kegiatan' => 'PEMBUKUAN KAS KEGIATAN KONFERCAB REVISI',
            'nama_mengetahui' => 'Wardoyo, S.I.Kom',
            'jabatan_mengetahui' => 'Ketua PWI Banyuasin',
            'nama_bendahara' => 'Ridho Andi Sucipto, M.Pd',
            'jabatan_bendahara' => 'Bendahara',
            'penerimaan' => [
                ['tanggal' => '10/12/2026', 'uraian' => 'Saldo Kas Revisi', 'jumlah' => '6.000.000'],
            ],
            'pengeluaran' => [
                ['tanggal' => '10/12/2026', 'uraian' => 'Konsumsi Rapat', 'jumlah' => '1.500.000'],
            ],
        ]);

        $updateResponse->assertRedirect(route('admin.financial-reports.index'));
        $this->assertEquals(4500000.0, (float) $report->fresh()->saldo);

        $deleteResponse = $this->actingAs($bendahara)->delete(route('admin.financial-reports.destroy', $report->id));
        $deleteResponse->assertRedirect(route('admin.financial-reports.index'));
        $this->assertDatabaseMissing('financial_reports', ['id' => $report->id]);
        $this->assertSame(0, FinancialReportItem::where('financial_report_id', $report->id)->count());
    }

    #[DataProvider('restrictedAdminRoutesProvider')]
    public function test_bendahara_is_forbidden_from_all_other_admin_modules(string $method, string $uri): void
    {
        $bendahara = $this->makeBendaharaUser();

        $response = $this->actingAs($bendahara)->call($method, $uri);

        $response->assertStatus(403);
        if ($method === 'GET') {
            $response->assertSee('Akses Dibatasi', false);
            $response->assertSee('Kembali ke Pembukuan', false);
        }
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function restrictedAdminRoutesProvider(): array
    {
        return [
            'admin root' => ['GET', '/admin'],
            'admin dashboard' => ['GET', '/admin/dashboard'],
            'analytics' => ['GET', '/admin/analitik-pengunjung'],
            'members print report' => ['GET', '/admin/laporan/cetak'],
            'members index' => ['GET', '/admin/anggota'],
            'members store' => ['POST', '/admin/anggota'],
            'members inactive' => ['GET', '/admin/anggota/tidak-aktif'],
            'members update' => ['PUT', '/admin/anggota/1'],
            'members destroy' => ['DELETE', '/admin/anggota/1'],
            'members toggle' => ['POST', '/admin/anggota/1/toggle-status'],
            'members toggle public' => ['POST', '/admin/anggota/toggle-publik'],
            'media index' => ['GET', '/admin/media'],
            'media store' => ['POST', '/admin/media'],
            'media update' => ['PUT', '/admin/media/1'],
            'media destroy' => ['DELETE', '/admin/media/1'],
            'organization index' => ['GET', '/admin/struktur-organisasi'],
            'organization store' => ['POST', '/admin/struktur-organisasi'],
            'organization update' => ['PUT', '/admin/struktur-organisasi/1'],
            'organization destroy' => ['DELETE', '/admin/struktur-organisasi/1'],
            'leaders index' => ['GET', '/admin/ketua-dari-masa-ke-masa'],
            'leaders store' => ['POST', '/admin/ketua-dari-masa-ke-masa'],
            'leaders update' => ['PUT', '/admin/ketua-dari-masa-ke-masa/1'],
            'leaders destroy' => ['DELETE', '/admin/ketua-dari-masa-ke-masa/1'],
            'leaders alias index' => ['GET', '/admin/leaders'],
            'leaders alias store' => ['POST', '/admin/leaders'],
            'leaders alias update' => ['PUT', '/admin/leaders/1'],
            'leaders alias destroy' => ['DELETE', '/admin/leaders/1'],
            'letters index' => ['GET', '/admin/surat-keluar'],
            'letters create' => ['GET', '/admin/surat-keluar/buat'],
            'letters store' => ['POST', '/admin/surat-keluar'],
            'letters convert' => ['POST', '/admin/surat-keluar/konversi'],
            'letters preview convert' => ['POST', '/admin/surat-keluar/preview-konversi'],
            'letters export docx' => ['GET', '/admin/surat-keluar/1/export-docx'],
            'letters edit' => ['GET', '/admin/surat-keluar/1/edit'],
            'letters update' => ['PUT', '/admin/surat-keluar/1'],
            'letters destroy' => ['DELETE', '/admin/surat-keluar/1'],
            'letters toggle' => ['POST', '/admin/surat-keluar/1/toggle-status'],
            'letters print' => ['GET', '/admin/surat-keluar/1/cetak'],
            'incoming letters index' => ['GET', '/admin/surat-masuk'],
            'incoming letters store' => ['POST', '/admin/surat-masuk'],
            'incoming letters update' => ['PUT', '/admin/surat-masuk/1'],
            'incoming letters destroy' => ['DELETE', '/admin/surat-masuk/1'],
            'meetings index' => ['GET', '/admin/notulen-rapat'],
            'meetings tambah' => ['GET', '/admin/notulen-rapat/tambah'],
            'meetings create' => ['GET', '/admin/notulen-rapat/create'],
            'meetings store' => ['POST', '/admin/notulen-rapat'],
            'meetings show' => ['GET', '/admin/notulen-rapat/1'],
            'meetings edit' => ['GET', '/admin/notulen-rapat/1/edit'],
            'meetings update' => ['PUT', '/admin/notulen-rapat/1'],
            'meetings destroy' => ['DELETE', '/admin/notulen-rapat/1'],
            'meetings print' => ['GET', '/admin/notulen-rapat/1/cetak'],
            'inbox index' => ['GET', '/admin/inbox'],
            'inbox show' => ['GET', '/admin/inbox/1'],
            'inbox destroy' => ['DELETE', '/admin/inbox/1'],
            'posts index' => ['GET', '/admin/berita'],
            'posts publish' => ['GET', '/admin/berita/publish'],
            'posts draft' => ['GET', '/admin/berita/draft'],
            'posts tambah' => ['GET', '/admin/berita/tambah'],
            'posts create' => ['GET', '/admin/berita/create'],
            'posts store' => ['POST', '/admin/berita'],
            'posts edit' => ['GET', '/admin/berita/1/edit'],
            'posts update' => ['PUT', '/admin/berita/1'],
            'posts destroy' => ['DELETE', '/admin/berita/1'],
            'posts toggle' => ['POST', '/admin/berita/1/toggle-publish'],
            'chairman posts index' => ['GET', '/admin/arsip-ketua'],
            'chairman posts tambah' => ['GET', '/admin/arsip-ketua/tambah'],
            'chairman posts create' => ['GET', '/admin/arsip-ketua/create'],
            'chairman posts store' => ['POST', '/admin/arsip-ketua'],
            'chairman posts edit' => ['GET', '/admin/arsip-ketua/1/edit'],
            'chairman posts update' => ['PUT', '/admin/arsip-ketua/1'],
            'chairman posts destroy' => ['DELETE', '/admin/arsip-ketua/1'],
            'chairman profile edit' => ['GET', '/admin/profil-ketua'],
            'chairman profile update' => ['POST', '/admin/profil-ketua'],
            'galleries index' => ['GET', '/admin/galeri'],
            'galleries store' => ['POST', '/admin/galeri'],
            'galleries update' => ['PUT', '/admin/galeri/1'],
            'galleries destroy' => ['DELETE', '/admin/galeri/1'],
            'video galleries index' => ['GET', '/admin/galeri-video'],
            'video galleries store' => ['POST', '/admin/galeri-video'],
            'video galleries update' => ['PUT', '/admin/galeri-video/1'],
            'video galleries destroy' => ['DELETE', '/admin/galeri-video/1'],
            'video galleries fetch info' => ['GET', '/admin/galeri-video/fetch-info'],
            'settings office' => ['GET', '/admin/pengaturan/data-pwi'],
            'settings office update' => ['POST', '/admin/pengaturan/data-pwi'],
            'settings password' => ['GET', '/admin/pengaturan/ganti-sandi'],
            'settings password update' => ['POST', '/admin/pengaturan/ganti-sandi'],
        ];
    }

    public function test_bendahara_cannot_preview_unpublished_draft_posts_while_admin_can(): void
    {
        $draft = Post::create([
            'judul' => 'Draf Rahasia Redaksi PWI',
            'slug' => 'draf-rahasia-redaksi-pwi',
            'ringkasan' => 'Ringkasan draf',
            'konten' => '<p>Konten draf internal.</p>',
            'penulis' => 'Admin PWI',
            'kategori' => 'Internal',
            'status' => 'draft',
        ]);

        $bendahara = $this->makeBendaharaUser();
        $this->actingAs($bendahara)->get(route('news.show', $draft->slug))->assertStatus(404);

        $admin = User::factory()->create(['email' => 'admin@pwiba.or.id']);
        $this->actingAs($admin)->get(route('news.show', $draft->slug))->assertStatus(200);
    }

    public function test_admin_retains_full_access_to_dashboard_and_financial_reports(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin PWI Banyuasin',
            'email' => 'admin@pwiba.or.id',
            'password' => Hash::make('AdminSecret#2026'),
        ]);

        $loginResponse = $this->post(route('login.post'), [
            'email' => 'admin@pwiba.or.id',
            'password' => 'AdminSecret#2026',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isBendahara());

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.financial-reports.index'))->assertStatus(200);
    }
}
