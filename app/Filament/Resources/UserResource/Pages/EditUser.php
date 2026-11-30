<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn () => UserResource::canDelete($this->record)),
        ];
    }

    /**
     * Refuse to remove the administrator flag from the only administrator,
     * and refuse to remove your own, so the panel can never be locked out.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $demoting = ($data['is_admin'] ?? false) === false;
        $wasAdmin = (bool) $this->record->is_admin;

        if ($demoting && $wasAdmin) {
            if ($this->record->id === auth()->id()) {
                $this->blockSave('You cannot remove your own administrator access.');

                return $data;
            }

            if (UserResource::administratorCount() <= 1) {
                $this->blockSave('This is the last administrator. Promote someone else first.');
            }
        }

        return $data;
    }

    private function blockSave(string $message): void
    {
        Notification::make()
            ->title('Change not saved')
            ->body($message)
            ->danger()
            ->send();

        $this->halt();
    }

    /**
     * is_admin is not mass assignable, so the toggle is applied explicitly
     * after the normal save.
     */
    protected function afterSave(): void
    {
        $this->record
            ->forceFill(['is_admin' => (bool) ($this->data['is_admin'] ?? false)])
            ->save();
    }
}
