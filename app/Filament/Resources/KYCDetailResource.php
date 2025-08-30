<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KYCDetailResource\Pages;
use App\Filament\Resources\KYCDetailResource\RelationManagers;
use App\Models\KYCDetail;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KYCDetailResource extends Resource
{
    protected static ?string $model = KYCDetail::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Documentation';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('client_id')
                    ->relationship('client', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('gst_number')
                    ->maxLength(255),
                Forms\Components\TextInput::make('company_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('company_address')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('authorized_person_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('authorized_person_phone')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('authorized_person_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('coordinator_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('coordinator_phone')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('coordinator_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('service_details')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('gst_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('authorized_person_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('authorized_person_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('authorized_person_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coordinator_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coordinator_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coordinator_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListKYCDetails::route('/'),
            'create' => Pages\CreateKYCDetail::route('/create'),
            'edit' => Pages\EditKYCDetail::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->hasPermission('view_kyc_details');
    }
    
    public static function canCreate(): bool
    {
        return auth()->user()->hasPermission('manage_kyc_details');
    }
}