<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\CreateSlide;
use App\Filament\Resources\Slides\Pages\EditSlide;
use App\Filament\Resources\Slides\Pages\ListSlides;
use App\Models\Slide;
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

class SlideResource extends Resource
{
    protected static ?string $model = \App\Models\Slide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Images';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'slider image';

    protected static ?string $pluralModelLabel = 'Home slider';

    protected static ?string $recordTitleAttribute = 'caption';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                FileUpload::make('image')->image()->imageEditor()
                    ->disk(UploadedImage::DISK)->directory('slides')->visibility('public')->maxSize(5120)
                    ->helperText('Landscape photo, about 1920 × 1080 px, 5 MB max.'),
                TextInput::make('caption')->maxLength(255)->placeholder('Hassan Tower, Rabat'),
                TextInput::make('fallback_url')->label('Online fallback image (optional)')->url()->maxLength(500)
                    ->helperText('Used when no file is uploaded or the file is missing.'),
                Grid::make(2)->schema([
                    TextInput::make('sort_order')->label('Display order')->numeric()->minValue(0)->default(0),
                    Toggle::make('is_published')->label('Visible on the site')->default(true),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk(UploadedImage::DISK)->imageHeight(60),
                TextColumn::make('caption')->searchable(),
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
            'index' => ListSlides::route('/'),
            'create' => CreateSlide::route('/create'),
            'edit' => EditSlide::route('/{record}/edit'),
        ];
    }
}
