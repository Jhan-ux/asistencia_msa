<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkScheduleResource\Pages;
use App\Models\WorkSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkScheduleResource extends Resource
{
    protected static ?string $model = WorkSchedule::class;
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Horarios';
    protected static ?string $modelLabel = 'Horario';
    protected static ?string $pluralModelLabel = 'Horarios';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->required()->label('Nombre'),
                Forms\Components\Select::make('organization_id')->relationship('organization', 'name')->label('Empresa'),
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TimePicker::make('monday_entry')->label('Lunes entrada'),
                        Forms\Components\TimePicker::make('monday_exit')->label('Lunes salida'),
                        Forms\Components\TimePicker::make('tuesday_entry')->label('Martes entrada'),
                        Forms\Components\TimePicker::make('tuesday_exit')->label('Martes salida'),
                        Forms\Components\TimePicker::make('wednesday_entry')->label('Miércoles entrada'),
                        Forms\Components\TimePicker::make('wednesday_exit')->label('Miércoles salida'),
                        Forms\Components\TimePicker::make('thursday_entry')->label('Jueves entrada'),
                        Forms\Components\TimePicker::make('thursday_exit')->label('Jueves salida'),
                        Forms\Components\TimePicker::make('friday_entry')->label('Viernes entrada'),
                        Forms\Components\TimePicker::make('friday_exit')->label('Viernes salida'),
                    ]),
                Forms\Components\TextInput::make('tolerance_minutes')->numeric()->default(5)->label('Tolerancia (min)'),
                Forms\Components\Toggle::make('is_active')->label('Activo')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('organization.name')->label('Empresa'),
                Tables\Columns\TextColumn::make('tolerance_minutes')->label('Tolerancia'),
                Tables\Columns\IconColumn::make('is_active')->label('Activo')->boolean(),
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
            'index' => Pages\ListWorkSchedules::route('/'),
            'create' => Pages\CreateWorkSchedule::route('/create'),
            'edit' => Pages\EditWorkSchedule::route('/{record}/edit'),
        ];
    }
}
