<?php

namespace App\Filament\Resources\Agenda;

use App\Models\Agenda;
use App\Support\Media;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

use App\Filament\Resources\Agenda\Pages;

class AgendaResource extends Resource
{
    protected static ?string $model = Agenda::class;

    protected static ?string $modelLabel = 'agenda';

    protected static ?string $pluralModelLabel = 'Agenda';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
            DatePicker::make('tanggal')->required()->native(false),
            TextInput::make('waktu')->placeholder('09.00 – 15.00 WIB'),
            Select::make('kategori')->options(\App\Models\Agenda::KATEGORI)->default('event')->required()
                ->helperText('Menentukan warna titik di kalender.'),
            TextInput::make('label')->placeholder('OPREC NEV')->helperText('Teks badge; kosongkan untuk memakai kategori.'),
            TextInput::make('lokasi')->columnSpanFull(),
            Select::make('news_id')->label('Berita terkait')->relationship('news', 'judul')->searchable()->preload(),
            Toggle::make('is_published')->label('Tampilkan')->default(true)->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('judul')->searchable()->limit(55)->wrap(),
                TextColumn::make('kategori')->badge()->formatStateUsing(fn ($state) => \App\Models\Agenda::KATEGORI[$state] ?? $state),
                TextColumn::make('lokasi')->limit(30)->toggleable(),
                IconColumn::make('is_published')->label('Tampil')->boolean(),
            ])
            ->filters([SelectFilter::make('kategori')->options(\App\Models\Agenda::KATEGORI)])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAgenda::route('/'),
            'create' => Pages\CreateAgenda::route('/create'),
            'edit'   => Pages\EditAgenda::route('/{record}/edit'),
        ];
    }
}
