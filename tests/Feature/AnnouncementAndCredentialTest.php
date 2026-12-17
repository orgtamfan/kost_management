<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AnnouncementAndCredentialTest extends TestCase
{
    use RefreshDatabase;

    private function createTenantUser(string $email = 'tenant@test.local'): array
    {
        $room = Room::create([
            'name' => 'Kamar Test',
            'price' => 750000,
            'size' => '3x3 m',
            'floor' => 1,
            'status' => 'terisi',
            'facilities' => ['Kasur'],
            'has_ac' => false,
        ]);

        $user = User::create([
            'name' => 'Penghuni Test',
            'email' => $email,
            'password' => Hash::make('oldpassword123'),
            'role' => 'tenant',
        ]);

        $tenant = Tenant::create([
            'name' => 'Penghuni Test',
            'phone' => '08123456789',
            'room_id' => $room->id,
            'user_id' => $user->id,
            'contract_start' => '2026-01-01',
            'contract_end' => '2026-12-31',
        ]);

        return [$user, $tenant, $room];
    }

    private function createOwnerUser(): User
    {
        return User::create([
            'name' => 'Owner Test',
            'email' => 'owner@test.local',
            'password' => Hash::make('ownerpassword'),
            'role' => 'owner',
        ]);
    }

    public function test_owner_can_delete_announcement_and_others_remain(): void
    {
        $owner = $this->createOwnerUser();
        $ann1 = Announcement::create(['title' => 'Info 1', 'content' => 'Isi 1']);
        $ann2 = Announcement::create(['title' => 'Info 2', 'content' => 'Isi 2']);

        $response = $this->actingAs($owner)->deleteJson("/api/announcements/{$ann1->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('announcements', ['id' => $ann1->id]);
        $this->assertDatabaseHas('announcements', ['id' => $ann2->id]);
    }

    public function test_owner_deleting_invalid_announcement_returns_not_found(): void
    {
        $owner = $this->createOwnerUser();

        $this->actingAs($owner)->deleteJson('/api/announcements/999999')->assertNotFound();
    }

    public function test_tenant_cannot_delete_announcement(): void
    {
        [$tenantUser] = $this->createTenantUser();
        $ann = Announcement::create(['title' => 'Info', 'content' => 'Isi']);

        $this->actingAs($tenantUser)->deleteJson("/api/announcements/{$ann->id}")->assertForbidden();
        $this->assertDatabaseHas('announcements', ['id' => $ann->id]);
    }

    public function test_guest_cannot_delete_announcement(): void
    {
        $ann = Announcement::create(['title' => 'Info', 'content' => 'Isi']);

        $this->deleteJson("/api/announcements/{$ann->id}")->assertUnauthorized();
        $this->assertDatabaseHas('announcements', ['id' => $ann->id]);
    }

    public function test_tenant_can_update_own_email_and_keep_relations(): void
    {
        [$user, $tenant, $room] = $this->createTenantUser();

        $response = $this->actingAs($user)->patchJson('/api/my/email', [
            'email' => 'new.tenant@test.local',
            'current_password' => 'oldpassword123',
        ]);

        $response->assertOk()->assertJson(['email' => 'new.tenant@test.local']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'new.tenant@test.local']);
        $this->assertDatabaseHas('tenants', ['id' => $tenant->id, 'user_id' => $user->id, 'room_id' => $room->id]);
    }

    public function test_tenant_email_update_validations(): void
    {
        [$user] = $this->createTenantUser('first@test.local');
        User::create([
            'name' => 'Other User',
            'email' => 'taken@test.local',
            'password' => Hash::make('secret1234'),
            'role' => 'tenant',
        ]);

        // Wrong password
        $this->actingAs($user)->patchJson('/api/my/email', [
            'email' => 'valid@test.local',
            'current_password' => 'wrongpass',
        ])->assertStatus(422);

        // Duplicate email
        $this->actingAs($user)->patchJson('/api/my/email', [
            'email' => 'taken@test.local',
            'current_password' => 'oldpassword123',
        ])->assertStatus(422);

        // Invalid format
        $this->actingAs($user)->patchJson('/api/my/email', [
            'email' => 'not-an-email',
            'current_password' => 'oldpassword123',
        ])->assertStatus(422);

        // Same email handled gracefully
        $this->actingAs($user)->patchJson('/api/my/email', [
            'email' => 'first@test.local',
            'current_password' => 'oldpassword123',
        ])->assertOk();
    }

    public function test_tenant_can_update_password_and_login_with_new_password(): void
    {
        [$user] = $this->createTenantUser('pw.tenant@test.local');

        $response = $this->actingAs($user)->patchJson('/api/my/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertOk();
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));

        $this->postJson('/api/login', [
            'email' => 'pw.tenant@test.local',
            'password' => 'newpassword123',
        ])->assertOk();
    }

    public function test_tenant_password_update_validations(): void
    {
        [$user] = $this->createTenantUser();

        // Wrong current password
        $this->actingAs($user)->patchJson('/api/my/password', [
            'current_password' => 'wrongpass',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertStatus(422);

        // Too short (< 8)
        $this->actingAs($user)->patchJson('/api/my/password', [
            'current_password' => 'oldpassword123',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertStatus(422);

        // Confirmation mismatch
        $this->actingAs($user)->patchJson('/api/my/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'different123',
        ])->assertStatus(422);

        // Same as current password
        $this->actingAs($user)->patchJson('/api/my/password', [
            'current_password' => 'oldpassword123',
            'password' => 'oldpassword123',
            'password_confirmation' => 'oldpassword123',
        ])->assertStatus(422);
    }

    public function test_owner_and_guest_cannot_access_tenant_credential_endpoints(): void
    {
        $owner = $this->createOwnerUser();

        $this->patchJson('/api/my/email', [])->assertUnauthorized();
        $this->patchJson('/api/my/password', [])->assertUnauthorized();

        $this->actingAs($owner)->patchJson('/api/my/email', [
            'email' => 'owner2@test.local',
            'current_password' => 'ownerpassword',
        ])->assertForbidden();

        $this->actingAs($owner)->patchJson('/api/my/password', [
            'current_password' => 'ownerpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertForbidden();
    }
}
