<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CustomerRegistrationTest extends TestCase
{
    private array $form = [
        'name' => 'Rahim', 'pharmacy_name' => '=Rahim Pharmacy', 'phone' => '+880 1711-000000',
        'email' => 'rahim@example.com', 'password' => 'secret-123', 'password_confirmation' => 'secret-123',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['pharmacy.demo_mode' => false, 'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

        // only the tables these pages need; the full history expects the live database
        foreach ([
            '2014_10_12_000000_create_users_table', '2023_05_28_090500_add_login_fields_to_users_table',
            '2023_06_11_075700_create_permission_tables', '2023_06_12_013333_add_profile_photo_path_column_to_users_table',
            '2024_01_22_062127_create_company_settings_table', '2026_12_30_000001_add_customer_registration_fields',
        ] as $migration) {
            Artisan::call('migrate', ['--path' => "database/migrations/$migration.php", '--force' => true]);
        }
    }

    public function test_register_dashboard_and_login_by_phone_or_email(): void
    {
        $this->get('/register')->assertOk()->assertSee('Pharmacy Name');
        $this->post('/register', $this->form)->assertRedirect('/dashboard');

        $user = User::firstWhere('phone', '01711000000');
        $this->assertTrue($user->hasRole('customer'));
        $this->get('/dashboard')->assertOk()->assertSee('Welcome, Rahim');

        foreach (['01711000000', '+8801711000000', 'rahim@example.com'] as $login) {
            $this->post('/logout');
            $this->get('/login')->assertOk()->assertSee('Email or Phone');
            $this->post('/login', ['email' => $login, 'password' => 'secret-123'])->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($user);
        }
    }

    public function test_phone_is_required_and_unique(): void
    {
        $this->post('/register', ['phone' => ''] + $this->form)->assertSessionHasErrors('phone');
        $this->post('/register', $this->form);
        $this->post('/logout');
        $this->post('/register', ['phone' => '01711000000', 'email' => 'x@example.com'] + $this->form)
            ->assertSessionHasErrors('phone');
    }

    public function test_customer_is_blocked_from_every_staff_page(): void
    {
        $this->post('/register', $this->form);

        foreach (['/customer_registrations', '/customer_registrations/export', '/user-management/users',
            '/product/sales', '/finance/summary_report', '/product/stock_report'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_demo_mode_opens_the_software_but_not_administration(): void
    {
        $this->post('/register', $this->form);
        $user = User::firstWhere('phone', '01711000000');
        $this->assertFalse($user->can('read product'));

        config(['pharmacy.demo_mode' => true]);
        $this->assertTrue($user->can('read product'));
        $this->assertFalse($user->can('read user management'));
        $this->assertFalse($user->can('write dbbackup'));
        $this->assertNotSame(403, $this->get('/product/sales')->status());

        foreach (['/customer_registrations', '/customer_registrations/export', '/user-management/users',
            '/admin/clear-cache', '/dbbackup/our_backup_database'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/product/products', ['image' => UploadedFile::fake()->create('x.php')])->assertForbidden();
    }

    public function test_admin_sees_and_exports_only_customers(): void
    {
        $this->post('/register', $this->form);
        $this->post('/logout');

        $admin = User::create(['name' => 'Boss', 'email' => 'boss@example.com', 'password' => bcrypt('x')]);
        $admin->givePermissionTo(Permission::findOrCreate('read user management'));

        $this->actingAs($admin);
        $this->get('/customer_registrations')->assertOk()->assertSee('01711000000')->assertSee('Registered Customers');
        $csv = $this->get('/customer_registrations/export')->assertOk()->streamedContent();
        $this->assertStringContainsString('01711000000', $csv);
        $this->assertStringContainsString("'=Rahim Pharmacy", $csv);
        $this->assertStringNotContainsString('boss@example.com', $csv);
    }

    public function test_staff_without_permission_cannot_see_report(): void
    {
        $staff = User::create(['name' => 'Staff', 'email' => 's@example.com', 'password' => bcrypt('x')]);
        $this->actingAs($staff)->get('/customer_registrations')->assertForbidden();
    }
}
