<?php

namespace App\Orchid\Layouts\UserPoints;

use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;

class UserPointHistoryEditLayout extends Rows
{
    protected function fields(): array
    {
        return [
            Select::make('history.user_id')
                ->fromModel(\App\Models\User::class, 'name')
                ->title('Пользователь')
                ->required(),
            
            Select::make('history.source_combined')
                ->title('Источник (Activity)')
                ->help('Начните вводить название для поиска')
                ->empty(),
        ];
    }
}
