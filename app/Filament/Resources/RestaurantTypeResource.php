<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RestaurantTypeResource\Pages;
use App\Filament\Resources\RestaurantTypeResource\RelationManagers;
use App\Models\RestaurantType;
use Filament\Forms;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RestaurantTypeResource extends Resource
{
    protected static ?string $model = RestaurantType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function getModelLabel(): string
    {
        return __('models.restaurant_type.singular');
    }
    public static function getPluralModelLabel(): string
    {
        return __('models.restaurant_type.plural');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Restaurant Type')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('ar_lang')
                            ->label('Arabic Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('is_active')
                            ->label('Status')
                            ->options([
                                true => 'Active',
                                false => 'Inactive',
                            ])
                            ->default(true)
                            ->required(),
                        //select images from static folder
                        Forms\Components\Select::make('image')
                            ->label('Image')
                            ->options(function () {
                                $images = [];
                                $files = glob(public_path('images/restaurant_types/*.png', GLOB_BRACE));
                                foreach ($files as $file) {
                                    $filename = basename($file);
                                    $images[$filename] = view('filament.components.select-map-icon', [
                                        'image' => asset('images/restaurant_types/' . $filename),
                                        'name' => $filename,
                                    ])->render();
                                }
                                return $images;
                            })
                            ->allowHtml(true)
                            ->getOptionLabelUsing(function ($value) {
                                return view('filament.components.select-map-icon', [
                                    'image' => asset('images/restaurant_types/' . $value),
                                    'name' => $value,
                                ])->render();
                            })
                            ->required()
                            ->searchable()
                            ->placeholder('Select an image'),

                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('ar_lang')
                    ->label('Arabic Name')
                    ->sortable()
                    ->searchable(),

                // Tables\Columns\TextColumn::make('foodTrucks_count')
                //     ->label('Food Trucks Count')
                //     ->counts('foodTrucks')
                //     ->sortable(),

                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('Status')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Image')
                    ->square()

                    ->size(40),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ManageRestaurantTypes::route('/'),
        ];
    }
}
