<?php

namespace App\Http\Controllers;

use App\Models\Delegation;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DelegationController extends Controller
{
    private function today(): string
    {
        return config('app.test_date') ?: now()->toDateString();
    }

    public function index()
    {
        $user = Auth::user();
        $today = $this->today();
        $requests = $user->isManager() ? LeaveRequest::with('manager')->where(function ($query) use ($user, $today) {
            $query->where('manager_id', $user->id)->orWhereIn('manager_id', Delegation::query()->select('manager_id')
                ->where('delegate_id', $user->id)->whereDate('start_date', '<=', $today)->whereDate('return_date', '>', $today));
        })->orderBy('id')->get() : collect();

        return view('dashboard', [
            'requests' => $requests,
            'managers' => User::where('role', 'manager')->whereKeyNot($user->id)->orderBy('name')->get(),
            'delegations' => Delegation::with('delegate')->where('manager_id', $user->id)->latest()->get(),
            'today' => $today,
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isManager(), 403);
        $data = $request->validate([
            'delegate_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'manager'), Rule::notIn([Auth::id()])],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'return_date' => ['required', 'date_format:Y-m-d', 'after:start_date'],
        ]);
        Delegation::create(['manager_id' => Auth::id(), ...$data]);

        return redirect()->route('dashboard')->with('message', __('Delegation saved.'));
    }

    public function decide(Request $request, LeaveRequest $leaveRequest)
    {
        abort_unless($request->user()->isManager(), 403);
        $data = $request->validate(['decision' => ['required', Rule::in(['approved', 'rejected'])]]);
        $today = $this->today();
        $allowed = $leaveRequest->manager_id === Auth::id() || Delegation::where('manager_id', $leaveRequest->manager_id)
            ->where('delegate_id', Auth::id())->whereDate('start_date', '<=', $today)->whereDate('return_date', '>', $today)->exists();
        abort_unless($allowed, 403);
        abort_unless($leaveRequest->status === 'pending', 409);
        $leaveRequest->update(['status' => $data['decision'], 'decided_by' => Auth::id()]);

        return redirect()->route('dashboard')->with('message', __('Decision saved.'));
    }
}
