<?php

namespace App\Filament\Resources\Anggota;

use App\Models\Anggota;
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

use App\Filament\Resources\Anggota\Pages;

class AnggotaResource extends Resource
{
    protected static ?string $model = Anggota::class;

    protected static ?string $modelLabel = 'anggota';

    protected static ?string $pluralModelLabel = 'Anggota';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profil')->columns(2)->schema([
                TextInput::make('nama')->required()->maxLength(150),
                TextInput::make('nim')->label('NIM')->maxLength(50)->unique(ignoreRecord: true),
                TextInput::make('jurusan')->maxLength(100)->placeholder('S1 Teknik Telekomunikasi'),
                TextInput::make('angkatan')->maxLength(10)->placeholder('2022'),
                FileUpload::make('foto')->image()->imageEditor()->avatar()->disk(Media::disk())->visibility('public')->directory('anggota')->maxSize(2048)
                    ->helperText('Foto persegi, maks 2 MB.'),
                Textarea::make('bio')->rows(3)->helperText('Opsional. Tampil di kartu pimpinan halaman Organisasi.'),
                TextInput::make('link_profil')->label('Link profil')->url()->placeholder('https://github.com/… atau LinkedIn'),
            ]),
            Section::make('Penempatan')->columns(3)->schema([
                Select::make('jabatan_id')->label('Jabatan')->relationship('jabatan', 'nama_jabatan')->preload()->searchable(),
                Select::make('departemen_id')->label('Departemen (kepengurusan)')->relationship('departemen', 'nama')->preload()->searchable(),
                Select::make('divisi_id')->label('Divisi keahlian')->relationship('divisi', 'nama_divisi')->preload(),
                TextInput::make('urutan')->numeric()->default(0)->helperText('Angka kecil tampil lebih dulu.'),
                Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->columns([
                ImageColumn::make('foto')->disk(Media::disk())->circular()->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?background=f1f3f6&color=0f172a&name=' . urlencode($record->nama)),
                TextColumn::make('nama')->searchable()->sortable(),
                TextColumn::make('jabatan.nama_jabatan')->label('Jabatan')->badge()->sortable(),
                TextColumn::make('departemen.nama')->label('Departemen')->toggleable(),
                TextColumn::make('divisi.nama_divisi')->label('Divisi')->badge()->color('gray'),
                TextColumn::make('jurusan')->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('divisi')->relationship('divisi', 'nama_divisi'),
                SelectFilter::make('departemen')->relationship('departemen', 'nama'),
                SelectFilter::make('jabatan')->relationship('jabatan', 'nama_jabatan'),
                TernaryFilter::make('is_active')->label('Aktif'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAnggota::route('/'),
            'create' => Pages\CreateAnggota::route('/create'),
            'edit'   => Pages\EditAnggota::route('/{record}/edit'),
        ];
    }
}
