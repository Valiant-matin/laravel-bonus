<?php

namespace App\Orchid\Screens\UserPoints;

use App\Models\UserPointHistory;
use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Layout;
use Illuminate\Http\Request;
use App\Orchid\Layouts\UserPoints\UserPointHistoryEditLayout;

class UserPointHistoryEditScreen extends Screen
{
    public $name = 'Редактирование истории баллов';
    public $description = 'Добавление или редактирование записи истории баллов пользователя';
    public $exists = false;
    public $history;

    public function query(UserPointHistory $history): array
    {
        $this->exists = $history->exists;
        $this->history = $history;
        return [
            'history' => $history,
        ];
    }

    public function commandBar(): array
    {
        return [
            Button::make($this->exists ? 'Сохранить' : 'Начислить')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): array
    {
        return [
            UserPointHistoryEditLayout::class,
        ];
    }

    public function save(UserPointHistory $history, Request $request)
    {
        $data = $request->get('history');
    
        if (!empty($data['user_id']) && !empty($data['points'])) {
            $userPoint = \App\Models\UserPoint::firstOrCreate([
                'user_id' => $data['user_id'],
            ]);
    
            $newTotalPoints = $userPoint->points + $data['points'];
    
            if ($newTotalPoints > 50) {
                \Orchid\Support\Facades\Alert::error('Баллы пользователя не могут превышать 50. Пожалуйста, скорректируйте количество баллов.');
                return redirect()->back()->withInput();
            }
    
            $userPoint->points = $newTotalPoints;
            $userPoint->save();
        }
    
        $history->fill($data)->save();
    
        \Orchid\Support\Facades\Alert::info('История баллов успешно сохранена');
    
        return redirect()->route('platform.user_point_histories.list');
    }
} 