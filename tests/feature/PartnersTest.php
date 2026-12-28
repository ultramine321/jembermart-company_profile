<?php

use App\Database\Seeds\ContentSeeder;
use App\Models\PublicContentModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/** Halaman Kemitraan UMKM dan pengelolaan daftarnya di admin. */
final class PartnersTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $seed = ContentSeeder::class;
    private const PATH = 'admin/kemitraan-umkm';
    private array $roles = [];

    protected function setUp(): void
    {
        parent::setUp();
        helper(['form', 'url', 'public_site']);
        $now = gmdate('Y-m-d H:i:s');
        foreach (['super_admin', 'content_editor', 'reviewer'] as $role) {
            $this->db->table('admins')->insert(['name' => $role, 'email' => $role . '@example.test', 'role' => $role, 'password_hash' => 'x', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
            $this->roles[$role] = (int) $this->db->insertID();
        }
    }

    private function auth(string $role): self
    {
        return $this->withSession(['jembermart_admin_auth' => ['id' => $this->roles[$role], 'version' => 1, 'last_activity' => time(), 'expires' => time() + 3600], csrf_token() => csrf_hash()]);
    }

    private function submit(string $role, string $path, array $data): \CodeIgniter\Test\TestResponse
    {
        return $this->auth($role)->post($path, $data + [csrf_token() => csrf_hash()]);
    }

    private function row(string $title): array
    {
        return $this->db->table('homepage_contents')->where('title', $title)->get()->getRowArray();
    }

    public function testEditorManagesTheListShownOnThePublicPage(): void
    {
        $this->get('kemitraan-umkm')->assertSee('Daftar UMKM mitra sedang dilengkapi.');
        $first = ['title' => 'UMKM Uji <A>', 'body' => 'Keripik & sambal', 'display_order' => '2', 'is_active' => '1'];
        $this->submit('content_editor', self::PATH . '/tambah', $first)->assertRedirectTo(site_url(self::PATH));
        $this->submit('super_admin', self::PATH . '/tambah', ['title' => 'UMKM Uji B', 'display_order' => '1', 'is_active' => '1'])->assertStatus(303);
        $this->submit('super_admin', self::PATH . '/tambah', ['title' => 'UMKM Tersembunyi', 'display_order' => '0'])->assertStatus(303);
        $this->submit('super_admin', self::PATH . '/tambah', ['title' => '', 'display_order' => '0'])->assertStatus(422);

        $this->assertSame(['UMKM Uji B', 'UMKM Uji <A>'], array_column((new PublicContentModel($this->db))->partners(), 'title'));
        $html = $this->get('kemitraan-umkm')->getBody();
        $this->assertStringContainsString('UMKM Uji &lt;A&gt;', $html);
        $this->assertStringContainsString('Keripik &amp; sambal', $html);
        $this->assertStringNotContainsString('UMKM Tersembunyi', $html);

        $row = $this->row('UMKM Uji <A>');
        $edit = self::PATH . '/edit/' . $row['id'];
        $this->submit('content_editor', $edit, ['title' => 'UMKM Uji C', 'record_version' => '1'] + $first)->assertStatus(303);
        $this->submit('content_editor', $edit, ['title' => 'UMKM Lama', 'record_version' => '1'] + $first)->assertStatus(422);
        $this->assertSame($row['item_key'], $this->row('UMKM Uji C')['item_key']);
        $this->submit('content_editor', self::PATH . '/hapus/' . $row['id'], ['record_version' => '2'])->assertStatus(303);
        $this->assertSame(['UMKM Uji B'], array_column((new PublicContentModel($this->db))->partners(), 'title'));
        $this->assertSame(5, $this->db->table('admin_activity_logs')->where('entity_type', 'homepage_contents')->countAllResults());
    }

    public function testPartnersAndHomepageSectionsStaySeparate(): void
    {
        $this->submit('super_admin', self::PATH . '/tambah', ['title' => 'UMKM Terpisah', 'display_order' => '0', 'is_active' => '1'])->assertStatus(303);
        $partner = $this->row('UMKM Terpisah')['id'];
        $hero = $this->db->table('homepage_contents')->where('section_key', 'hero')->get()->getRowArray()['id'];
        $this->auth('super_admin')->get('admin/homepage/bagian')->assertDontSee('UMKM Terpisah');
        $this->assertStringNotContainsString('items[' . $hero . ']', $this->auth('super_admin')->get(self::PATH)->getBody());
        foreach (['admin/homepage/hapus' => $partner, self::PATH . '/hapus' => $hero] as $path => $id) {
            $this->submit('super_admin', $path, ['items' => [$id => '1'], 'confirm' => '1'])->assertStatus(303);
            $this->assertSame(1, $this->db->table('homepage_contents')->where('id', $id)->countAllResults());
        }
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->auth('super_admin')->get(self::PATH . '/edit/' . $hero);
    }

    public function testVendorReviewerCannotManagePartners(): void
    {
        $this->auth('reviewer')->get(self::PATH)->assertStatus(403);
        $this->submit('reviewer', self::PATH . '/tambah', ['title' => 'UMKM Ditolak', 'display_order' => '0'])->assertStatus(403);
        $this->auth('reviewer')->get('admin/dashboard')->assertDontSee('Kemitraan UMKM');
        $this->assertSame(0, $this->db->table('homepage_contents')->where('title', 'UMKM Ditolak')->countAllResults());
    }

    public function testApplicationAndStatusCheckAreOpenedFromThePartnerPage(): void
    {
        config(\Config\VendorPortal::class)->open = true;
        $this->get('pengajuan-vendor')->assertRedirectTo(url_to('public.vendor'));
        $html = $this->get('kemitraan-umkm')->getBody();
        $this->assertStringContainsString('action="' . url_to('vendor.start') . '"', $html);
        $this->assertStringContainsString('action="' . url_to('vendor.status') . '"', $html);
        $this->assertStringNotContainsString('tracking-error', $html);
        preg_match('~<nav id="public-nav".*?</nav>~s', $html, $menu);
        $this->assertStringContainsString('Kemitraan UMKM</a>', $menu[0]);
        $this->assertStringNotContainsString('Cek Status', $menu[0]);
        $this->assertStringNotContainsString('Ajukan Produk', $menu[0]);
        $this->withSession([])->get('cek-status')->assertStatus(200);
    }

    public function testNothingPublicInvitesVendorApplicationsWhileTheyAreClosed(): void
    {
        foreach (['/', 'promo', 'tentang', 'layanan', 'kemitraan-umkm'] as $path) {
            \Config\Services::resetSingle('response');
            \Config\Services::resetSingle('renderer');
            $html = $this->withSession([])->get($path)->getBody();
            foreach (['vendor-callout', 'pengajuan-vendor', 'pengajuan', 'Daftar jadi mitra', 'cek-status', 'data-vendor-guide', 'data-vendor-form'] as $hidden) {
                $this->assertStringNotContainsStringIgnoringCase($hidden, $html, $path . ': ' . $hidden);
            }
            $this->assertStringContainsString('Kemitraan UMKM</a>', $html, $path);
        }
        // Hiding the button is not enough: a direct request must not start an application either.
        $token = [csrf_token() => csrf_hash()];
        $this->withSession($token)->post('pengajuan-vendor/mulai', $token)->assertRedirectTo(url_to('public.vendor'));
        $this->assertNull(session()->get('vendor_application_draft'));
        // Vendors who already applied can still follow their application.
        $this->withSession([])->get('cek-status')->assertStatus(200);
    }
}
