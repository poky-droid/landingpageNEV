<?php

namespace App\Filament\Resources\Modul;

use App\Models\Modul;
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

use App\Filament\Resources\Modul\Pages;

class ModulResource extends Resource
{
    protected static ?string $model = Modul::class;

    protected static ?string $modelLabel = 'modul';

    protected static ?string $pluralModelLabel = 'Modul';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'nama_modul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Modul')->columns(2)->schema([
                TextInput::make('nama_modul')->label('Judul modul')->required()->maxLength(255)->columnSpanFull(),
                Select::make('divisi_id')->label('Divisi')->relationship('divisi', 'nama_divisi')->preload(),
                Select::make('level')->options(['Basic' => 'Basic', 'Intermediate' => 'Intermediate', 'Advanced' => 'Advanced']),
                Select::make('anggota_id')->label('Penyusun')->relationship('anggota', 'nama')->searchable()->preload(),
                TextInput::make('urutan')->numeric()->default(0),
                Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
                TextInput::make('url_eksternal')->label('Link eksternal (Medium, GitHub, dll.)')->url()->columnSpanFull()
                    ->helperText('Opsional. Tampil sebagai tautan "Originally published on NEV Medium" di akhir artikel.'),
                FileUpload::make('cover')->image()->imageEditor()->disk(Media::disk())->visibility('public')->directory('modul')->maxSize(4096),
                Toggle::make('is_published')->label('Terbitkan')->default(true)->inline(false),
            ]),
            Section::make('Isi modul (opsional)')->collapsed()->schema([
                Repeater::make('konten')->relationship()->orderColumn('urutan')->defaultItems(0)
                    ->label('Langkah / materi')
                    ->collapsible()->cloneable()
                    ->itemLabel(fn (array $state) => match ($state['tipe'] ?? null) {
                        'image' => 'Foto', 'file' => 'Lampiran',
                        'heading' => 'Judul: ' . \Illuminate\Support\Str::limit($state['isi_text'] ?? '', 50),
                        'code' => 'Kode: ' . \Illuminate\Support\Str::limit($state['isi_text'] ?? '', 50),
                        default => \Illuminate\Support\Str::limit($state['isi_text'] ?? 'Paragraf', 60),
                    })
                    ->schema([
                        Select::make('tipe')->options(['text' => 'Paragraf', 'heading' => 'Judul bagian (heading)', 'code' => 'Blok kode / perintah', 'image' => 'Foto', 'file' => 'File lampiran'])
                            ->default('text')->required()->live(),
                        Textarea::make('isi_text')->label(fn (Get $get) => match ($get('tipe')) { 'heading' => 'Judul bagian', 'code' => 'Kode / perintah', default => 'Paragraf' })
                            ->rows(fn (Get $get) => $get('tipe') === 'code' ? 8 : 4)
                            ->extraInputAttributes(fn (Get $get) => $get('tipe') === 'code' ? ['style' => 'font-family: monospace'] : [])
                            ->helperText(fn (Get $get) => $get('tipe') === 'text' ? 'Tebal: **teks**' : null)
                            ->visible(fn (Get $get) => in_array($get('tipe'), ['text', 'heading', 'code']))->required(fn (Get $get) => in_array($get('tipe'), ['text', 'heading', 'code'])),
                        TextInput::make('bahasa')->label('Bahasa kode (opsional)')->placeholder('bash')->maxLength(30)
                            ->visible(fn (Get $get) => $get('tipe') === 'code'),
                        FileUpload::make('isi_file')->label('File')->disk(Media::disk())->visibility('public')->directory('modul')
                            ->image(fn (Get $get) => $get('tipe') === 'image')
                            ->maxSize(5120)
                            ->visible(fn (Get $get) => in_array($get('tipe'), ['image', 'file']))
                            ->required(fn (Get $get) => in_array($get('tipe'), ['image', 'file'])),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan')
            ->columns([
                TextColumn::make('nama_modul')->label('Modul')->searchable()->limit(60)->wrap(),
                TextColumn::make('divisi.nama_divisi')->label('Divisi')->badge(),
                TextColumn::make('level')->badge()->color('gray'),
                IconColumn::make('url_eksternal')->label('Eksternal')->boolean()->getStateUsing(fn ($record) => filled($record->url_eksternal)),
                IconColumn::make('is_published')->label('Terbit')->boolean(),
            ])
            ->filters([SelectFilter::make('divisi')->relationship('divisi', 'nama_divisi')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListModul::route('/'),
            'create' => Pages\CreateModul::route('/create'),
            'edit'   => Pages\EditModul::route('/{record}/edit'),
        ];
    }
}
