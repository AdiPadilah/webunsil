<?php

namespace App\Filament\Pages;

use App\Filament\Resources\SiteSettings\Schemas\SiteSettingForm;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class KelolaKurikulum extends Page
{
    protected static string | UnitEnum | null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationLabel = 'Kurikulum & Mata Kuliah';

    protected static ?string $title = 'Kurikulum & Daftar Mata Kuliah';

    protected static ?string $slug = 'kurikulum-prodi';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedBookOpen;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $setting = SiteSetting::firstOrCreate([], SiteSetting::defaults());

        $this->form->fill([
            'kurikulum_detail' => $setting->resolvedKurikulumDetail(),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            SiteSettingForm::kurikulumSection(collapsed: false),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Simpan Perubahan Kurikulum')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])
                        ->alignment(Alignment::Start)
                        ->key('form-actions'),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat Halaman Kurikulum')
                ->url(route('kurikulum'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $setting = SiteSetting::firstOrCreate([], SiteSetting::defaults());

        $setting->update([
            'kurikulum_detail' => $state['kurikulum_detail'] ?? SiteSetting::defaultKurikulumDetail(),
        ]);

        Notification::make()
            ->success()
            ->title('Kurikulum berhasil disimpan')
            ->send();
    }
}
