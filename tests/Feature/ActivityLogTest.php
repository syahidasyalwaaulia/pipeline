<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_activity_logs_created_updated_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $payload = [
            'company_name' => 'Acme Corp',
            'pic_name' => 'Aji',
            'phone' => '08123456789',
            'email' => 'acme@example.com',
            'address' => 'Jakarta',
            'notes' => 'Catatan',
        ];

        $this->actingAs($admin)->post(route('customers.store'), $payload)->assertRedirect();
        $customer = Customer::firstOrFail();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'subject_type' => 'customer',
            'subject_id' => $customer->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)->put(route('customers.update', $customer), array_merge($payload, [
            'company_name' => 'Acme Updated',
        ]))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'subject_type' => 'customer',
            'subject_id' => $customer->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)->delete(route('customers.destroy', $customer))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'subject_type' => 'customer',
            'subject_id' => $customer->id,
            'user_id' => $admin->id,
        ]);
    }

    public function test_lead_activity_logs_created_updated_deleted(): void
    {
        $sales = User::factory()->create(['role' => 'sales']);
        $customer = Customer::create([
            'company_name' => 'Nova',
            'pic_name' => 'Mira',
            'phone' => '0811111111',
            'email' => 'nova@example.com',
            'address' => 'Bandung',
            'notes' => null,
        ]);

        $payload = [
            'customer_id' => $customer->id,
            'assigned_to' => $sales->id,
            'stage' => 'initial_contact',
            'potential_value' => 150000,
            'closing_reason' => null,
            'notes' => 'Catatan',
        ];

        $this->actingAs($sales)->post(route('leads.store'), $payload)->assertRedirect();
        $lead = Lead::firstOrFail();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'subject_type' => 'lead',
            'subject_id' => $lead->id,
            'user_id' => $sales->id,
        ]);

        $this->actingAs($sales)->put(route('leads.update', $lead), array_merge($payload, [
            'stage' => 'needs_analysis',
        ]))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'subject_type' => 'lead',
            'subject_id' => $lead->id,
            'user_id' => $sales->id,
        ]);

        $this->actingAs($sales)->delete(route('leads.destroy', $lead))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'subject_type' => 'lead',
            'subject_id' => $lead->id,
            'user_id' => $sales->id,
        ]);
    }

    public function test_quotation_activity_logs_created_updated_deleted(): void
    {
        $sales = User::factory()->create(['role' => 'sales']);
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'company_name' => 'Nimbus',
            'pic_name' => 'Dewi',
            'phone' => '0822222222',
            'email' => 'nimbus@example.com',
            'address' => 'Surabaya',
            'notes' => null,
        ]);

        $payload = [
            'customer_id' => $customer->id,
            'lead_id' => null,
            'valid_until' => now()->addDays(10)->format('Y-m-d'),
            'payment_term' => '30 days',
            'delivery_estimate' => '14 days',
            'remarks' => 'Catatan',
        ];

        $this->actingAs($sales)->post(route('quotations.store'), $payload)->assertRedirect();
        $quotation = Quotation::firstOrFail();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'created',
            'subject_type' => 'quotation',
            'subject_id' => $quotation->id,
            'user_id' => $sales->id,
        ]);

        $this->actingAs($sales)->put(route('quotations.update', $quotation), array_merge($payload, [
            'remarks' => 'Update',
        ]))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'updated',
            'subject_type' => 'quotation',
            'subject_id' => $quotation->id,
            'user_id' => $sales->id,
        ]);

        $this->actingAs($admin)->delete(route('quotations.destroy', $quotation))->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'deleted',
            'subject_type' => 'quotation',
            'subject_id' => $quotation->id,
            'user_id' => $admin->id,
        ]);
    }
}
