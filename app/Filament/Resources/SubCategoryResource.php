<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubCategoryResource\Pages;
use App\Filament\Resources\SubCategoryResource\RelationManagers;
use App\Models\SubCategory;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubCategoryResource extends Resource
{
    protected static ?string $model = SubCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';
    public static function getModelLabel(): string
    {
        return __('models.sub_category.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('models.sub_category.plural');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('models.sub_category.fields.Name'))
                    ->placeholder(__('models.sub_category.fields.Name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('ar_lang')
                    ->label(__('models.category.fields.ar_lang'))
                    ->placeholder(__('models.category.fields.ar_lang_placeholder'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('status')
                    ->label(__('input.status'))
                    ->options([
                        1 => __('input.active'),
                        0 => __('input.inactive'),
                    ])
                    ->default(1)
                    ->required(),
                Forms\Components\Select::make('categories')
                    ->label(__('models.sub_category.fields.category'))
                    ->multiple()
                    ->required()
                    ->relationship('category', 'name')
                    ->default(fn($record) => $record ? $record->category_id : null)
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label("ID")
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label(__('models.category.fields.Name'))
                    ->sortable()
                    ->searchable(),
                TextColumn::make('ar_lang')
                    ->label(__('models.category.fields.ar_lang'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('status')
                    ->label(__('input.status'))
                    ->getStateUsing(fn($record) => $record->status === 1 ? __('input.active') : __('input.inactive'))
                    ->badge()
                    ->color(fn($record) => $record->status === 1 ? 'success' : 'danger'),
                TextColumn::make('created_at')
                    ->label(__('models.category.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('updated_at')
                    ->label(__('models.category.fields.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->searchable(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSubCategories::route('/'),
        ];
    }
}
