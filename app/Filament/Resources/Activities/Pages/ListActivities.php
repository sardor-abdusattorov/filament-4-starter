<?php

namespace App\Filament\Resources\Activities\Pages;

use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Activities\Widgets\ActivityOverviewWidget;
use App\Filament\Resources\Activities\Widgets\ActivityTrendChartWidget;
use App\Filament\Resources\Activities\Widgets\HighRiskActionsChartWidget;
use App\Filament\Resources\Activities\Widgets\TopEventsChartWidget;
use App\Filament\Resources\Activities\Widgets\TopUsersChartWidget;
use Filament\Actions\Action;
use MrAdder\FilamentLogger\Resources\ActivityResource\Pages\ListActivities as BasePage;
use MrAdder\FilamentLogger\Support\ActivityFilterPresetManager;
use MrAdder\FilamentLogger\Support\ActivityReviewLink;
use MrAdder\FilamentLogger\Support\ActivityReviewPlaybookManager;

class ListActivities extends BasePage
{
    public function getTabs(): array
    {
        $tabs = [];

        foreach (ActivityFilterPresetManager::saved() as $key => $preset) {
            $fallback = (string) data_get($preset, 'label', $this->generateTabLabel((string) $key));
            $translationKey = 'filament-logger::filament-logger.tab.'.$key;
            $label = __($translationKey);

            $tabs[$key] = $this->makeTab(is_string($label) && $label !== $translationKey ? $label : $fallback)
                ->icon(data_get($preset, 'icon'))
                ->modifyQueryUsing(fn ($query) => ActivityFilterPresetManager::apply($query, $preset));
        }

        return $tabs;
    }

    /**
     * @return array<int, Action>
     */
    protected function playbookHeaderActions(): array
    {
        return collect(ActivityReviewPlaybookManager::all())
            ->map(function (array $playbook, string $key): ?Action {
                $url = ActivityReviewLink::toPlaybook($key);

                if (! $url) {
                    return null;
                }

                return Action::make('playbook_'.$key)
                    ->label(ActivityResource::translateState('playbook', $key, (string) data_get($playbook, 'label')))
                    ->icon(data_get($playbook, 'icon'))
                    ->url($url);
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function getHeaderWidgets(): array
    {
        if (! config('filament-logger.dashboard.enabled', true)) {
            return [];
        }

        $days = (int) config('filament-logger.dashboard.lookback_days', 30);
        $limit = (int) config('filament-logger.dashboard.top_limit', 5);

        return [
            ActivityOverviewWidget::make(['days' => $days]),
            ActivityTrendChartWidget::make(['days' => $days]),
            TopUsersChartWidget::make(['days' => $days, 'limit' => $limit]),
            TopEventsChartWidget::make(['days' => $days, 'limit' => $limit]),
            HighRiskActionsChartWidget::make(['days' => $days, 'limit' => $limit]),
        ];
    }
}
