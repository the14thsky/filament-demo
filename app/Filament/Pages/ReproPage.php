<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ReproPage extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-bug-ant';

    protected static ?string $title = 'Modal scroll-jump repro';

    protected static ?string $slug = 'repro';

    protected string $view = 'filament.pages.repro-page';

    public function demoAction(): Action
    {
        return Action::make('demoAction')
            ->label('Open confirmation modal')
            ->requiresConfirmation()
            ->modalHeading('Confirm something')
            ->modalDescription('Press Confirm (or Cancel). Watch the page scroll-jump on close.')
            ->action(fn () => Notification::make()->title('Modal closed')->success()->send());
    }
}
