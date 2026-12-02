<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SentWorkerResource\Pages;
use App\Models\SentWorker;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SentWorkerResource extends Resource
{
    protected static ?string $model = SentWorker::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Sent';

    protected static ?string $modelLabel = 'Missionary Support Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('field_name')->label('Field')->required()->maxLength(180),
                Forms\Components\TextInput::make('monthly_gift')->label('Monthly gift')->numeric(),
                Forms\Components\DatePicker::make('last_letter')->label('Last letter'),
                Forms\Components\Toggle::make('newsletter')->label('Newsletter this month'),
                Forms\Components\TextInput::make('sending_church')->label('Sending church')->required()->maxLength(180),
                Forms\Components\Textarea::make('prayer_need')->label('Prayer need')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('field_name')->label('Field')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('monthly_gift')->label('Monthly gift')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_letter')->label('Last letter')->date()->sortable(),
                Tables\Columns\IconColumn::make('newsletter')->label('Newsletter this month')->boolean(),
                Tables\Columns\TextColumn::make('sending_church')->label('Sending church')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prayer_need')->label('Prayer need')->limit(40)->toggleable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
