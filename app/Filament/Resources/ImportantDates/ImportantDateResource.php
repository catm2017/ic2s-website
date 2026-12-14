<?php

namespace App\Filament\Resources\ImportantDates;

use App\Filament\Resources\ImportantDates\Pages\CreateImportantDate;
use App\Filament\Resources\ImportantDates\Pages\EditImportantDate;
use App\Filament\Resources\ImportantDates\Pages\ListImportantDates;
use App\Models\ImportantDate;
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
use UnitEnum;

class ImportantDateResource extends Resource
{
    protected static ?string $model = \App\Models\ImportantDate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Conference';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'important date';

    protected static ?string $pluralModelLabel = 'Important dates';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(255)->placeholder('Paper submission deadline'),
                TextInput::make('short_title')->label('Short label (timeline)')->maxLength(255)->placeholder('Paper submission'),
                DatePicker::make('date')->native(false)->displayFormat('j F Y')
                    ->helperText('Leave empty to show "To be announced".'),
                DatePicker::make('end_date')->native(false)->displayFormat('j F Y')->after('date')
                    ->helperText('Only for a period over several days.'),
                Select::make('status')->options(ImportantDate::STATUSES)->required()->default('pending'),
                TextInput::make('sort_order')->label('Display order')->numeric()->minValue(0)->default(0),
                Toggle::make('in_timeline')->label('Show in the timeline (home page)')
                    ->helperText('The conference itself is always added at the end, from the Conference settings.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('date')->state(fn (ImportantDate $r) => $r->dateLabel())->label('Date'),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => ImportantDate::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) { 'confirmed' => 'success', 'extended' => 'warning', 'passed' => 'gray', default => 'info' }),
                ToggleColumn::make('in_timeline')->label('Timeline'),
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
            'index' => ListImportantDates::route('/'),
            'create' => CreateImportantDate::route('/create'),
            'edit' => EditImportantDate::route('/{record}/edit'),
        ];
    }
}
