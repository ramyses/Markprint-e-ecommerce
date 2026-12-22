<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Services\OrderService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [];

        foreach ($this->record->status->allowedTransitions() as $status) {
            $actions[] = Action::make('transition_'.$status->value)
                ->label($status->label())
                ->color(match ($status) {
                    OrderStatus::Cancelled => 'danger',
                    OrderStatus::Shipped => 'success',
                    default => 'primary',
                })
                ->form([
                    Textarea::make('note')->label('Nota (opcional)'),
                ])
                ->requiresConfirmation()
                ->action(function (array $data) use ($status): void {
                    app(OrderService::class)->transition(
                        $this->record,
                        $status,
                        auth()->user(),
                        $data['note'] ?? null,
                    );

                    Notification::make()
                        ->title('Status atualizado para '.$status->label())
                        ->success()
                        ->send();

                    $this->refreshFormData(['status', 'reviewed_at']);
                });
        }

        $actions[] = DeleteAction::make();

        return $actions;
    }
}
