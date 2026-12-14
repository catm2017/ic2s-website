<?php

namespace App\Filament\Resources\Tracks;

use App\Filament\Resources\Tracks\Pages\CreateTrack;
use App\Filament\Resources\Tracks\Pages\EditTrack;
use App\Filament\Resources\Tracks\Pages\ListTracks;
use App\Models\Track;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class TrackResource extends Resource
{
    protected static ?string $model = \App\Models\Track::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Conference';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'research track';

    protected static ?string $pluralModelLabel = 'Research tracks';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get) => blank($get('slug')) ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')->label('Anchor (URL)')->required()->maxLength(255)->unique(ignoreRecord: true)
                    ->helperText('Used in links such as /tracks#cybersecurity.'),
                TextInput::make('summary')->label('One-line summary (home page)')->maxLength(255)->columnSpanFull(),
                TagsInput::make('topics')->placeholder('Add a topic and press Enter')->reorderable()->columnSpanFull(),
                TextInput::make('example')->label('Example contribution')->maxLength(255)->columnSpanFull(),
                Select::make('color')->options(Track::COLORS)->required()->default('green'),
                Select::make('icon')->options(Track::ICONS)->required()->default('shield'),
                TextInput::make('sort_order')->label('Display order')->numeric()->minValue(0)->default(0),
                Toggle::make('is_published')->label('Visible on the site')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('#'),
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('topics')->state(fn (Track $r) => count($r->topics ?? []).' topics'),
                TextColumn::make('color')->badge(),
                ToggleColumn::make('is_published')->label('Visible'),
            ])
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTracks::route('/'),
            'create' => CreateTrack::route('/create'),
            'edit' => EditTrack::route('/{record}/edit'),
        ];
    }
}
