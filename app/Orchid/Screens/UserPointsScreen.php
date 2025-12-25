<?php

namespace App\Orchid\Screens;

use App\Models\UserPoint;
use Illuminate\Http\Request;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Toast;

class UserPointsScreen extends Screen
{
    public function name(): ?string
    {
        return 'Пользователи и очки';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Главная')->icon('home')->route('platform.index'),
            Button::make('Импорт пользователей')
                ->icon('cloud-download')
                ->method('importUsers')
                ->confirm('Добавить всех отсутствующих пользователей с 0 очками?'),
        ];
    }

    public function query(): iterable
    {
        return [
            'userPoints' => UserPoint::filters()
                ->defaultSort('id', 'asc')
                ->with('user')
                ->paginate(200),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('userPoints', [
                TD::make('user.id', 'ID пользователя'),
                TD::make('user.name', 'Имя пользователя'),
                TD::make('user.email', 'Email'),

                TD::make('points', 'Очки')
                    ->render(function (UserPoint $userPoint) {
                        return Input::make("points[{$userPoint->id}]")
                            ->type('number')
                            ->value($userPoint->points)
                            ->step(0.01)
                            ->min(0)
                            ->style('width:100px');
                    }),

                TD::make('actions', 'Действия')
                    ->render(function (UserPoint $userPoint) {
                        return Button::make('Сохранить')
                            ->method('updatePoints', [
                                'id' => $userPoint->id
                            ])
                            ->icon('check');
                    }),
            ]),
        ];
    }

    public function updatePoints(Request $request)
    {
        $id = $request->get('id');
        $points = $request->input("points.$id");

        $userPoint = UserPoint::findOrFail($id);
        $userPoint->points = $points;
        $userPoint->save();

        Toast::info('Очки обновлены.');
    }

    public function importUsers()
    {
        $importedCount = UserPoint::importMissingUsers();

        if ($importedCount > 0) {
            Toast::success("Добавлено {$importedCount} пользователей с 0 очками.");
        } else {
            Toast::info('Все пользователи уже есть в таблице.');
        }
    }
}
