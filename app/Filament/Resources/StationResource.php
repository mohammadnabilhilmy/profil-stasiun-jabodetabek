<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StationResource\Pages;
use App\Filament\Resources\StationResource\RelationManagers;
use App\Models\Station;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
            
            Forms\Components\TextInput::make('slug')
    ->required()
    ->unique(ignoreRecord: true) // Memastikan tidak ada slug yang kembar
    ->helperText('URL ramah mesin pencari, akan terisi otomatis dari nama stasiun.'),
            Forms\Components\TextInput::make('station_class') // Sesuaikan dengan database (station_class)
        ->required()
        ->placeholder('Contoh: A, B, atau C'),

    Forms\Components\TextInput::make('latitude')
        ->numeric() // Pastikan hanya bisa diisi angka
        ->placeholder('-6.2099'),

    Forms\Components\TextInput::make('longitude')
        ->numeric()
        ->placeholder('106.8502'),
            
            Forms\Components\Select::make('station_class')
                ->options([
                    'A+' => 'A+',
                    'A' => 'A',
                    'B' => 'B',
                    'C' => 'C',
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                ])->required(),

            Forms\Components\Tabs::make('Konten Multibahasa')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Indonesia (ID)')
                        ->schema([
                            Forms\Components\RichEditor::make('description.id')->label('Deskripsi (ID)'),
                            Forms\Components\RichEditor::make('history.id')->label('Sejarah (ID)'),
                        ]),
                    Forms\Components\Tabs\Tab::make('English (EN)')
                        ->schema([
                            Forms\Components\RichEditor::make('description.en')->label('Description (EN)'),
                            Forms\Components\RichEditor::make('history.en')->label('History (EN)'),
                        ]),
                    Forms\Components\Tabs\Tab::make('Chinese (CN)')
                        ->schema([
                            Forms\Components\RichEditor::make('description.cn')->label('Description (CN)'),
                            Forms\Components\RichEditor::make('history.cn')->label('History (CN)'),
                        ]),
                ])->columnSpanFull(),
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
            'index' => Pages\ListStations::route('/'),
            'create' => Pages\CreateStation::route('/create'),
            'edit' => Pages\EditStation::route('/{record}/edit'),
        ];
    }
    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->weight('bold'),
            
            Tables\Columns\BadgeColumn::make('class')
                ->colors([
                    'danger' => 'A+',
                    'danger' => 'A',
                    'warning' => 'B',
                    'success' => 'C',
                    'danger' => '1',
                    'warning' => '2',
                    'success' => '3',
                ]),
            
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('class')
                ->options([
                    'A+' => 'A+',
                    'A' => 'A',
                    'B' => 'B',
                    'C' => 'C',
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                ]),
        ]);
}
}
