<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * is_admin is deliberately not mass assignable, so it is applied here
     * rather than through fill().
     */
    protected function afterCreate(): void
    {
        $this->record
            ->forceFill(['is_admin' => (bool) ($this->data['is_admin'] ?? false)])
            ->save();
    }
}
