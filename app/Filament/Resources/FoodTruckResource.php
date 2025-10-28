<?php

namespace App\Filament\Resources;

use App\Enums\FoodTruckStatus;
use App\Filament\Resources\FoodTruckResource\Pages;
use App\Filament\Resources\FoodTruckResource\RelationManagers;
use App\Models\FoodTruck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FoodTruckResource extends Resource
{
    protected static ?string $model = FoodTruck::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    public static function getModelLabel(): string
    {
        return __('models.food_truck.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('models.food_truck.plural');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Info')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->required(),
                        // restaurant type
                        Forms\Components\Select::make('restaurant_type')
                            ->relationship('restaurantType', 'name')
                            ->preload()
                            ->required()
                            ->label('Restaurant Type'),
                        Forms\Components\Select::make('status')
                            ->options([
                                1 => 'Active',
                                2 => 'Inactive',
                                3 => 'Suspend',
                                4 => 'Deleted',
                            ])
                            ->default(1)
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contact')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->tel(),
                        Forms\Components\TextInput::make('website')
                            ->url(),
                    ])
                    ->columns(2),

                //add working hours
                Forms\Components\Section::make('Working Hours')
                    ->schema([
                        Forms\Components\Repeater::make('workingHours')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('day')
                                    ->required(),
                                Forms\Components\TextInput::make('opening_time')

                                    ->required(),
                                Forms\Components\TextInput::make('closing_time')
                                    ->required(),
                            ])
                            ->collapsible()
                    ]),

                Forms\Components\Section::make('Associations')
                    ->schema([
                        Forms\Components\Select::make('categories')
                            ->multiple()
                            ->relationship('categories', 'name')
                            ->preload(),
                        Forms\Components\Select::make('subCategories')
                            ->multiple()
                            ->relationship('subCategories', 'name')
                            ->preload(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Images')
                    ->schema([
                        Forms\Components\FileUpload::make('images')
                            ->multiple()
                            ->image()
                            ->directory('food_truck_images')
                            ->preserveFilenames()
                            ->reorderable()
                            ->helperText('Upload multiple images'),
                    ]),

                Forms\Components\Section::make('Menu Items')
                    ->schema([
                        Forms\Components\Repeater::make('menuItems')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('name')->required(),
                                Forms\Components\Textarea::make('description'),
                                Forms\Components\TextInput::make('price')->numeric(),
                                Forms\Components\FileUpload::make('image')->image(),
                            ])
                            ->collapsible()
                            ->createItemButtonLabel('Add Menu Item'),
                    ]),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('name'),
                TextColumn::make('description'),
                TextColumn::make('user.name')->action(
                    //filter by user
                    // This will link to the user resource page
                    fn($record) => redirect()->route('filament.admin.resources.food-trucks.index', [
                        'tableFilters' => [
                            'user_id' => [
                                'value' => $record->user->id
                            ],
                        ]
                    ])
                )->label('Owner')
                    ->color('primary'),
                TextColumn::make('restaurantType.name')->label('Restaurant Type'),
                TextColumn::make('phone'),
                TextColumn::make('website'),
                TextColumn::make('status')->formatStateUsing(fn($record) => match ($record->status) {
                    FoodTruckStatus::ACTIVE->value => 'Active',
                    FoodTruckStatus::INACTIVE->value => 'Inactive',
                    FoodTruckStatus::SUSPEND->value => 'Suspend',
                    FoodTruckStatus::DELETED->value => 'Deleted',
                })->badge()->color(fn($record) => match ($record->status) {
                    FoodTruckStatus::ACTIVE->value => 'success',
                    FoodTruckStatus::INACTIVE->value => 'default',
                    FoodTruckStatus::SUSPEND->value => 'warning',
                    FoodTruckStatus::DELETED->value => 'error',
                }),
            ])
            ->filters([
                //filter by user
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->label('User'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        FoodTruckStatus::ACTIVE->value => 'Active',
                        FoodTruckStatus::INACTIVE->value => 'Inactive',
                        FoodTruckStatus::SUSPEND->value => 'Suspend',
                        FoodTruckStatus::DELETED->value => 'Deleted',
                    ])->label('Status'),
                    //filter by restaurant type
                Tables\Filters\SelectFilter::make('restaurant_type')
                    ->relationship('restaurantType', 'name')
                    ->label('Restaurant Type'),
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
            'index' => Pages\ManageFoodTrucks::route('/'),
        ];
    }
}
