<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Hypersender\Hypersender;
use Illuminate\Support\Facades\Config;
use Throwable;
use UnitEnum;

class ApiTester extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cloud-arrow-up';

    protected static ?string $navigationLabel = 'API Tester';

    protected static ?string $title = 'API Tester';

    protected static ?string $slug = 'api-tester';

    protected static string | UnitEnum | null $navigationGroup = 'Tools';

    protected string $view = 'filament.pages.api-tester';

    // Latest API response (for display on the view)
    public ?string $responseJson = null;

    public ?int $responseStatus = null;

    /**
     * Holds the raw response in array|string for better CodeEntry rendering.
     */
    public array | string | null $responseState = null;

    /**
     * Header actions displayed on the page.
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('sendApiRequest')
                ->label('Send Hypersender Request')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->action('sendApiRequest'),
        ];
    }

    /**
     * Example handler that sends an HTTP request using Hypersender SDK.
     */
    public function sendApiRequest(): void
    {
        try {
            // Example: send a WhatsApp text using Hypersender SDK
            // Ensure env is configured in config/hypersender-laravel.php
            // $response = Hypersender::whatsapp()->sendText(
            //     '201553730661@c.us',
            //     'Hello from Filament! https://hypersender.com/',
            //     null,
            //     true,
            //     true
            // );
            $response = Hypersender::whatsapp()->sendImageUrl(
                chatId: '201553730661@c.us',
                url: 'https://hypersender.com/_next/image?url=%2F_next%2Fstatic%2Fmedia%2Flogo.dab0a704.png&w=1080&q=75',
                fileName: 'hypersender-logo.png',
                caption: 'Hello from Filament with an image! https://hypersender.com/',
                mimeType: 'image/png',
            );

            if ($response->successful()) {
                $json = $response->json();
                $pretty = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

                // Save for rendering in the view
                $this->responseJson = $pretty;
                $this->responseState = is_array($json) ? $json : $pretty;
                $this->responseStatus = $response->status();

                Notification::make()
                    ->title('Hypersender Request Sent')
                    ->success()
                    ->send();

                return;
            }

            // Non-2xx response: try to present something meaningful
            $body = (string) $response->body();
            $decoded = json_decode($body, true);
            $prettyBody = $decoded === null ? mb_strimwidth($body, 0, 4000, '…') : json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

            $this->responseJson = $prettyBody;
            $this->responseState = $decoded === null ? $prettyBody : $decoded;
            $this->responseStatus = $response->status();

            Notification::make()
                ->title('Hypersender Request Failed')
                ->body('Status: ' . $response->status() . "\n" . mb_strimwidth((string) $response->body(), 0, 800, '…'))
                ->danger()
                ->send();
        } catch (Throwable $e) {
            $this->responseJson = $e->getMessage();
            $this->responseState = $e->getMessage();
            $this->responseStatus = null;
            Notification::make()
                ->title('Hypersender Error')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
