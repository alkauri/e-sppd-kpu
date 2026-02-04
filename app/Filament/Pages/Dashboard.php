<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    // Ini cuma buat ngatur agar dashboard jadi 2 kolom
    public function getColumns(): int | string | array
    {
        return 2;
    }
}