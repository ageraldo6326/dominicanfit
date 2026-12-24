<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;

test('profile page is displayed', function () {
    $this->actingAs($user = User::factory()->create());

    $this->get('/settings/profile')
        ->assertOk()
        ->assertSee('Mi ficha corporal')
        ->assertSee('Clave de acceso')
        ->assertDontSee('Platform');
});

test('users can upload and preview a profile photo', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user);

    $photo = UploadedFile::fake()->image('profile-photo.png');

    $response = Volt::test('settings.profile')
        ->set('avatar', $photo)
        ->set('avatarPositionX', 35)
        ->set('avatarPositionY', 65)
        ->call('updateProfilePhoto');

    $response->assertHasNoErrors();

    $avatarPath = $user->refresh()->profile->avatar_path;

    Storage::disk('public')->assertExists($avatarPath);
    expect($avatarPath)->toStartWith('avatars/')
        ->and(Storage::disk('public')->size($avatarPath))->toBeLessThanOrEqual(2_097_152)
        ->and($user->profile->avatar_position_x)->toBe(35)
        ->and($user->profile->avatar_position_y)->toBe(65);
});

test('profile information and physical data can be updated together', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Volt::test('settings.profile')
        ->set('name', 'Test User')
        ->set('username', 'test_user')
        ->set('email', 'test@example.com')
        ->set('displayName', 'Test Fitness')
        ->set('birthDate', '1986-01-15')
        ->set('sex', 'M')
        ->set('weightUnit', 'lb')
        ->set('heightFeet', '5')
        ->set('heightInches', '10')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    expect($user->refresh()->username)->toBe('test_user')
        ->and($user->profile->display_name)->toBe('Test Fitness')
        ->and($user->profile->weight_unit)->toBe('lb')
        ->and((float) $user->profile->height_cm)->toBe(177.8);
});

test('height unit changes preserve the canonical height before saving the body card', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'display_name' => $user->name,
        'weight_unit' => 'kg',
        'height_cm' => 175,
    ]);

    $this->actingAs($user);

    $response = Volt::test('settings.profile')
        ->set('heightUnit', 'cm');

    $response->assertSet('heightCm', '175.00')
        ->set('heightUnit', 'ft')
        ->set('heightUnit', 'cm')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();
    expect((float) $user->refresh()->profile->height_cm)->toBe(175.0)
        ->and($user->profile->weight_unit)->toBe('kg');
});

test('password can be updated from the profile page', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);

    $this->actingAs($user);

    $response = Volt::test('settings.profile')
        ->set('currentPassword', 'password')
        ->set('password', 'new-password')
        ->set('passwordConfirmation', 'new-password')
        ->call('updatePassword');

    $response->assertHasNoErrors();

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Volt::test('settings.profile')
        ->set('name', 'Test User')
        ->set('email', 'test@example.com')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->name)->toEqual('Test User');
    expect($user->email)->toEqual('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when email address is unchanged', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Volt::test('settings.profile')
        ->set('name', 'Test User')
        ->set('email', $user->email)
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('changing the email clears verification and sends a new verification email', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user);

    Volt::test('settings.profile')
        ->set('name', $user->name)
        ->set('email', ' NEW@EXAMPLE.COM ')
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    $user->refresh();

    expect($user->email)->toBe('new@example.com')
        ->and($user->email_verified_at)->toBeNull();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Volt::test('settings.delete-user-form')
        ->set('password', 'password')
        ->call('deleteUser');

    $response
        ->assertHasNoErrors()
        ->assertRedirect('/');

    expect($user->fresh())->toBeNull();
    expect(auth()->check())->toBeFalse();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Volt::test('settings.delete-user-form')
        ->set('password', 'wrong-password')
        ->call('deleteUser');

    $response->assertHasErrors(['password']);

    expect($user->fresh())->not->toBeNull();
});
