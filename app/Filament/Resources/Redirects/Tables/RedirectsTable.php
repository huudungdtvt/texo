<?php

namespace App\Filament\Resources\Redirects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RedirectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('from_path')->label('Nguồn')->searchable()->sortable(),
                TextColumn::make('to_path')->label('Đích')->searchable(),
                TextColumn::make('status_code')->label('Mã')->badge(),
                IconColumn::make('is_active')->label('Kích hoạt')->boolean(),
                TextColumn::make('hits')->label('Lượt')->numeric()->sortable(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
