<?php

namespace App\Filament\Resources\ArtRequests\Pages;

use App\Enums\ArtRequestStatus;
use App\Filament\Resources\ArtRequests\ArtRequestResource;
use App\Services\ArtRequestService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditArtRequest extends EditRecord
{
    protected static string $resource = ArtRequestResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        if (in_array($this->record->status, [ArtRequestStatus::New, ArtRequestStatus::Quoted], true)) {
            $actions[] = Action::make('quote')
                ->label('Definir orçamento')
                ->form([
                    TextInput::make('quoted_price_cents')
                        ->label('Orçamento (centavos)')
                        ->helperText('Ex.: 8900 = R$ 89,00')
                        ->numeric()
                        ->required()
                        ->default($this->record->quoted_price_cents),
                    Textarea::make('note')->label('Nota interna (opcional)'),
                ])
                ->action(function (array $data): void {
                    app(ArtRequestService::class)->markQuoted(
                        $this->record,
                        (int) $data['quoted_price_cents'],
                        auth()->user(),
                        $data['note'] ?? null,
                    );

                    Notification::make()->title('Orçamento salvo')->success()->send();
                    $this->refreshFormData(['status', 'quoted_price_cents', 'admin_notes']);
                });
        }

        if ($this->record->status === ArtRequestStatus::Quoted) {
            $actions[] = Action::make('approve')
                ->label('Aprovar')
                ->color('success')
                ->requiresConfirmation()
                ->action(function (): void {
                    app(ArtRequestService::class)->approve($this->record, auth()->user());
                    Notification::make()->title('Solicitação aprovada')->success()->send();
                    $this->refreshFormData(['status']);
                });
        }

        if (in_array($this->record->status, [ArtRequestStatus::Quoted, ArtRequestStatus::Approved], true)
            && ! $this->record->converted_order_id) {
            $actions[] = Action::make('convert')
                ->label('Converter em pedido')
                ->color('primary')
                ->requiresConfirmation()
                ->action(function (): void {
                    $order = app(ArtRequestService::class)->convertToOrder($this->record, auth()->user());

                    Notification::make()
                        ->title('Pedido '.$order->number.' criado')
                        ->success()
                        ->send();

                    $this->redirect(route('filament.admin.resources.orders.edit', $order));
                });
        }

        if (! in_array($this->record->status, [ArtRequestStatus::Rejected, ArtRequestStatus::Converted], true)) {
            $actions[] = Action::make('reject')
                ->label('Recusar')
                ->color('danger')
                ->form([
                    Textarea::make('note')->label('Motivo (opcional)'),
                ])
                ->requiresConfirmation()
                ->action(function (array $data): void {
                    app(ArtRequestService::class)->reject($this->record, $data['note'] ?? null);
                    Notification::make()->title('Solicitação recusada')->success()->send();
                    $this->refreshFormData(['status', 'admin_notes']);
                });
        }

        $actions[] = DeleteAction::make();

        return $actions;
    }
}
