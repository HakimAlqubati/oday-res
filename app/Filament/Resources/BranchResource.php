<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BranchResource\Pages;
use App\Filament\Resources\BranchResource\RelationManagers;
use App\Filament\Resources\BranchResource\RelationManagers\ProductsRelationManager;
use App\Models\Branch;
use App\Models\Restaurant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Branch Details')->schema([
                    Grid::make(12)->schema([
                        Select::make('restaurant_id')
                            ->label('Restaurant')
                            ->options(Restaurant::query()->pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->columnSpan(6),
                        TextInput::make('name')->required()->maxLength(150)->columnSpan(6),
                        Toggle::make('is_active')->label('Active')->default(true)->columnSpan(6),
                        Textarea::make('description')->rows(3)->columnSpan(12),
                        TextInput::make('address')->label('Address')->columnSpan(12),
                        Grid::make(12)->schema([
                            TextInput::make('lat')->numeric()->label('Latitude')->columnSpan(6),
                            TextInput::make('lng')->numeric()->label('Longitude')->columnSpan(6),
                        ]),
                    ]),
                ]),
                Fieldset::make('Images')->schema([
                    SpatieMediaLibraryFileUpload::make('gallery')
                        ->collection('gallery')
                        ->multiple()
                        ->reorderable()
                        ->image()
                        ->downloadable()
                        ->openable(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')->striped()
            ->columns([
                SpatieMediaLibraryImageColumn::make('')->circular(),
                TextColumn::make('restaurant.name')->label('Restaurant')->sortable()->searchable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('address')->limit(30),
                TextColumn::make('lat')->label('Lat')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('lng')->label('Lng')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Active'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProductsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranches::route('/'),
            'create' => Pages\CreateBranch::route('/create'),
            'edit' => Pages\EditBranch::route('/{record}/edit'),
        ];
    }
}
