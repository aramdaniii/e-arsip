<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratResource\Pages;
use App\Filament\Resources\SuratResource\RelationManagers;
use App\Models\Surat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SuratResource extends Resource
{
    protected static ?string $model = Surat::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Surat';

    protected static ?string $modelLabel = 'Surat';

    protected static ?string $pluralModelLabel = 'Surat';

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_surat') || auth()->user()->hasRole('admin');
    }

    public static function canEdit($record): bool
    {
        // Admin can edit any surat
        if (auth()->user()->hasRole('admin')) {
            return true;
        }
        // Anggota cannot edit if already approved
        return auth()->user()->can('update_surat') && $record->user_id === auth()->id() && $record->status !== 'Disetujui';
    }

    public static function canDelete($record): bool
    {
        // Admin can delete any surat
        if (auth()->user()->hasRole('admin')) {
            return true;
        }
        // Anggota cannot delete if already approved
        return auth()->user()->can('delete_surat') && $record->user_id === auth()->id() && $record->status !== 'Disetujui';
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()->can('delete_any_surat') || auth()->user()->hasRole('admin');
    }

    public static function canView($record): bool
    {
        // Admin can view any surat, anggota can only view their own
        if (auth()->user()->hasRole('admin')) {
            return true;
        }
        return auth()->user()->can('view_surat') && $record->user_id === auth()->id();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Surat')
                    ->schema([
                        Forms\Components\TextInput::make('nomor_surat')
                            ->label('Nomor Surat')
                            ->nullable()
                            ->maxLength(255)
                            ->helperText('Diisi oleh HRD setelah disetujui'),
                        Forms\Components\TextInput::make('judul_surat')
                            ->label('Judul Surat')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('jenis_surat')
                            ->label('Jenis Surat')
                            ->options([
                                'Masuk' => 'Surat Masuk',
                                'Keluar' => 'Surat Keluar',
                            ])
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_surat')
                            ->label('Tanggal Surat')
                            ->required(),
                        Forms\Components\TextInput::make('instansi_pengirim')
                            ->label('Instansi Pengirim')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('ringkasan')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('file_surat')
                            ->label('File Surat')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('surat-files')
                            ->visibility('private')
                            ->downloadable()
                            ->previewable()
                            ->nullable(),
                        Forms\Components\FileUpload::make('file_pdf')
                            ->label('File PDF Tambahan')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('surat-pdfs')
                            ->visibility('private')
                            ->downloadable()
                            ->previewable()
                            ->nullable(),
                        Forms\Components\Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship('kategori', 'nama')
                            ->required()
                            ->searchable()
                            ->preload(),
                    ]),
                Forms\Components\Section::make('Catatan Penolakan')
                    ->schema([
                        Forms\Components\Textarea::make('alasan_penolakan')
                            ->label('Catatan Penolakan dari HRD')
                            ->disabled()
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->visible(function ($record) {
                        // Show to anggota when status is Ditolak
                        if (!auth()->user()->hasRole('admin') && $record && $record->status === 'Ditolak') {
                            return true;
                        }
                        return false;
                    })
                    ->columns(1),
                Forms\Components\Section::make('Status Persetujuan')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'Menunggu Persetujuan' => 'Menunggu Persetujuan',
                                'Disetujui' => 'Disetujui',
                                'Ditolak' => 'Ditolak',
                            ])
                            ->default('Menunggu Persetujuan')
                            ->disabled(fn () => !auth()->user()->hasRole('admin'))
                            ->required(),
                        Forms\Components\Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->visible(fn (callable $get) => $get('status') === 'Ditolak')
                            ->required(fn (callable $get) => $get('status') === 'Ditolak')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->visible(fn () => auth()->user()->hasRole('admin'))
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                if (!auth()->user()->hasRole('admin')) {
                    $query->where('user_id', auth()->id());
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('nomor_surat')
                    ->label('Nomor Surat')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('judul_surat')
                    ->label('Judul Surat')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'Menunggu Persetujuan',
                        'success' => 'Disetujui',
                        'danger' => 'Ditolak',
                    ]),
                Tables\Columns\BadgeColumn::make('jenis_surat')
                    ->label('Jenis Surat')
                    ->colors([
                        'success' => 'Masuk',
                        'warning' => 'Keluar',
                    ]),
                Tables\Columns\TextColumn::make('tanggal_surat')
                    ->label('Tanggal Surat')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('instansi_pengirim')
                    ->label('Instansi Pengirim')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengirim')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('file_surat')
                    ->label('File Surat')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-x-circle')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('file_pdf')
                    ->label('File PDF Tambahan')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-x-circle')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('alasan_penolakan')
                    ->label('Alasan Penolakan')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui Pada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Menunggu Persetujuan' => 'Menunggu Persetujuan',
                        'Disetujui' => 'Disetujui',
                        'Ditolak' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('jenis_surat')
                    ->label('Jenis Surat')
                    ->options([
                        'Masuk' => 'Surat Masuk',
                        'Keluar' => 'Surat Keluar',
                    ]),
                Tables\Filters\SelectFilter::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->iconButton(),
                Tables\Actions\EditAction::make()->iconButton(),
                Tables\Actions\DeleteAction::make()->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->iconButton(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSurats::route('/'),
            'create' => Pages\CreateSurat::route('/create'),
            'edit' => Pages\EditSurat::route('/{record}/edit'),
        ];
    }
}
