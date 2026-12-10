<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_bill_list_returns_slip_presence_without_the_slip_payload(): void
    {
        $bill = $this->createBillWithSlip();
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->getJson('/api/bills?month=2026-12')
            ->assertOk()
            ->assertJsonPath('0.id', $bill->id)
            ->assertJsonPath('0.has_slip', true)
            ->assertJsonMissingPath('0.slip');
    }

    public function test_owner_can_fetch_a_payment_slip_without_caching_it(): void
    {
        $bill = $this->createBillWithSlip();
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->getJson("/api/bills/{$bill->id}/slip")
            ->assertOk()
            ->assertJsonPath('slip', $bill->slip_data)
            ->assertHeaderContains('Cache-Control', 'private')
            ->assertHeaderContains('Cache-Control', 'no-store');
    }

    public function test_tenant_cannot_fetch_a_payment_slip(): void
    {
        $bill = $this->createBillWithSlip();
        $tenant = User::factory()->create(['role' => 'tenant']);

        $this->actingAs($tenant)
            ->getJson("/api/bills/{$bill->id}/slip")
            ->assertForbidden();
    }

    public function test_guest_cannot_fetch_a_payment_slip(): void
    {
        $bill = $this->createBillWithSlip();

        $this->getJson("/api/bills/{$bill->id}/slip")
            ->assertUnauthorized();
    }

    public function test_public_room_list_is_not_cached(): void
    {
        $this->getJson('/api/rooms')
            ->assertOk()
            ->assertHeaderContains('Cache-Control', 'no-store');
    }

    private function createBillWithSlip(): Bill
    {
        $room = Room::create([
            'name' => 'Kamar 1',
            'price' => 700000,
            'size' => '3 x 4 m',
            'floor' => 1,
        ]);
        $tenant = Tenant::create([
            'name' => 'Budi Santoso',
            'phone' => '081200000000',
            'room_id' => $room->id,
            'contract_start' => '2026-01-01',
            'contract_end' => '2027-01-01',
        ]);

        return Bill::create([
            'tenant_id' => $tenant->id,
            'month' => '2026-12',
            'amount' => 700000,
            'status' => 'pending',
            'slip_data' => 'data:image/png;base64,ZmFrZQ==',
        ]);
    }
}
