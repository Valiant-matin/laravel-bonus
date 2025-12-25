<?php

namespace App\Orchid\Screens;

use App\Models\Rank;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\ColorPicker;

class RanksEditScreen extends Screen
{
    public $ranks;

    /**
     * Query data.
     *
     * @return array
     */
    public function query(Rank $ranks): iterable
    {
        $this->ranks = $ranks;

        return [
            'ranks' => $ranks,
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
        return [
            Button::make('Создать')
                ->icon('pencil')
                ->method('createOrUpdate')
                ->canSee(!$this->ranks->exists),

            Button::make('Обновить')
                ->icon('note')
                ->method('createOrUpdate')
                ->canSee($this->ranks->exists),

            Button::make('Удалить')
                ->icon('trash')
                ->method('remove')
                ->canSee($this->ranks->exists),
        ];
    }

    /**
     * Views.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('ranks.name')
                    ->title('Название')
                    ->required(),

                Input::make('ranks.points')
                    ->title('Очки')
                    ->type('number')
                    ->min(0)
                    ->required(),

                Input::make('ranks.color')
                    ->set('id', 'color-input')
                    ->title('Цвет')
                    ->type('color')
                    ->help('Выберите цвет'),
            ]),
        ];
    }

    public function createOrUpdate(Rank $ranks, Request $request)
    {

        $data = $request->get('ranks');
        $ranks->fill($data)->save();

        Toast::info('Запись успешно сохранена');

        return redirect()->route('platform.ranks.list');
    }

    public function save(Rank $ranks, Request $request)
    {
        $ranks->fill($request->get('ranks'))->save();

        Toast::info('Сохранено');
    }

    public function remove(Rank $ranks)
    {
        $ranks->delete();

        Toast::info('Удалено');

        return redirect()->route('platform.ranks.list');
    }
}
