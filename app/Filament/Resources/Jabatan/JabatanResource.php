<?php

namespace App\Filament\Resources\Jabatan;

use App\Models\Jabatan;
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

use App\Filament\Resources\Jabatan\Pages;

class JabatanResource extends Resource
{
    protected static ?string $model = Jabatan::class;

    protected static ?string $modelLabel = 'jabatan';

    protected static ?string $pluralModelLabel = 'Jabatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_jabatan')->label('Nama jabatan')->required()->maxLength(100),
            TextInput::make('urutan')->numeric()->default(99)->helperText('1 = Head of Laboratory, 2 = Deputy, dst. Urutan 10 = kepala departemen (tampil "Head of {departemen}").'),
            Toggle::make('is_bph')->label('Pengurus inti (BPH)')
                ->helperText('Urutan 1–2 tampil di slider sorotan, sisanya sebagai kartu di halaman Organisasi.'),
            Textarea::make('deskripsi')->label('Deskripsi tugas')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->reorderable('urutan')
            ->columns([
                TextColumn::make('urutan')->sortable(),
                TextColumn::make('nama_jabatan')->label('Jabatan')->searchable(),
                IconColumn::make('is_bph')->label('BPH')->boolean(),
                TextColumn::make('anggota_count')->counts('anggota')->label('Anggota'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListJabatan::route('/'),
            'create' => Pages\CreateJabatan::route('/create'),
            'edit'   => Pages\EditJabatan::route('/{record}/edit'),
        ];
    }
}
