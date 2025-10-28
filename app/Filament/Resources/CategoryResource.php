<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-m-circle-stack';
    public static function getModelLabel(): string
    {
        return __('models.category.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('models.category.plural');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('الاسم')
                    ->placeholder('أدخل الاسم')
                    ->required()
                    ->maxLength(255),
                TextInput::make('ar_lang')
                    ->label('الاسم باللغة العربية')
                    ->placeholder('أدخل الاسم باللغة العربية')
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->label('الحالة')
                    ->options([
                        1 => __('input.active'),
                        0 => __('input.inactive'),
                    ])
                    ->default(1)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label(__('models.category.fields.Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ar_lang')
                    ->label(__('models.category.fields.ar_lang'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('input.status'))
                    ->getStateUsing(fn($record) => $record->status === 1 ? __('input.active') : __('input.inactive'))
                    ->badge()
                    ->color(fn($record) => $record->status === 1 ? 'success' : 'danger'),
                TextColumn::make('created_at')
                    ->label(__('input.created_at'))
                    ->dateTime('Y-m-d H:i:s'),
                TextColumn::make('updated_at')
                    ->label(__('input.updated_at'))
                    ->dateTime('Y-m-d H:i:s'),
                TextColumn::make('sub_categories_count')
                    ->label(__('input.sub_categories'))
                    ->counts('subCategories'),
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
            'index' => Pages\ManageCategories::route('/'),
        ];
    }
}
