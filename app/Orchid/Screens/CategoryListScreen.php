<?php

namespace App\Orchid\Screens;

use Orchid\Support\Facades\Layout;
use App\Models\Category;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class CategoryListScreen extends Screen
{
    /**
     * Query data.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'categories' => Category::filters()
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
        return 'Категории товаров';
    }

    /**
     * Button commands.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [Link::make('Создать запись')->icon('pencil')->route('platform.categories.create'),];
    }

    /**
     * Views.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('categories', [
                TD::make('id', 'ID')->sort(),
                TD::make('name', 'Название')->sort()->filter(Input::make()),
                TD::make('actions', 'Действия')
                    ->render(
                        fn(Category $categories) =>
                        Link::make('Редактировать')
                            ->route('platform.categories.edit', $categories->id)
                            ->icon('pencil')
                    ),
            ]),

            Layout::view('platform::partials.pagination', [
                'paginator' => $this->query()['categories'],
            ]),

        ];
    }
}
