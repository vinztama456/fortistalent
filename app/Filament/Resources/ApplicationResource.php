<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Domains\Hiring\Models\Application;
use App\Domains\Hiring\Enums\ApplicationStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    /* =======================
     | FORM
     =======================*/
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options(
                    collect(ApplicationStatus::cases())
                        ->mapWithKeys(fn ($s) => [$s->value => $s->name])
                )
                ->required(),
        ]);
    }

    /* =======================
     | TABLE
     =======================*/
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Candidate'),

                Tables\Columns\TextColumn::make('jobPosition.title'),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => strtoupper($state))
                    ->colors([
                        'gray' => ApplicationStatus::APPLIED->value,
                        'warning' => ApplicationStatus::LEARNING->value,
                        'info' => ApplicationStatus::EXAM->value,
                        'primary' => ApplicationStatus::INTERVIEW->value,
                        'success' => ApplicationStatus::FINAL->value,
                    ]),

                Tables\Columns\TextColumn::make('applied_at')
                    ->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    /* =======================
     | RBAC
     =======================*/
    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view applications');
    }

    public static function canCreate(): bool
    {
    return false;
    }


    public static function canEdit($record): bool
    {
        return auth()->user()?->can('update application status');
    }

    /* =======================
     | PAGES
     =======================*/
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}
