<?php

namespace App\Orchid\Screens\TextBlock;

use App\Models\TextBlock;
use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class TextBlockListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'textblocks' => TextBlock::latest()->paginate()
        ];
    }

    public function name(): ?string
    {
        return 'Текстовые блоки';
    }

    public function description(): ?string
    {
        return 'Список текстовых блоков с сортировкой и фильтрацией';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить блок')
                ->icon('plus')
                ->route('platform.textblocks.create')
                ->class('btn btn-primary'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('textblocks', [
                TD::make('id', 'ID')
                    ->sort()
                    ->width('80px')
                    ->alignCenter(),

                TD::make('name', 'Название')
                    ->sort()
                    ->filter(TD::FILTER_TEXT)
                    ->render(fn(TextBlock $block) =>
                        Link::make($block->name)
                            ->route('platform.textblocks.edit', $block)
                    ),

                TD::make('code', 'Код')
                    ->sort()
                    ->filter(TD::FILTER_TEXT),

                TD::make('description', 'Описание')
                    ->render(function (TextBlock $block) {
                        if (empty($block->description)) {
                            return '<span class="text-muted">-</span>';
                        }
                        return e(mb_strimwidth($block->description, 0, 100, '...'));
                    }),

                TD::make('created_at', 'Добавлено')
                    ->sort()
                    ->width('120px')
                    ->render(fn(TextBlock $block) => $block->created_at?->format('d.m.Y') ?? '-'),

                TD::make('actions', '')
                    ->width('50px')
                    ->render(fn(TextBlock $block) =>
                        Link::make()
                            ->icon('pencil')
                            ->route('platform.textblocks.edit', $block)
                            ->class('btn btn-sm btn-dark'))
                    ->alignRight(),
            ]),
        ];
    }
}
