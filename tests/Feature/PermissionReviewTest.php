<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_cannot_delete_other_sales_lead(): void
    {
        $owner = User::factory()->create(['role' => 'sales']);
        $other = User::factory()->create(['role' => 'sales']);

        $customer = Customer::create([
            'company_name' => 'Orion',
            'pic_name' => 'Bima',
            'phone' => '0833333333',
            'email' => 'orion@example.com',
            'address' => 'Medan',
            'notes' => null,
        ]);

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'assigned_to' => $owner->id,
            'stage' => 'initial_contact',
            'potential_value' => 200000,
            'closing_reason' => null,
            'notes' => null,
        ]);

        $this->actingAs($other)->delete(route('leads.destroy', $lead))->assertForbidden();
    }

    public function test_sales_cannot_delete_quotation(): void
    {
        $sales = User::factory()->create(['role' => 'sales']);
        $customer = Customer::create([
            'company_name' => 'Atlas',
            'pic_name' => 'Rani',
            'phone' => '0844444444',
            'email' => 'atlas@example.com',
            'address' => 'Semarang',
            'notes' => null,
        ]);

        $quotation = Quotation::create([
            'quotation_number' => 'QTN-202502-0001',
            'customer_id' => $customer->id,
            'lead_id' => null,
            'created_by' => $sales->id,
            'status' => 'draft',
            'valid_until' => now()->addDays(7),
            'payment_term' => '30 days',
            'delivery_estimate' => '10 days',
            'remarks' => null,
            'subtotal' => 0,
            'discount_total' => 0,
            'tax_total' => 0,
            'grand_total' => 0,
        ]);

        $this->actingAs($sales)->delete(route('quotations.destroy', $quotation))->assertForbidden();
    }
}
