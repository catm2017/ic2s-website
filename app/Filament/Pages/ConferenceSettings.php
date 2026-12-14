<?php

namespace App\Filament\Pages;

use App\Models\ConferenceSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * General conference information (one record): name, dates, venue, contact,
 * and the short notices shown on some pages.
 */
class ConferenceSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Conference';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Conference settings';

    protected static ?string $title = 'Conference settings';

    protected static ?string $slug = 'conference-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(ConferenceSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Conference')->columns(2)->schema([
                    TextInput::make('short_name')->label('Short name')->required()->maxLength(100),
                    TextInput::make('edition_label')->label('Edition label (home page)')->maxLength(255),
                    TextInput::make('full_name')->label('Full name')->required()->maxLength(255)->columnSpanFull(),
                    Textarea::make('tagline')->label('Home page introduction')->rows(3)->columnSpanFull(),
                ]),
                Section::make('Dates')->columns(4)->schema([
                    DatePicker::make('starts_on')->label('First day')->native(false)->displayFormat('l j F Y')->required(),
                    DatePicker::make('ends_on')->label('Last day')->native(false)->displayFormat('l j F Y')->required()->afterOrEqual('starts_on'),
                    TimePicker::make('opening_time')->label('Opening time (countdown)')->seconds(false)->required(),
                    Select::make('timezone')->options([
                        'Africa/Casablanca' => 'Morocco (Africa/Casablanca)',
                        'Africa/Dakar' => 'Senegal (Africa/Dakar)',
                        'UTC' => 'UTC',
                    ])->required(),
                ]),
                Section::make('Venue and contact')->columns(2)->schema([
                    TextInput::make('venue')->required()->maxLength(255),
                    TextInput::make('city')->required()->maxLength(100),
                    TextInput::make('country')->required()->maxLength(100),
                    TextInput::make('contact_email')->email()->maxLength(255),
                    TextInput::make('submission_url')->label('Paper submission link (e.g. EasyChair)')->url()->maxLength(500)
                        ->helperText('When filled, the "Submit a Paper" buttons open this link.'),
                    TextInput::make('topbar_text')->label('Top bar message')->maxLength(255),
                ]),
                Section::make('Page notices')->description('Short information lines shown at the top of some pages. Leave empty to hide.')->schema([
                    Textarea::make('committees_notice')->label('Committees page')->rows(2),
                    Textarea::make('tracks_notice')->label('Research tracks page')->rows(2),
                    Textarea::make('program_notice')->label('Program page')->rows(2),
                ]),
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
                        Action::make('save')->label('Save')->submit('save')->keyBindings(['mod+s']),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        ConferenceSetting::current()->update($this->form->getState());

        Notification::make()->success()->title('Conference settings saved')->send();
    }
}
