<?php

use App\Http\Controllers\DelegationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::post('/locale', function (Request $request) {
    $data = $request->validate(['locale' => ['required', Rule::in(['ar', 'en'])]]);
    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');

Route::get('/login', fn () => view('login'))->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
    if (! Auth::attempt($credentials)) {
        return back()->withErrors(['email' => __('Invalid credentials.')]);
    }
    $request->session()->regenerate();

    return redirect()->route('dashboard');
});
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/', [DelegationController::class, 'index'])->name('dashboard');
    Route::post('/delegations', [DelegationController::class, 'store'])->name('delegations.store');
    Route::post('/requests/{leaveRequest}/decision', [DelegationController::class, 'decide'])->name('requests.decide');
});
