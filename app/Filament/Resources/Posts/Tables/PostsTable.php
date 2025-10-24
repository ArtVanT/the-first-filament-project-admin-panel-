<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('title')->label('Title')->sortable()->searchable(),
                TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
                TextColumn::make('published_at')->label('Published At')->dateTime()->sortable(),
                TextColumn::make('status')->badge()->icon('heroicon-m-pencil-square') // Icon for "draft" state
    ->iconPosition('before') ->color(fn (string $state): string => match ($state) {
                    'Published' => 'success',
                    'Reviewing' => 'warning',
                    'Draft' => 'gray',
                    'rejected' => 'danger',
                    default => 'gray',
                    
                }),
            ])
            ->filters([
                //
               Filter::make('added')->schema([
                Select::make('sort_order')->options([
                    'oldest' => 'Oldest First',
                    'newest' => 'Newest First',
                ])
               ])->query(function (Builder $query, array $data): Builder{
                if(empty($data['sort_order'])){
                    return $query;

                }

                return $data['sort_order'] === 'oldest'
                    ? $query->oldest()
                    : $query->latest();
               }),
               Filter::make('published')->label('published posts')->query(fn ($query) => $query->whereNotNull('published_at')->where('published_at', '<=', now())),
               Filter::make('scheduled')->label('scheduled posts')->query(fn ($query) => $query->whereNotNull('published_at')->where('published_at', '>', now())),
               Filter::make('draft')->label('draft posts')->query(fn ($query) => $query->whereNull('published_at')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
