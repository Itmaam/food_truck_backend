<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrivacyPolicyResource\Pages;
use App\Models\PrivacyPolicy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PrivacyPolicyResource extends Resource
{
    protected static ?string $model = PrivacyPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'إعدادات التطبيق';
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('models.privacy_policy.singular');
    }
    public static function getPluralModelLabel(): string
    {
        return __('models.privacy_policy.plural');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //add only one item to this table
                Forms\Components\Section::make('Privacy Policy')
                    ->schema([

                        Forms\Components\RichEditor::make('content')
                            ->label('Content')
                            ->required(),
                        Forms\Components\RichEditor::make('content_ar')
                            ->label('Content (Arabic)')
                            ->required(),
                        Forms\Components\Select::make('is_active')
                            ->label('Status')
                            ->options([
                                true => 'Active',
                                false => 'Inactive',
                            ])
                            ->default(1)
                            ->required(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('content')
                    ->label('Content')
                    ->limit(50)
                    ->wrap()
                    ->searchable(),
                Tables\Columns\BooleanColumn::make('is_active')
                    ->label('Status')
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime(),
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
            'index' => Pages\ManagePrivacyPolicies::route('/'),
        ];
    }
}
