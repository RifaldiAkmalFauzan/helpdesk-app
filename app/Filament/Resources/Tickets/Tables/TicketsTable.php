<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Enums\UserRole;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $q) use ($search): void {
                            $q->where('reporter_name', 'like', "%{$search}%")
                                ->orWhereHas('reporter', fn (Builder $sub) => $sub->where('name', 'like', "%{$search}%"));
                        });
                    })
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('reporter_name', $direction)),
                TextColumn::make('phone_number')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(function ($record): ?string {
                        if (! $record->phone_number) {
                            return null;
                        }

                        $digits = preg_replace('/[^0-9]/', '', $record->phone_number);
                        $waNumber = str_starts_with($digits, '0')
                            ? '62' . substr($digits, 1)
                            : $digits;

                        return 'https://wa.me/' . $waNumber;
                    })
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
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rating_kualitas')
                    ->label('Kualitas')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label('Department')
                    ->options([
                        'IT' => 'IT',
                        'GA' => 'GA',
                    ]),
                SelectFilter::make('category')
                    ->label('Category')
                    ->options([
                        'Hardware' => 'Hardware',
                        'Software' => 'Software',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Open' => 'Open',
                        'In Progress' => 'In Progress',
                        'Resolved' => 'Resolved',
                        'Closed' => 'Closed',
                    ]),
                SelectFilter::make('priority')
                    ->label('Priority')
                    ->options([
                        'Low' => 'Low',
                        'Medium' => 'Medium',
                        'High' => 'High',
                    ]),
                Filter::make('request_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('request_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('request_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Action::make('sendSurvey')
                    ->label('Kirim Link Survei (WA)')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->url(function ($record): ?string {
                        if (! $record->phone_number) {
                            return null;
                        }

                        $digits = preg_replace('/[^0-9]/', '', $record->phone_number);
                        $waNumber = str_starts_with($digits, '0')
                            ? '62' . substr($digits, 1)
                            : $digits;

                        $message = 'Halo, perbaikan untuk tiket #' . $record->id . ' (' . $record->title . ') telah selesai. Mohon kesediaannya untuk mengisi survei kepuasan singkat pada link berikut: ' . route('public.survey.show', $record->token);

                        return 'https://wa.me/' . $waNumber . '?text=' . urlencode($message);
                    })
                    ->openUrlInNewTab(),
                Action::make('updateStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-arrow-path')
                    ->form([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'Open' => 'Open',
                                'In Progress' => 'In Progress',
                                'Resolved' => 'Resolved',
                                'Closed' => 'Closed',
                            ])
                            ->required(),
                        Select::make('agent_id')
                            ->label('Pilih Petugas (IT/GA)')
                            ->relationship(
                                'agent',
                                'name',
                                fn (Builder $query) => $query->whereIn('role', [
                                    UserRole::ItStaff,
                                    UserRole::GaStaff,
                                    UserRole::Admin,
                                ]),
                            )
                            ->searchable()
                            ->preload(),
                    ])
                    ->action(function (array $data, $record): void {
                        $record->update($data);
                    })
                    ->visible(fn (): bool => in_array(auth()->user()?->role, [
                        UserRole::Admin,
                        UserRole::ItStaff,
                        UserRole::GaStaff,
                    ], true)),
            ]);
    }
}