<?php

namespace App\Filament\Resources\Menus\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->label('Nhãn')->searchable()->sortable(),
                TextColumn::make('parent.label')->label('Menu cha')->placeholder('— gốc —')->toggleable(),
                TextColumn::make('location')->label('Vị trí')->badge(),
                TextColumn::make('type')->label('Loại')->badge()->color('gray'),
                IconColumn::make('is_active')->label('Hiển thị')->boolean(),
                TextColumn::make('sort_order')->label('Thứ tự')->numeric()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('location')->options([
                    'header' => 'Header',
                    'footer' => 'Footer',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
