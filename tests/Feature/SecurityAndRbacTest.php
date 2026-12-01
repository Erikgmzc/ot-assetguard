<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_tecnico_cannot_access_admin_routes(): void
    {
        $tecnico = User::factory()->create(['role' => 'tecnico']);

        $this->actingAs($tecnico)->get('/assets/create')->assertForbidden();
        $this->actingAs($tecnico)->get('/audit-logs')->assertForbidden();

        $this->actingAs($tecnico)->post('/assets', [
            'name' => 'PLC Unauthorized',
            'type' => 'PLC',
            'ip_address' => '10.10.30.10',
            'location' => 'Planta 2',
            'status' => 'operativo',
        ])->assertForbidden();
    }

    public function test_admin_can_create_asset_and_audit_log_is_recorded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/assets', [
            'name' => 'Switch Core VLAN 10',
            'type' => 'Switch',
            'ip_address' => '10.10.10.25',
            'location' => 'CPD Rack 1',
            'firmware_version' => 'v17.9',
            'status' => 'operativo',
        ]);

        $response->assertRedirect(route('assets.index'));
        $this->assertDatabaseHas('assets', ['ip_address' => '10.10.10.25']);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'asset.created',
            'target_type' => 'Asset',
        ]);
    }

    public function test_invalid_or_duplicate_ipv4_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Asset::create([
            'name' => 'Existing PLC',
            'type' => 'PLC',
            'ip_address' => '10.10.20.50',
            'location' => 'Planta 1',
            'status' => 'operativo',
        ]);

        // IP inválida
        $this->actingAs($admin)->post('/assets', [
            'name' => 'Bad IP Device',
            'type' => 'PLC',
            'ip_address' => '999.999.1.1',
            'location' => 'Planta 1',
            'status' => 'operativo',
        ])->assertSessionHasErrors('ip_address');

        // IP duplicada
        $this->actingAs($admin)->post('/assets', [
            'name' => 'Duplicate IP Device',
            'type' => 'PLC',
            'ip_address' => '10.10.20.50',
            'location' => 'Planta 1',
            'status' => 'operativo',
        ])->assertSessionHasErrors('ip_address');
    }

    public function test_authenticated_user_can_export_inventory_csv_and_log_event(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/assets/export/csv');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'assets.exported',
        ]);
    }
}