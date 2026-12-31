<?php

namespace App\Filament\Resources\Activities\Widgets;

use App\Filament\Resources\Activities\ActivityResource;
use Illuminate\Contracts\Support\Htmlable;
use MrAdder\FilamentLogger\Widgets\HighRiskActionsChartWidget as BaseWidget;

class HighRiskActionsChartWidget extends BaseWidget
{
    public function getHeading(): string|Htmlable|null
    {
        return $this->activityReviewHeadingForPlaybook(
            __('filament-logger::filament-logger.widget.high_risk.heading'),
            'high_risk_incidents',
        );
    }

    protected function getData(): array
    {
        $data = parent::getData();
        $data['datasets'][0]['label'] = __('filament-logger::filament-logger.widget.high_risk.dataset');
        $data['labels'] = array_map(
            fn (string $event): string => ActivityResource::translateState('event', $event),
            $data['labels'],
        );

        return $data;
    }
}
