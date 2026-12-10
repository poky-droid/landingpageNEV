<?php

namespace App\Filament\Resources\Publications;

use App\Models\Publication;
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

use App\Filament\Resources\Publications\Pages;
use App\Filament\Resources\Venues\VenueResource;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static ?string $modelLabel = 'publikasi';

    protected static ?string $pluralModelLabel = 'Publikasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas paper')->columns(3)->schema([
                TextInput::make('title')->label('Judul')->required()->columnSpanFull(),
                TextInput::make('year')->label('Tahun')->numeric()->required()->default(now()->year),
                DatePicker::make('published_at')->label('Tanggal terbit')->native(false),
                Select::make('category')->label('Kategori')->required()->default('others')
                    ->options(collect(Publication::CATEGORIES)->map(fn ($c) => $c[0])->all()),
                TextInput::make('topic')->label('Topik (label pill)')->placeholder('Network Security'),
                Select::make('document_type')->label('Jenis dokumen')->default('Conference Paper')
                    ->options(['Conference Paper' => 'Conference Paper', 'Journal Article' => 'Journal Article', 'Proceedings' => 'Proceedings', 'Technical Report' => 'Technical Report']),
                TextInput::make('pages')->label('Halaman')->placeholder('112 - 118'),
            ]),
            Section::make('Penulis')->columns(2)->schema([
                Repeater::make('authors')->label('Penulis (urut)')->schema([
                    TextInput::make('name')->label('Nama')->required(),
                    TextInput::make('affil')->label('No. afiliasi')->placeholder('1, 2'),
                ])->columns(2)->defaultItems(1)->reorderable(),
                KeyValue::make('affiliations')->label('Afiliasi')->keyLabel('No.')->valueLabel('Institusi')
                    ->default(['1' => 'Network Evolution Laboratory, Telkom University Purwokerto']),
            ]),
            Section::make('Venue & identifier')->columns(3)->schema([
                Select::make('venue_id')->label('Venue (konferensi/jurnal)')
                    ->relationship('venueModel', 'name')->searchable()->preload()
                    ->createOptionForm(VenueResource::formComponents())
                    ->columnSpanFull(),
                TextInput::make('doi')->label('DOI')->placeholder('10.1109/…'),
                TextInput::make('publisher_url')->label('URL penerbit')->url()->columnSpan(2),
                Toggle::make('peer_reviewed')->default(true)->inline(false),
                TextInput::make('peer_review_status')->placeholder('Double-Blind Peer Review'),
                TextInput::make('license')->placeholder('Terindeks Penerbit'),
            ]),
            Section::make('Isi')->schema([
                Textarea::make('abstract')->rows(6),
                TagsInput::make('keywords'),
                Textarea::make('citation')->label('Sitasi (IEEE)')->rows(2),
                Repeater::make('contributions')->label('Kontribusi penulis')->simple(TextInput::make('text')->required())->defaultItems(0),
                Repeater::make('references')->label('Daftar pustaka')->simple(Textarea::make('text')->rows(2)->required())->defaultItems(0)->collapsible(),
            ]),
            Section::make('Berkas')->columns(3)->schema([
                FileUpload::make('thumbnail')->image()->disk(Media::disk())->visibility('public')->directory('publikasi')->maxSize(2048),
                FileUpload::make('poster_image')->label('Poster (gambar)')->image()->disk(Media::disk())->visibility('public')->directory('publikasi')->maxSize(5120),
                FileUpload::make('poster_file')->label('Poster (PDF)')->acceptedFileTypes(['application/pdf'])->disk(Media::disk())->visibility('public')->directory('publikasi')->maxSize(20480),
                FileUpload::make('pdf_file')->label('PDF')->acceptedFileTypes(['application/pdf'])->disk(Media::disk())->visibility('public')->directory('publikasi')->maxSize(20480),
                TextInput::make('research_group')->default('NEV Laboratory'),
                Toggle::make('is_published')->label('Tampilkan')->default(true)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                TextColumn::make('year')->label('Tahun')->sortable(),
                TextColumn::make('title')->label('Judul')->searchable()->limit(70)->wrap(),
                TextColumn::make('venueModel.name')->label('Venue')->limit(30)->placeholder('-'),
                TextColumn::make('authors_short')->label('Penulis'),
                TextColumn::make('category_label')->label('Kategori')->badge(),
                IconColumn::make('is_published')->label('Tampil')->boolean(),
            ])
            ->filters([SelectFilter::make('category')->label('Kategori')->options(collect(Publication::CATEGORIES)->map(fn ($c) => $c[0])->all())])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPublications::route('/'),
            'create' => Pages\CreatePublication::route('/create'),
            'edit'   => Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}
