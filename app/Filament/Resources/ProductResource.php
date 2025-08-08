<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fieldset::make('Product Details')->schema([
                    Grid::make(12)->schema([
                        TextInput::make('name')->required()->maxLength(150)->columnSpan(6),
                        Toggle::make('is_active')->label('Active')->default(true)->columnSpan(6),
                        Textarea::make('description')->rows(3)->columnSpan(12),
                    ]),
                ]),
                Fieldset::make('Images')->schema([
                    SpatieMediaLibraryFileUpload::make('images')
                        ->disk('public')
                        ->label('')
                        ->directory('products')
                        ->columnSpanFull()
                        ->image()
                        ->multiple()
                        ->downloadable()
                        ->moveFiles()
                        ->previewable()
                        ->imagePreviewHeight('250')
                        ->loadingIndicatorPosition('right')
                        ->panelLayout('integrated')
                        ->removeUploadedFileButtonPosition('right')
                        ->uploadButtonPosition('right')
                        ->uploadProgressIndicatorPosition('right')
                        ->panelLayout('grid')
                        ->reorderable()
                        ->openable()
                        ->downloadable(true)
                        ->previewable(true)
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file): string {
                            return (string) str($file->getClientOriginalName())->prepend('product-');
                        })
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '16:9',
                            '4:3',
                            '1:1',
                        ])->maxSize(2000)
                        ->imageEditorMode(2)
                        ->imageEditorEmptyFillColor('#fff000')
                        ->circleCropper()
                ]),
                Fieldset::make('Price Units')->schema([
                    Repeater::make('units')
                        ->relationship()
                        ->schema([
                            Grid::make(12)->schema([
                                TextInput::make('unit_name')
                                    ->label('Unit')
                                    ->placeholder('Half / Quarter / Full ...')
                                    ->required()
                                    ->maxLength(100)
                                    ->columnSpan(6),
                                TextInput::make('price')
                                    ->label('Price')
                                    ->numeric()
                                    ->prefix('$')
                                    ->required()
                                    ->columnSpan(6),
                            ]),
                        ])
                        ->defaultItems(0)
                        ->reorderable()
                        ->collapsible()
                        ->addActionLabel('Add unit'),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->columns([
                SpatieMediaLibraryImageColumn::make('')->circular(),
                TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Active'),
                TextColumn::make('units_count')->counts('units')->label('Units'),
                TextColumn::make('created_at')->dateTime()->since()->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Active')->boolean(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
