<?php

namespace App\Filament\Resources\Divisi;

use App\Models\Divisi;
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

use App\Filament\Resources\Divisi\Pages;

class DivisiResource extends Resource
{
    protected static ?string $model = Divisi::class;

    protected static ?string $modelLabel = 'divisi';

    protected static ?string $pluralModelLabel = 'Divisi Keahlian';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCpuChip;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_divisi')->label('Nama divisi')->required()->maxLength(100)
                ->helperText('Halaman divisi mencocokkan nama persis: Sysadmin, Cyber Security, Networking.'),
            Textarea::make('deskripsi')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_divisi')->label('Divisi')->searchable(),
                TextColumn::make('anggota_count')->counts('anggota')->label('Anggota'),
                TextColumn::make('modul_count')->counts('modul')->label('Modul'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDivisi::route('/'),
            'create' => Pages\CreateDivisi::route('/create'),
            'edit'   => Pages\EditDivisi::route('/{record}/edit'),
        ];
    }
}
