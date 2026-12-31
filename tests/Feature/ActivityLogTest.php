<?php

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\Activities\Widgets\ActivityOverviewWidget;
use App\Filament\Resources\Activities\Widgets\ActivityTrendChartWidget;
use App\Filament\Resources\Activities\Widgets\HighRiskActionsChartWidget;
use App\Filament\Resources\Activities\Widgets\TopEventsChartWidget;
use App\Filament\Resources\Activities\Widgets\TopUsersChartWidget;
use App\Models\SiteSettings;
use App\Models\User;
use Filament\Facades\Filament;
use Livewire\Livewire;
use MrAdder\FilamentLogger\Support\ActivityReviewLink;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    $this->withoutVite();
    Filament::setCurrentPanel('admin');
});

function activityViewer(string ...$permissions): User
{
    $user = User::factory()->create();

    foreach (['ViewAny:Activity', 'View:Activity', ...$permissions] as $permission) {
        $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
    }

    return $user->refresh();
}

function logSettingChange(array $old, array $new): Activity
{
    $setting = SiteSettings::query()->firstOrCreate(['name' => 'phone'], ['value' => '100', 'is_published' => true]);

    return activity('Resource')
        ->performedOn($setting)
        ->event('Updated')
        ->withProperties(['old' => $old, 'attributes' => $new, 'risk' => 'low'])
        ->log('Updated');
}

it('shows the activity log with its widgets', function (): void {
    $this->actingAs(activityViewer())
        ->get(ActivityResource::getUrl())
        ->assertOk()
        ->assertSeeLivewire(ActivityOverviewWidget::class)
        ->assertSeeLivewire(ActivityTrendChartWidget::class)
        ->assertSeeLivewire(TopUsersChartWidget::class)
        ->assertSeeLivewire(TopEventsChartWidget::class)
        ->assertSeeLivewire(HighRiskActionsChartWidget::class);
});

it('is closed to users without the permission', function (): void {
    $this->actingAs(User::factory()->create())
        ->get(ActivityResource::getUrl())
        ->assertForbidden();
});

it('is translated', function (string $locale, string $title, string $tab, string $widget): void {
    $this->actingAs(activityViewer())
        ->withSession(['locale' => $locale])
        ->get(ActivityResource::getUrl())
        ->assertOk()
        ->assertSee($title)
        ->assertSee($tab)
        ->assertDontSee('All Activity');

    app()->setLocale($locale);

    expect(__('filament-logger::filament-logger.widget.overview.heading'))->toBe($widget);
})->with([
    'ru' => ['ru', 'Журнал активности', 'Вся активность', 'Обзор активности'],
    'uz' => ['uz', 'Faoliyat jurnali', 'Barcha faoliyat', 'Faoliyat sharhi'],
]);

it('has the same keys in every language', function (): void {
    $keys = fn (string $locale): array => array_keys(require lang_path("vendor/filament-logger/{$locale}/filament-logger.php"));
    $stored = ['log.description', 'log.description_by'];

    foreach (['ru', 'uz'] as $locale) {
        expect(array_values(array_diff($keys('en'), $keys($locale), $stored)))->toBe([]);
    }
});

it('links to a tab and a period Filament understands', function (): void {
    parse_str(parse_url(ActivityReviewLink::toPlaybook('high_risk_incidents'), PHP_URL_QUERY), $query);

    expect($query)->toBe(['tab' => 'high_risk', 'filters' => ['created_at' => ['preset' => 'last_30_days']]]);
});

it('filters by the old and the new value', function (): void {
    $this->actingAs(activityViewer('ViewSensitiveData:Activity'));

    $first = logSettingChange(['value' => '100'], ['value' => '200']);
    $second = logSettingChange(['value' => '200'], ['value' => '300']);

    Livewire::test(ListActivities::class)
        ->assertSeeHtml('wire:model.live="tableFilters.old.old"')
        ->set('tableFilters.old.old', '100')
        ->assertCanSeeTableRecords([$first])
        ->assertCanNotSeeTableRecords([$second])
        ->resetTableFilters()
        ->assertSeeHtml('wire:model.live="tableFilters.new.new"')
        ->set('tableFilters.new.new', '300')
        ->assertCanSeeTableRecords([$second])
        ->assertCanNotSeeTableRecords([$first]);
});

it('hides the search by values without the permission', function (): void {
    $this->actingAs(activityViewer());

    Livewire::test(ListActivities::class)
        ->assertTableFilterHidden('old')
        ->assertTableFilterHidden('new');
});

it('shows what changed in the language of the viewer', function (string $locale, array $texts): void {
    $record = logSettingChange(['is_published' => false], ['is_published' => true]);

    $this->actingAs(activityViewer())
        ->withSession(['locale' => $locale])
        ->get(ActivityResource::getUrl('view', ['record' => $record]))
        ->assertOk()
        ->assertSeeInOrder($texts);
})->with([
    'ru' => ['ru', ['Поле', 'Было', 'Стало', 'Показывать на сайте', 'Риск', 'Низкий']],
    'uz' => ['uz', ['Maydon', 'Eski', 'Yangi', "Saytda ko'rsatish", 'Xavf', 'Past']],
]);
