<?php

namespace App\Filament\Resources;

use App\Enums\UserStatus;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    public static function getModelLabel(): string
    {
        return __('models.user.singular');
    }

    public static function getPluralModelLabel(): string
    {

        return __('models.user.plural');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Info')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('models.user.fields.name'))
                            ->placeholder(__('models.user.fields.name_placeholder'))
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label(__('models.user.fields.email'))
                            ->placeholder(__('models.user.fields.email_placeholder'))
                            ->email()
                            ->unique(ignoreRecord: true, column: 'email')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('type')
                            ->label(__('models.user.fields.type'))
                            ->options([
                                'admin' => 'Admin',
                                'user' => 'User',
                            ])
                            ->default('user')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label(__('models.user.fields.status'))
                            ->options([
                                UserStatus::ACTIVE->value => 'Active',
                                UserStatus::INACTIVE->value => 'Inactive',
                                UserStatus::SUSPEND->value => 'Suspend',
                                UserStatus::DELETED->value => 'Deleted',
                            ])
                            ->default(UserStatus::ACTIVE->value)
                            ->required(),
                    ])
                    ->columns(2),
                //section for password and ignore when editing
                Forms\Components\Section::make('Password')
                    ->hidden(fn($record) => $record !== null)
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->label(__('models.user.fields.password'))
                            ->placeholder(__('models.user.fields.password_placeholder'))
                            ->password()
                            ->minLength(8)
                            ->confirmed()
                            ->dehydrateStateUsing(fn($state) => bcrypt($state)),
                        Forms\Components\TextInput::make('password_confirmation')
                            ->label(__('models.user.fields.password_confirmation'))
                            ->placeholder(__('models.user.fields.password_confirmation_placeholder'))
                            ->password()
                            ->same('password')
                    ])->columns(2),

            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('name'),
                TextColumn::make('email'),
                //count of food trucks associated with the user
                TextColumn::make('food_trucks_count')
                    ->label('Food Trucks')
                    ->counts('foodTrucks')
                    ->sortable()
                    ->color('primary')

                    ->action(function ($record) {
                        //show modal with food trucks associated with the user
                        return redirect()->route('filament.admin.resources.food-trucks.index', [
                            'tableFilters' => [
                                'user_id' => [
                                    'value' => $record->id
                                ],
                            ]
                        ]);
                    }),
                TextColumn::make('type')
                    ->formatStateUsing(fn($record) => match ($record->type) {
                        'admin' => 'Admin',
                        'user' => 'User',
                        'vendor' => 'Vendor',
                        default => 'Unknown',
                    })
                    ->badge()
                    ->color(fn($record) => match ($record->type) {
                        'admin' => 'primary',
                        'user' => 'success',
                        'vendor' => 'warning',
                        default => 'default',
                    }),
                TextColumn::make('status')->formatStateUsing(fn($record) => match ($record->status) {
                    UserStatus::ACTIVE->value => 'Active',
                    UserStatus::INACTIVE->value => 'Inactive',
                    UserStatus::SUSPEND->value => 'Suspend',
                    UserStatus::DELETED->value => 'Deleted',
                })->badge()->color(fn($record) => match ($record->status) {
                    UserStatus::ACTIVE->value => 'success',
                    UserStatus::INACTIVE->value => 'default',
                    UserStatus::SUSPEND->value => 'warning',
                    UserStatus::DELETED->value => 'error',
                }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('change_status')
                    // ->visible(fn($record) => $record->user_type != UserType::ADMIN)
                    ->label(__('input.change_status'))
                    ->form(fn($record) => [
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                UserStatus::ACTIVE->value => 'Active',
                                UserStatus::INACTIVE->value => 'Inactive',
                                UserStatus::SUSPEND->value => 'Suspend',
                                UserStatus::DELETED->value => 'Deleted',
                            ])
                            ->default($record->status)
                            ->required(),
                    ])
                    ->action(function ($data, $record) {

                        $status = $data['status'] ?? $record->status;
                        User::where('id', $record->id)->update([
                            'status' => $status
                        ]);
                    })
                    ->modalHeading('Change Status'),
                Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
