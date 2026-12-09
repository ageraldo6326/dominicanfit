@if (session('status'))
    <p class="dfp-status" role="status">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <div class="dfp-error" role="alert" id="dfp-error">{{ $errors->first() }}</div>
@endif
<form class="dfp-form" method="POST" action="{{ Route::has('login.store') ? route('login.store') : route('login') }}">
    @csrf
    <div class="dfp-field">
        <label for="dfp-email">Correo electrónico</label>
        <div class="dfp-input flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
            <input id="dfp-email" type="email" placeholder="tu@correo.com" name="email" required autocomplete="username" value="{{ old('email') }}" @if($errors->has('email')) aria-invalid="true" aria-describedby="dfp-error" @endif>
        </div>
    </div>
    <div class="dfp-field">
        <label for="dfp-password">Contraseña</label>
        <div class="dfp-input flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock-keyhole" aria-hidden="true"><circle cx="12" cy="16" r="1"></circle><rect x="3" y="10" width="18" height="12" rx="2"></rect><path d="M7 10V7a5 5 0 0 1 10 0v3"></path></svg>
            <input id="dfp-password" type="password" placeholder="Tu contraseña" name="password" required autocomplete="current-password"  @if($errors->has('password')) aria-invalid="true" aria-describedby="dfp-error" @endif>
        </div>
    </div>
    <div class="dfp-remember flex items-center justify-between">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="remember" value="1" @checked(old('remember'))>Recordarme</label>
        @if(Route::has('password.request'))
            <a class="dfp-link" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
        @endif
    </div>
    <button class="dfp-btn dfp-primary w-full" type="submit">Iniciar sesión</button>
</form>
