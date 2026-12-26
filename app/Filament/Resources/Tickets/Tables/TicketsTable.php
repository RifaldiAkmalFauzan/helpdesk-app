<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Schemas\Components\Grid;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Area Kerja')
                    ->searchable(),
                TextColumn::make('department')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'IT' => 'primary',
                        'GA' => 'warning',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Hardware' => 'warning',
                        'Software' => 'success',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Open' => 'info',
                        'In Progress' => 'warning',
                        'Resolved' => 'success',
                        'Closed' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('priority')
                    ->badge()
                    ->searchable(),
              TextColumn::make('reporter_display_name')
                    ->label('Reporter')
                    ->sortable(query: fn ($query, string $direction) => $query->orderBy('reporter_name', $direction)),
                TextColumn::make('phone_number')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn ($record) => $record->phone_number ? "https://wa.me/" . (str_starts_with(preg_replace('/[^0-9]/', '', $record->phone_number), '0') ? '62' . substr(preg_replace('/[^0-9]/', '', $record->phone_number), 1) : preg_replace('/[^0-9]/', '', $record->phone_number)) : null)
                    ->openUrlInNewTab()
                    ->searchable(),
                TextColumn::make('agent.name')
                    ->label('IT Staff')
                    ->sortable(),
                TextColumn::make('request_date')
                    ->label('Tgl Request')
                    ->date()
                    ->sortable(),
                TextColumn::make('rating_kepuasan')
                    ->label('Kepuasan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rating_respon')
                    ->label('Respon')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rating_kualitas')
                    ->label('Kualitas')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('sendSurvey')
                    ->label('Kirim Link Survei (WA)')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->url(fn ($record) => $record->phone_number ? "https://wa.me/" . (str_starts_with(preg_replace('/[^0-9]/', '', $record->phone_number), '0') ? '62' . substr(preg_replace('/[^0-9]/', '', $record->phone_number), 1) : preg_replace('/[^0-9]/', '', $record->phone_number)) . "?text=" . urlencode("Halo, perbaikan untuk tiket #" . $record->id . " (" . $record->title . ") telah selesai. Mohon kesediaannya untuk mengisi survei kepuasan singkat pada link berikut: " . route('public.survey.show', $record->token)) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->status === 'Resolved' && (auth()->user()?->role === \App\Enums\UserRole::Admin || auth()->user()?->role === \App\Enums\UserRole::ItStaff || auth()->user()?->role === \App\Enums\UserRole::GaStaff)),

                // Action to update status (General)
                Action::make('updateStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->form([
                        Select::make('status')
                            ->options([
                                'Open' => 'Open',
                                'In Progress' => 'In Progress',
                                'Resolved' => 'Resolved',
                                'Closed' => 'Closed',
                            ])
                            ->required(),
                        Select::make('agent_id')
                            ->label('Pilih Petugas (IT/GA)')
                            ->relationship('agent', 'name', fn ($query) => $query->whereIn('role', [\App\Enums\UserRole::ItStaff, \App\Enums\UserRole::GaStaff, \App\Enums\UserRole::Admin]))
                            ->searchable()
                            ->preload(),
                    ])
                    ->action(function (array $data, $record): void {
                        $record->update($data);
                    })
                    ->visible(fn () => auth()->user()?->role === \App\Enums\UserRole::Admin || auth()->user()?->role === \App\Enums\UserRole::ItStaff || auth()->user()?->role === \App\Enums\UserRole::GaStaff),

                // Action specifically for Resolve/Completion with Rating
                Action::make('resolve')
                    ->label('Konfirmasi & Beri Rating')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->form([
                        DatePicker::make('work_date')
                            ->label('Tanggal Selesai Pengerjaan')
                            ->default(now())
                            ->required(),
                        Grid::make(1)
                            ->schema([
                                Radio::make('rating_kepuasan')
                                    ->label('1. Bagaimana Tingkat Kepuasan Hasil Pengerjaan?')
                                    ->options([
                                        1 => '1 (Sangat tidak Puas)',
                                        2 => '2',
                                        3 => '3',
                                        4 => '4',
                                        5 => '5 (Sangat Puas)',
                                    ])
                                    ->inline()
                                    ->required(),
                                Radio::make('rating_respon')
                                    ->label('2. Bagaimana Respon Perbaikan IT?')
                                    ->options([
                                        1 => '1 (Sangat tidak Puas)',
                                        2 => '2',
                                        3 => '3',
                                        4 => '4',
                                        5 => '5 (Sangat Puas)',
                                    ])
                                    ->inline()
                                    ->required(),
                                Radio::make('rating_kualitas')
                                    ->label('3. Bagaimana Kualitas Pekerjaan IT?')
                                    ->options([
                                        1 => '1 (Sangat tidak Puas)',
                                        2 => '2',
                                        3 => '3',
                                        4 => '4',
                                        5 => '5 (Sangat Puas)',
                                    ])
                                    ->inline()
                                    ->required(),
                            ]),
                    ])
                    ->action(function (array $data, $record): void {
                        $record->update(array_merge($data, ['status' => 'Closed']));
                    })
                    ->visible(fn ($record) => 
                        ($record->status === 'In Progress' || $record->status === 'Resolved') && 
                        (auth()->user()?->role === \App\Enums\UserRole::Admin || auth()->id() === $record->user_id)
                    ),
                
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
