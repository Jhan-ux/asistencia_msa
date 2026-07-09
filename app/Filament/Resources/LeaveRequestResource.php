<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeaveRequestResource\Pages;
use App\Models\LeaveRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LeaveRequestResource extends Resource
{
    protected static ?string $model = LeaveRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Solicitudes';
    protected static ?string $modelLabel = 'Solicitud';
    protected static ?string $pluralModelLabel = 'Solicitudes';
    protected static ?string $navigationGroup = 'RRHH';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la solicitud')
                    ->schema([
                        Forms\Components\Select::make('employee_id')
                            ->relationship('employee', 'code')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->code} - {$record->first_name} {$record->last_name}")
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Empleado'),
                        Forms\Components\Select::make('type')
                            ->options([
                                'vacation' => 'Vacaciones',
                                'permission' => 'Permiso',
                                'medical_leave' => 'Descanso Médico',
                                'license' => 'Licencia',
                                'personal' => 'Personal',
                            ])
                            ->required()
                            ->label('Tipo'),
                        Forms\Components\DatePicker::make('start_date')
                            ->required()
                            ->label('Fecha inicio'),
                        Forms\Components\DatePicker::make('end_date')
                            ->required()
                            ->label('Fecha fin'),
                        Forms\Components\Textarea::make('reason')
                            ->required()
                            ->label('Motivo')
                            ->columnSpanFull(),
                    ])->columns(2),
                Forms\Components\Section::make('Aprobación')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pendiente',
                                'approved' => 'Aprobado',
                                'rejected' => 'Rechazado',
                                'cancelled' => 'Cancelado',
                            ])
                            ->required()
                            ->label('Estado'),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Motivo de rechazo')
                            ->visible(fn ($get) => $get('status') === 'rejected')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('employee.code')
                    ->label('Código')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('employee.fullName')
                    ->label('Empleado')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'vacation' => 'Vacaciones',
                        'permission' => 'Permiso',
                        'medical_leave' => 'Desc. Médico',
                        'license' => 'Licencia',
                        'personal' => 'Personal',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Inicio')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Fin')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state) => match($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'vacation' => 'Vacaciones',
                        'permission' => 'Permiso',
                        'medical_leave' => 'Descanso Médico',
                        'license' => 'Licencia',
                        'personal' => 'Personal',
                    ])
                    ->label('Tipo'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pendiente',
                        'approved' => 'Aprobado',
                        'rejected' => 'Rechazado',
                        'cancelled' => 'Cancelado',
                    ])
                    ->label('Estado'),
                Tables\Filters\Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Desde'),
                        Forms\Components\DatePicker::make('to')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('start_date', '>=', $date))
                            ->when($data['to'], fn ($q, $date) => $q->whereDate('end_date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Aprobar')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (LeaveRequest $record) => $record->update(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()]))
                    ->visible(fn (LeaveRequest $record) => $record->status === 'pending'),
                Tables\Actions\Action::make('reject')
                    ->label('Rechazar')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')->required()->label('Motivo de rechazo'),
                    ])
                    ->action(fn (LeaveRequest $record, array $data) => $record->update([
                        'status' => 'rejected',
                        'rejection_reason' => $data['rejection_reason'],
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                    ]))
                    ->visible(fn (LeaveRequest $record) => $record->status === 'pending'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeaveRequests::route('/'),
            'create' => Pages\CreateLeaveRequest::route('/create'),
            'edit' => Pages\EditLeaveRequest::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['employee', 'approver']);
    }
}