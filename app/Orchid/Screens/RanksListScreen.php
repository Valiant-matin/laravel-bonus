<?php

namespace App\Orchid\Screens;

use Orchid\Support\Facades\Layout;
use App\Models\Rank;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class RanksListScreen extends Screen
{
    /**
     * Query data.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'ranks' => Rank::filters()
                ->defaultSort('id', 'asc')
                ->paginate(),
        ];
    }

    /**
     * Display header name.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Ранги';
    }

    /**
     * Button commands.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [Link::make('Создать запись')->icon('pencil')->route('platform.ranks.create'),];
    }

    /**
     * Views.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('ranks', [
                TD::make('id', 'ID')->sort(),
                TD::make('name', 'Название')->sort()->filter(Input::make()),
                TD::make('points', 'Очки')->sort()->filter(Input::make()),
                TD::make('color', 'Цвет')->sort()->filter(Input::make()),
                TD::make('created_at', 'Создано')->sort(),
                TD::make('updated_at', 'Обновлено')->sort(),
                TD::make('actions', 'Действия')
                    ->render(
                        fn(Rank $ranks) =>
                        Link::make('Редактировать')
                            ->route('platform.ranks.edit', $ranks->id)
                            ->icon('pencil')
                    ),
            ]),

            Layout::view('platform::partials.pagination', [
                'paginator' => $this->query()['ranks'],
            ]),

        ];
    }
}
