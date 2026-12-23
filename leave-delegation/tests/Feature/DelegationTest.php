<?php

namespace Tests\Feature;

use App\Models\Delegation;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DelegationTest extends TestCase
{
    use RefreshDatabase;

    private function people(): array
    {
        return [User::factory()->manager()->create(), User::factory()->manager()->create(), User::factory()->manager()->create()];
    }

    public function test_delegation_dates_and_self_are_validated(): void
    {
        [$manager, $delegate] = $this->people();
        $this->actingAs($manager)->post('/delegations', ['delegate_id' => $manager->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-15'])
            ->assertSessionHasErrors('delegate_id');
        $this->actingAs($manager)->post('/delegations', ['delegate_id' => $delegate->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-10'])
            ->assertSessionHasErrors('return_date');
        $this->actingAs($manager)->post('/delegations', ['delegate_id' => $delegate->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-09'])
            ->assertSessionHasErrors('return_date');
        $this->assertDatabaseCount('delegations', 0);
        $this->actingAs($manager)->post('/delegations', ['delegate_id' => $delegate->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-15'])
            ->assertRedirect('/');
        $this->assertDatabaseCount('delegations', 1);
    }

    public function test_delegated_request_is_visible_only_before_return_and_decisions_are_authorized(): void
    {
        [$manager, $delegate, $stranger] = $this->people();
        $request = LeaveRequest::create(['employee_name' => 'Mona', 'manager_id' => $manager->id]);
        Delegation::create(['manager_id' => $manager->id, 'delegate_id' => $delegate->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-15']);
        foreach (['2027-01-09', '2027-01-15'] as $date) {
            config(['app.test_date' => $date]);
            $this->actingAs($delegate)->get('/')->assertDontSee('Mona');
            $this->actingAs($delegate)->post("/requests/{$request->id}/decision", ['decision' => 'approved'])->assertForbidden();
            $this->actingAs($delegate)->post("/requests/{$request->id}/decision", ['decision' => 'rejected'])->assertForbidden();
        }
        foreach (['2027-01-10', '2027-01-14'] as $date) {
            config(['app.test_date' => $date]);
            $this->actingAs($delegate)->get('/')->assertSee('Mona')->assertSee('موافقة')->assertSee('رفض');
        }
        $this->actingAs($stranger)->get('/')->assertDontSee('Mona');
        $this->actingAs($stranger)->post("/requests/{$request->id}/decision", ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($stranger)->post("/requests/{$request->id}/decision", ['decision' => 'rejected'])->assertForbidden();
        $this->actingAs($manager)->get('/')->assertSee('Mona');
        $this->actingAs($delegate)->post("/requests/{$request->id}/decision", ['decision' => 'approved'])->assertRedirect('/');
        $this->assertDatabaseHas('leave_requests', ['id' => $request->id, 'status' => 'approved', 'decided_by' => $delegate->id]);
    }
}
