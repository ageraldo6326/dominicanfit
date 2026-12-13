@if (session('status'))
    <p class="auth-status" role="status">{{ session('status') }}</p>
@endif
@if ($errors->any())
    <div class="auth-error" role="alert" id="auth-error">{{ $errors->first() }}</div>
@endif
<form class="dfp-form" wire:submit="login">
    <div class="auth-field">
        <label for="dfp-email">Correo electrónico</label>
        <div class="auth-box"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
            <input id="dfp-email" type="email" placeholder="tu@correo.com" name="email" required autocomplete="username" wire:model="email" @if($errors->has('email')) aria-invalid="true" aria-describedby="auth-error" @endif>
        </div>
    </div>
    <div class="auth-field">
        <label for="dfp-password">Contraseña</label>
        <div class="auth-box" x-data="{ visible: false }"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="16" r="1"></circle><rect x="3" y="10" width="18" height="12" rx="2"></rect><path d="M7 10V7a5 5 0 0 1 10 0v3"></path></svg>
            <input id="dfp-password" x-bind:type="visible ? 'text' : 'password'" placeholder="Tu contraseña" name="password" required autocomplete="current-password" wire:model="password" @if($errors->has('password')) aria-invalid="true" aria-describedby="auth-error" @endif>
            <x-dominicanfit.mostrar-clave-ff control="dfp-password" />
        </div>
    </div>
    <div class="auth-options">
        <label><input type="checkbox" wire:model="remember">Recordarme</label>
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
        @endif
    </div>
    <button class="auth-primary" type="submit" wire:loading.attr="disabled" wire:target="login">Iniciar sesión</button>
</form>
