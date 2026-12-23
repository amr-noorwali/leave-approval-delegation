<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Sign in') }} | {{ __('Delegation and approvals') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="login-page">
    <div class="login-shell">
        <aside class="login-intro">
            <div class="brand"><span class="brand-mark">{{ app()->getLocale() === 'ar' ? 'ت' : 'D' }}</span><span>{{ __('Delegation and approvals') }}</span></div>
            <div class="intro-content">
                <span class="eyebrow">{{ __('Workspace') }}</span>
                <h1>{{ __('Manage delegations and requests in one place.') }}</h1>
                <p>{{ __('Review requests and make decisions, or assign a manager to act during your absence.') }}</p>
            </div>
            <span class="intro-footer">{{ __('Leave management system') }}</span>
        </aside>
        <main class="login-main">
            <div class="login-card">
                <form class="locale-switch" method="post" action="{{ route('locale.update') }}">@csrf<label for="locale">{{ __('Language') }}</label><select id="locale" name="locale" onchange="this.form.submit()"><option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option><option value="en" @selected(app()->getLocale() === 'en')>English</option></select></form>
                <span class="eyebrow">{{ __('Welcome back') }}</span>
                <h2>{{ __('Sign in') }}</h2>
                <p class="section-description">{{ __('Enter your account details to open the dashboard.') }}</p>
                <form method="post" action="{{ route('login') }}">
                    @csrf
                    <div class="field"><label for="email">{{ __('Email address') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required placeholder="name@company.com" dir="ltr">@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
                    <div class="field"><label for="password">{{ __('Password') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required placeholder="{{ __('Enter your password') }}">@error('password')<p class="field-error">{{ $message }}</p>@enderror</div>
                    <button class="button button-primary button-full" type="submit">{{ __('Open dashboard') }}</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
