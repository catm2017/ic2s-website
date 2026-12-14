<?php

namespace App\Filament\Resources\ProgramItems;

use App\Filament\Resources\ProgramItems\Pages\CreateProgramItem;
use App\Filament\Resources\ProgramItems\Pages\EditProgramItem;
use App\Filament\Resources\ProgramItems\Pages\ListProgramItems;
use App\Models\ConferenceSetting;
use App\Models\ProgramItem;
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
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use UnitEnum;

class ProgramItemResource extends Resource
{
    protected static ?string $model = \App\Models\ProgramItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Conference';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'program item';

    protected static ?string $pluralModelLabel = 'Program';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                DatePicker::make('day')->native(false)->displayFormat('l j F Y')->required()
                    ->default(fn () => ConferenceSetting::current()->starts_on),
                Grid::make(2)->schema([
                    TimePicker::make('starts_at')->label('Start')->seconds(false)->required(),
                    TimePicker::make('ends_at')->label('End')->seconds(false)->after('starts_at'),
                ]),
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                Select::make('type')->options(ProgramItem::TYPES)->required()->default('session'),
                Select::make('track_id')->label('Research track')->relationship('track', 'title')->placeholder('None'),
                TextInput::make('speaker')->maxLength(255),
                TextInput::make('room')->maxLength(255),
                Toggle::make('is_tba')->label('Show a "TBA" badge'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('day')->date('D j M')->sortable(),
                TextColumn::make('starts_at')->label('Time')->state(fn (ProgramItem $r) => $r->timeLabel()),
                TextColumn::make('title')->searchable()->weight('bold'),
                TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => ProgramItem::TYPES[$state] ?? $state),
                TextColumn::make('track.title')->label('Track')->toggleable(),
                TextColumn::make('speaker')->toggleable(),
            ])
            ->defaultSort(fn ($query) => $query->orderBy('day')->orderBy('starts_at'))
            ->groups([Group::make('day')->date()])->defaultGroup('day')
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
            'index' => ListProgramItems::route('/'),
            'create' => CreateProgramItem::route('/create'),
            'edit' => EditProgramItem::route('/{record}/edit'),
        ];
    }
}
