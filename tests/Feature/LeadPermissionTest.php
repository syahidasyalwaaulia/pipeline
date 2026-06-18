<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_cannot_delete_lead_owned_by_other_sales(): void
    {
        $owner = User::factory()->create(['role' => 'sales']);
        $other = User::factory()->create(['role' => 'sales']);

        $customer = Customer::create([
            'company_name' => 'Owner Co',
            'pic_name' => 'PIC',
            'phone' => '0800000000',
            'email' => 'owner@example.com',
            'address' => 'Jakarta',
            'notes' => null,
        ]);

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'assigned_to' => $owner->id,
            'stage' => 'initial_contact',
            'potential_value' => 10000,
            'closing_reason' => null,
            'notes' => null,
        ]);

        $this->actingAs($other)
            ->delete(route('leads.destroy', $lead))
            ->assertForbidden();
    }

    public function test_sales_can_delete_own_lead(): void
    {
        $owner = User::factory()->create(['role' => 'sales']);

        $customer = Customer::create([
            'company_name' => 'Owner Co',
            'pic_name' => 'PIC',
            'phone' => '0800000000',
            'email' => 'owner2@example.com',
            'address' => 'Bandung',
            'notes' => null,
        ]);

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'assigned_to' => $owner->id,
            'stage' => 'initial_contact',
            'potential_value' => 20000,
            'closing_reason' => null,
            'notes' => null,
        ]);

        $this->actingAs($owner)
            ->delete(route('leads.destroy', $lead))
            ->assertRedirect(route('leads.index'));
    }
}
