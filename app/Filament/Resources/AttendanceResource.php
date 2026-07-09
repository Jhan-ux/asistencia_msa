<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Asistencias';
    protected static ?string $modelLabel = 'Asistencia';
    protected static ?string $pluralModelLabel = 'Asistencias';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('employee_id')->relationship('employee', 'code')->label('Empleado')->required(),
                Forms\Components\DatePicker::make('date')->label('Fecha')->required(),
                Forms\Components\DateTimePicker::make('entry_time')->label('Entrada'),
                Forms\Components\DateTimePicker::make('exit_time')->label('Salida'),
                Forms\Components\TextInput::make('status')->label('Estado'),
                Forms\Components\Textarea::make('observations')->label('Observaciones')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.code')->label('Código')->searchable(),
                Tables\Columns\TextColumn::make('employee.fullName')->label('Empleado')->searchable(),
                Tables\Columns\TextColumn::make('date')->label('Fecha')->date()->sortable(),
                Tables\Columns\TextColumn::make('entry_time')->label('Entrada')->dateTime('H:i'),
                Tables\Columns\TextColumn::make('exit_time')->label('Salida')->dateTime('H:i'),
                Tables\Columns\TextColumn::make('status')->label('Estado'),
                Tables\Columns\TextColumn::make('worked_minutes')->label('Minutos trabajados'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('employee_id')->relationship('employee', 'code')->label('Empleado'),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Desde'),
                        Forms\Components\DatePicker::make('to')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('date', '>=', $date))
                            ->when($data['to'], fn ($q, $date) => $q->whereDate('date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('employee');
    }
}
