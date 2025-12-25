<?php

namespace App\Orchid\Screens;

use App\Models\Product;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class ProductsListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'products' => Product::with('category')
                ->filters()
                ->defaultSort('id', 'desc')
                ->paginate(),
        ];
    }

    public function name(): ?string
    {
        return 'Товары';
    }

    public function description(): ?string
    {
        return 'Полный список товаров с возможностью сортировки и фильтрации';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить товар')
                ->icon('plus')
                ->route('platform.products.create')
                ->class('btn btn-primary'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('products', [
                TD::make('id', 'ID')
                    ->sort()
                    ->alignCenter(),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(TD::FILTER_TEXT)
                    ->render(function (Product $product) {
                        return Link::make($product->name)
                            ->route('platform.products.edit', $product);
                    }),

                TD::make('price', 'Цена')
                    ->sort()
                    ->render(fn(Product $product) => 
                        '<span class="text-nowrap">'.number_format($product->price, 2, '.', ' ').' ₽</span>')
                    ->alignRight(),

                TD::make('category.name', 'Категория')
                    ->sort('categoryId')
                    ->render(function (Product $product) {
                        return $product->category?->name ?? '<span class="text-muted">Без категории</span>';
                    }),

                TD::make('photos', 'Фото')
                    ->render(function (Product $product) {
                        if (empty($product->photos) || !is_array($product->photos) || empty($product->photos[0]['url'])) {
                            return '<span class="text-muted">-</span>';
                        }
                        $html = '<div class="d-flex flex-wrap gap-1">';
                        $photos = array_slice($product->photos, 0, 3);
                        foreach ($photos as $photo) {
                            if (empty($photo['url'])) continue;
                            $html .= '<img src="' . $photo['url'] . '" alt="Фото товара" class="img-thumbnail" style="width: 70px; height: auto; object-fit: cover;">';
                        }
                        if (count($product->photos) > 3) {
                            $html .= '<div class="badge bg-secondary ms-1" style="font-size: 10px;">+' . (count($product->photos) - 3) . '</div>';
                        }
                        $html .= '</div>';
                        return $html;
                    }),
                
                TD::make('is_hidden', 'Активен')
                    ->sort()
                    ->render(function (Product $product) {
                        return $product->is_hidden
                            ? '<span class="badge bg-danger">Скрыт</span>'
                            : '<span class="badge bg-success">Активен</span>';
                    })
                    ->alignCenter(),             

                TD::make('date', 'Дата')
                    ->sort()
                    ->render(fn(Product $product) => $product->date ? $product->date->format('d.m.Y') : ''),

                TD::make('updated_at', 'Добавлен')
                    ->sort()
                    ->render(fn(Product $product) => $product->updated_at->format('d.m.Y H:i')),

                TD::make('actions', '')
                    ->render(fn(Product $product) => 
                        Link::make()
                            ->icon('pencil')
                            ->route('platform.products.edit', $product)
                            ->class('btn btn-sm btn-dark'))
                    ->alignRight(),
            ]),
        ];
    }
}