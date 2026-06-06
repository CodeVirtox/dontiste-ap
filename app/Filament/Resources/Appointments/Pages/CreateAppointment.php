<?php                

namespace App\Filament\Resources\Appointments\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAppointment extends CreateRecord
{
    protected static string $resource = AppointmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['paid_amount'] = is_numeric($data['paid_amount'] ?? null)
            ? (float) $data['paid_amount']
            : 0.0;

        return $data;
    }
}

