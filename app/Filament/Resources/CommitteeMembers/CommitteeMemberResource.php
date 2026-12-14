<?php

namespace App\Filament\Resources\CommitteeMembers;

use App\Filament\Resources\CommitteeMembers\Pages\CreateCommitteeMember;
use App\Filament\Resources\CommitteeMembers\Pages\EditCommitteeMember;
use App\Filament\Resources\CommitteeMembers\Pages\ListCommitteeMembers;
use App\Models\CommitteeMember;
use App\Support\UploadedImage;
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

class CommitteeMemberResource extends Resource
{
    protected static ?string $model = \App\Models\CommitteeMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'committee member';

    protected static ?string $pluralModelLabel = 'Committee members';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Member')->columns(2)->schema([
                Select::make('committee')->options(CommitteeMember::COMMITTEES)->required()->default('senior'),
                TextInput::make('name')->required()->maxLength(255)->placeholder('Prof. Ahmed Zellou'),
                TextInput::make('role')->maxLength(255)->placeholder('Professor'),
                TextInput::make('affiliation')->maxLength(255),
                TextInput::make('country')->maxLength(100),
                TextInput::make('sort_order')->label('Display order')->numeric()->minValue(0)->default(0)
                    ->helperText('Smaller numbers come first. You can also drag rows in the list.'),
                Toggle::make('is_published')->label('Visible on the site')->default(true),
            ]),
            Section::make('Photo')->schema([
                FileUpload::make('photo')->image()->imageEditor()->avatar()
                    ->disk(UploadedImage::DISK)->directory('committee')->visibility('public')->maxSize(2048)
                    ->helperText('Square photo, 2 MB max. Without a photo the initials are shown.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->disk(UploadedImage::DISK)->circular(),
                TextColumn::make('name')->searchable()->weight('bold'),
                TextColumn::make('committee')->badge()->formatStateUsing(fn ($state) => CommitteeMember::COMMITTEES[$state] ?? $state),
                TextColumn::make('role')->toggleable(),
                TextColumn::make('affiliation')->limit(40)->toggleable(),
                TextColumn::make('country')->toggleable(),
                ToggleColumn::make('is_published')->label('Visible'),
            ])
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->filters([SelectFilter::make('committee')->options(CommitteeMember::COMMITTEES)])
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
            'index' => ListCommitteeMembers::route('/'),
            'create' => CreateCommitteeMember::route('/create'),
            'edit' => EditCommitteeMember::route('/{record}/edit'),
        ];
    }
}
