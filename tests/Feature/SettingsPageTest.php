<?php

use App\Filament\Pages\Settings;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

it('saves the main settings', function (): void {
    $user = User::factory()->create();
    $user->givePermissionTo(Permission::findOrCreate('View:Settings', 'web'));
    $this->actingAs($user->refresh());

    $texts = ['uz' => 'Sarlavha', 'ru' => 'Заголовок', 'en' => 'Title'];

    Livewire::test(Settings::class)
        ->fillForm(['seo' => ['title' => $texts, 'description' => $texts]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(settings('seo.title.ru'))->toBe('Заголовок')
        ->and(DB::table('settings')->where('key', 'seo.title.ru')->value('value'))->toBeJson();
});

it('opens the main settings only with the permission', function (): void {
    $user = User::factory()->create()->refresh();

    $this->actingAs($user)->get(Settings::getUrl())->assertForbidden();

    $user->givePermissionTo(Permission::findOrCreate('View:Settings', 'web'));

    $this->get(Settings::getUrl())->assertOk();
});
