<?php

namespace App\Orchid\Screens\TextBlock;

use App\Models\TextBlock;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class TextBlockEditScreen extends Screen
{
    protected ?TextBlock $textBlock = null;

    public function query(TextBlock $textBlock): iterable
    {
        $this->textBlock = $textBlock;
        return [
            'textBlock' => $textBlock,
        ];
    }

    public function name(): ?string
    {
        return $this->textBlock->exists ? 'Редактирование блока' : 'Создать блок';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('check')
                ->method('save'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('textBlock.name')
                    ->title('Название')
                    ->required(),

                Input::make('textBlock.code')
                    ->title('Код')
                    ->required(),

                TextArea::make('textBlock.description')
                    ->title('Описание')
                    ->rows(10),
            ]),
        ];
    }

    public function save(TextBlock $textBlock, Request $request)
    {
        $data = $request->get('textBlock');

        $textBlock->fill($data);
        $textBlock->save();

        return redirect()->route('platform.textblocks.list');
    }
}
