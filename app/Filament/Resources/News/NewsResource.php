<?php

namespace App\Filament\Resources\News;

use App\Models\News;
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

use App\Filament\Resources\News\Pages;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $modelLabel = 'berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Berita')->columns(2)->schema([
                TextInput::make('judul')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('kategori')->placeholder('STUDI BANDING, BOOTCAMP, …')->datalist(['STUDI BANDING', 'SHARING KNOWLEDGE', 'BOOTCAMP', 'MAKRAB', 'PENGMAS', 'RESEARCH EXPO', 'OPEN LABORATORY', 'OPREC NEV']),
                TextInput::make('penulis')->placeholder('Humas & Kemitraan'),
                DateTimePicker::make('published_at')->label('Tanggal terbit')->default(now())->native(false),
                Toggle::make('is_published')->label('Terbitkan')->default(true)->inline(false),
                FileUpload::make('gambar')->label('Foto sampul')->image()->imageEditor()->disk(Media::disk())->visibility('public')->directory('news')->maxSize(4096)->columnSpanFull(),
                Textarea::make('lead_text')->label('Lead / ringkasan')->rows(2)->columnSpanFull()
                    ->helperText('Kalimat pembuka yang tampil besar di atas artikel & di kartu berita.'),
                Textarea::make('quote')->label('Kutipan (opsional)')->rows(2)->columnSpanFull(),
                TagsInput::make('tags')->placeholder('#NetworkEvolution')->columnSpanFull(),
                Hidden::make('deskripsi')->dehydrateStateUsing(fn (Get $get) => $get('lead_text')),
            ]),
            Section::make('Isi')->schema([
                Repeater::make('konten')->relationship()->orderColumn('urutan')
                    ->label('Isi berita (paragraf, foto galeri, lampiran)')
                    ->collapsible()->cloneable()
                    ->itemLabel(fn (array $state) => match ($state['tipe'] ?? null) {
                        'image' => 'Foto', 'file' => 'Lampiran',
                        default => \Illuminate\Support\Str::limit($state['isi_text'] ?? 'Paragraf', 60),
                    })
                    ->schema([
                        Select::make('tipe')->options(['text' => 'Paragraf', 'image' => 'Foto', 'file' => 'File lampiran'])
                            ->default('text')->required()->live(),
                        Textarea::make('isi_text')->label('Paragraf')->rows(4)
                            ->visible(fn (Get $get) => $get('tipe') === 'text')->required(fn (Get $get) => $get('tipe') === 'text'),
                        FileUpload::make('isi_file')->label('File')->disk(Media::disk())->visibility('public')->directory('news')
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
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('gambar')->label('')->disk(Media::disk())->square()->height(44)
                    ->getStateUsing(fn ($record) => $record->gambar_url),
                TextColumn::make('judul')->searchable()->limit(60)->wrap(),
                TextColumn::make('kategori')->badge(),
                TextColumn::make('published_at')->label('Terbit')->date('d M Y')->sortable(),
                IconColumn::make('is_published')->label('Tayang')->boolean(),
            ])
            ->filters([TernaryFilter::make('is_published')->label('Tayang')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit'   => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
