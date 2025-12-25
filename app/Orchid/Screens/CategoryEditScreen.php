<?php

namespace App\Orchid\Screens;

use App\Models\Category;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\TextArea;

class CategoryEditScreen extends Screen
{
    public $categories;
    /**
     * Query data.
     *
     * @return array
     */
    public function query(Category $categories): iterable
    {
        $this->categories = $categories; // Присваиваем в свойство класса

        return [
            'categories' => $categories,
        ];
    }

    /**
     * Display header name.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Категории товаров';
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
                ->canSee(!$this->categories->exists),

            Button::make('Обновить')
                ->icon('note')
                ->method('createOrUpdate')
                ->canSee($this->categories->exists),

            Button::make('Удалить')
                ->icon('trash')
                ->method('remove')
                ->canSee($this->categories->exists),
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
                Input::make('categories.name')
                    ->title('Название')
                    ->required(),
            ]),
        ];
    }

    public function createOrUpdate(Category $categories, Request $request)
    {

        $data = $request->get('categories');
        $categories->fill($data)->save();

        Toast::info('Запись успешно сохранена');

        return redirect()->route('platform.categories.list');
    }

    public function save(Category $categories, Request $request)
    {
        $categories->fill($request->get('categories'))->save();

        Toast::info('Сохранено');
    }

    public function remove(Category $categories)
    {
        $categories->delete();

        Toast::info('Удалено');

        return redirect()->route('platform.categories.list');
    }
}
