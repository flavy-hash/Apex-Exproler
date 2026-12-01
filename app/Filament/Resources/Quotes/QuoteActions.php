<?php

namespace App\Filament\Resources\Quotes;

use App\Mail\QuoteMail;
use App\Models\Quote;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Quote actions shared by the list and the edit page.
 */
class QuoteActions
{
    public static function downloadPdf(): Action
    {
        return Action::make('pdf')
            ->label('Download PDF')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->action(fn (Quote $record) => response()->streamDownload(
                function () use ($record) {
                    echo $record->pdf()->output();
                },
                $record->fileName(),
                ['Content-Type' => 'application/pdf'],
            ));
    }

    public static function email(): Action
    {
        return Action::make('email')
            ->label('Email quote')
            ->icon('heroicon-o-paper-airplane')
            ->color('primary')
            // Until real email is set up (MAIL_MAILER in .env), sending is switched off.
            ->disabled(fn () => ! Quote::canEmail())
            ->tooltip(fn () => Quote::canEmail() ? null : 'Set up email first (MAIL_MAILER in .env). Until then, download the PDF and send it yourself.')
            ->modalHeading(fn (Quote $record) => 'Email quote '.$record->number)
            ->modalSubmitActionLabel('Send')
            ->fillForm(fn (Quote $record) => ['to' => $record->guest_email])
            ->schema([
                TextInput::make('to')
                    ->label('Send to')
                    ->email()
                    ->required(),
                Textarea::make('message')
                    ->label('Personal message (optional)')
                    ->rows(4)
                    ->placeholder('Thank you for planning your trip with us. Please find your personal quote attached.'),
            ])
            ->action(function (Quote $record, array $data) {
                try {
                    Mail::to($data['to'], $record->guest_name)->send(new QuoteMail($record, $data['message'] ?? null));
                } catch (Throwable $e) {
                    report($e);
                    Notification::make()->danger()->title('The email could not be sent')->body('Check the email settings in .env.')->send();

                    return;
                }

                $record->update([
                    'status' => in_array($record->status, ['draft', 'expired'], true) ? 'sent' : $record->status,
                    'sent_at' => now(),
                ]);

                // Move the linked inquiry along too.
                if ($record->tripRequest && in_array($record->tripRequest->status, ['new', 'contacted'], true)) {
                    $record->tripRequest->update(['status' => 'quoted']);
                }

                Notification::make()->success()->title('Quote sent to '.$data['to'])->send();
            });
    }
}
