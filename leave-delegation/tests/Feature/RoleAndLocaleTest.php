<?php

namespace Tests\Feature;

use App\Models\Delegation;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAndLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_managers_can_create_delegations_and_the_delegate_must_be_a_manager(): void
    {
        $manager = User::factory()->manager()->create();
        $employee = User::factory()->create();
        $delegate = User::factory()->manager()->create();
        $payload = ['delegate_id' => $delegate->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-15'];

        $this->actingAs($employee)->post(route('delegations.store'), $payload)->assertForbidden();
        $this->actingAs($manager)->post(route('delegations.store'), [...$payload, 'delegate_id' => $employee->id])->assertSessionHasErrors('delegate_id');
        $this->actingAs($manager)->post(route('delegations.store'), $payload)->assertRedirect(route('dashboard'));
        $this->assertDatabaseCount('delegations', 1);
    }

    public function test_employee_cannot_decide_even_with_a_delegation_record(): void
    {
        $manager = User::factory()->manager()->create();
        $employee = User::factory()->create();
        $leaveRequest = LeaveRequest::create(['employee_name' => 'Mona', 'manager_id' => $manager->id]);
        Delegation::create(['manager_id' => $manager->id, 'delegate_id' => $employee->id, 'start_date' => '2027-01-10', 'return_date' => '2027-01-15']);
        config(['app.test_date' => '2027-01-10']);

        $this->actingAs($employee)->get(route('dashboard'))->assertDontSee('Mona');
        $this->actingAs($employee)->post(route('requests.decide', $leaveRequest), ['decision' => 'approved'])->assertForbidden();
        $this->actingAs($employee)->post(route('requests.decide', $leaveRequest), ['decision' => 'rejected'])->assertForbidden();
        $this->assertDatabaseHas('leave_requests', ['id' => $leaveRequest->id, 'status' => 'pending']);
    }

    public function test_language_switch_changes_login_and_dashboard_direction_and_messages(): void
    {
        $manager = User::factory()->manager()->create();

        $this->get(route('login'))->assertSee('lang="ar" dir="rtl"', false)->assertSee('تسجيل الدخول');
        $this->post(route('locale.update'), ['locale' => 'en'])->assertRedirect();
        $this->get(route('login'))->assertSee('lang="en" dir="ltr"', false)->assertSee('Sign in')->assertDontSee('تسجيل الدخول');
        $this->actingAs($manager)->get(route('dashboard'))->assertSee('lang="en" dir="ltr"', false)->assertSee('Save delegation');
        $this->post(route('locale.update'), ['locale' => 'xx'])->assertSessionHasErrors('locale');
    }
}
