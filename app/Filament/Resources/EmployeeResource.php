<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Empleados';
    protected static ?string $modelLabel = 'Empleado';
    protected static ?string $pluralModelLabel = 'Empleados';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información personal')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')->required()->label('Nombres'),
                        Forms\Components\TextInput::make('last_name')->required()->label('Apellidos'),
                        Forms\Components\TextInput::make('document')->required()->unique(ignoreRecord: true)->label('Documento'),
                        Forms\Components\TextInput::make('phone')->label('Teléfono'),
                        Forms\Components\TextInput::make('email')
                            ->label('Correo del usuario')
                            ->email()
                            ->dehydrated(false)
                            ->formatStateUsing(fn ($record) => $record?->user?->email),
                    ])->columns(2),
                Forms\Components\Section::make('Datos laborales')
                    ->schema([
                        Forms\Components\TextInput::make('code')->required()->unique(ignoreRecord: true)->label('Código'),
                        Forms\Components\TextInput::make('position')->label('Cargo'),
                        Forms\Components\TextInput::make('department')->label('Departamento'),
                        Forms\Components\DatePicker::make('hire_date')->label('Fecha de contratación'),
                        Forms\Components\Select::make('branch_id')
                            ->relationship('branch', 'name')
                            ->label('Sucursal')
                            ->preload()
                            ->searchable(),
                        Forms\Components\Select::make('schedule_id')
                            ->relationship('schedule', 'name')
                            ->label('Horario')
                            ->preload()
                            ->searchable(),
                        Forms\Components\Toggle::make('is_remote')->label('Trabajo remoto'),
                        Forms\Components\Toggle::make('is_active')->label('Activo')->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Código')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fullName')->label('Nombre')->searchable(),
                Tables\Columns\TextColumn::make('document')->label('Documento')->searchable(),
                Tables\Columns\TextColumn::make('position')->label('Cargo'),
                Tables\Columns\TextColumn::make('department')->label('Departamento'),
                Tables\Columns\TextColumn::make('branch.name')->label('Sucursal'),
                Tables\Columns\IconColumn::make('is_active')->label('Activo')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('branch_id')->relationship('branch', 'name')->label('Sucursal'),
                Tables\Filters\SelectFilter::make('department')->label('Departamento'),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'branch', 'schedule']);
    }
}
