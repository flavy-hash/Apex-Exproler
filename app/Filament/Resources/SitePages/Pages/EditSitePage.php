<?php

namespace App\Filament\Resources\SitePages\Pages;

use App\Filament\Resources\SitePages\SitePageResource;
use App\Models\SitePage;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditSitePage extends EditRecord
{
    protected static string $resource = SitePageResource::class;

    public function getTitle(): string
    {
        return 'Edit: '.$this->getRecord()->name;
    }

    /** Show what the website shows now: the defaults with any saved changes. */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var SitePage $page */
        $page = $this->getRecord();
        $data['content'] = Arr::only(SitePage::rawContent($page->key), $page->sections());

        return $data;
    }

    /** Store only the editable sections, as plain lists (no repeater item keys). */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['content'] = Arr::only($data['content'] ?? [], $this->getRecord()->sections());

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('View page')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (SitePage $record) => $record->url())
                ->openUrlInNewTab(),
            Action::make('reset')
                ->label('Reset to defaults')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('All changes made here for this page are removed and the original text and photos come back. Uploaded files stay in storage.')
                ->visible(fn (SitePage $record) => filled($record->content))
                ->action(function (SitePage $record) {
                    $record->update(['content' => null]);
                    $this->fillForm();
                    Notification::make()->title('Page reset to its defaults')->success()->send();
                }),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return null; // stay on the page after saving
    }
}
