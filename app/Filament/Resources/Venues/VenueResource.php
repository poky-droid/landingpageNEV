<?php

namespace App\Filament\Resources\Venues;

use App\Filament\Resources\Venues\Pages;
use App\Models\Venue;
use App\Support\Media;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class VenueResource extends Resource
{
    protected static ?string $model = Venue::class;

    protected static ?string $modelLabel = 'venue';

    protected static ?string $pluralModelLabel = 'Venue publikasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    /** Dipakai juga oleh createOptionForm di form Publikasi. */
    public static function formComponents(): array
    {
        return [
            TextInput::make('name')->label('Nama konferensi/jurnal')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('short_name')->label('Singkatan')->maxLength(50),
            TextInput::make('publisher')->label('Penerbit')->placeholder('IEEE'),
            TextInput::make('location')->label('Lokasi'),
            DatePicker::make('event_date')->label('Tanggal event')->native(false),
            TextInput::make('issn')->label('ISSN / indeks'),
            TextInput::make('url')->label('URL venue')->url()->columnSpanFull(),
            FileUpload::make('image')->label('Logo / banner')->image()->disk(Media::disk())->visibility('public')
                ->directory('venue')->maxSize(2048)->columnSpanFull(),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(self::formComponents());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('event_date', 'desc')
            ->columns([
                ImageColumn::make('image')->label('')->disk(Media::disk())->height(32),
                TextColumn::make('name')->label('Nama')->searchable()->wrap(),
                TextColumn::make('short_name')->label('Singkatan'),
                TextColumn::make('event_date')->label('Tanggal')->date('j M Y')->sortable(),
                TextColumn::make('publications_count')->label('Paper')->counts('publications'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVenues::route('/'),
            'create' => Pages\CreateVenue::route('/create'),
            'edit'   => Pages\EditVenue::route('/{record}/edit'),
        ];
    }
}
