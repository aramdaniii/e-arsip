<?php

namespace App\Filament\Resources\SuratResource\Pages;

use App\Filament\Resources\SuratResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSurat extends EditRecord
{
    protected static string $resource = SuratResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Jika yang mengedit bukan admin, reset status ke Menunggu Persetujuan
        if (!auth()->user()->hasRole('admin')) {
            $data['status'] = 'Menunggu Persetujuan';
            $data['alasan_penolakan'] = null; // Kosongkan alasan sebelumnya
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
