<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            
            // 1. BRANDING
            ->brandName('e-SPPD KPU')
            ->font('Poppins')
            
            // 2. WARNA
            ->colors([
                'primary' => Color::Indigo,
                'gray' => Color::Slate,
            ])
            
            // 3. LAYOUT
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')

            // 🔥 4. FOOTER KEREN (Inject HTML) 🔥
            ->renderHook(
                'panels::footer',
                fn (): string => <<<HTML
                    <div class="flex flex-col items-center justify-center py-6 text-sm text-gray-500 mt-10 border-t border-gray-100">
                        <p class="font-medium">
                            &copy; 2026 <span class="text-indigo-600">Komisi Pemilihan Umum (KPU) Provinsi Bengkulu</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Sistem e-SPPD v1.0 • Dibuat dengan ❤️ oleh <span class="font-bold text-gray-500">Tim IT Magang</span>
                        </p>
                    </div>
                HTML
            )

            // ... BAWAAN SYSTEM ...
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}