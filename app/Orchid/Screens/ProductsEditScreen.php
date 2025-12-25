<?php

namespace App\Orchid\Screens;

use App\Models\Product;
use App\Models\Category;
use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Upload;
use Illuminate\Http\Request;
use Orchid\Attachment\Models\Attachment;

class ProductsEditScreen extends Screen
{
    /**
     * @var Product
     */
    public $product;

    /**
     * Query data.
     */
    public function query(Product $product): iterable
    {
        $this->product = $product;

        $currentPhotoIds = $product->exists 
            ? collect($product->photos)->pluck('id')->toArray() 
            : [];

        return [
            'product' => $product,
            'photos' => $currentPhotoIds,
        ];
    }

    /**
     * Display header name.
     */
    public function name(): ?string
    {
        return $this->product->exists ? 'Редактировать товар' : 'Создать товар';
    }

    /**
     * Display header description.
     */
    public function description(): ?string
    {
        return 'Управление информацией о товарах.';
    }

    /**
     * Button commands.
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Создать товар')
                ->icon('pencil')
                ->method('save')
                ->canSee(!$this->product->exists),

            Button::make('Обновить')
                ->icon('note')
                ->method('save')
                ->canSee($this->product->exists),

            Button::make('Удалить')
                ->icon('trash')
                ->method('remove')
                ->canSee($this->product->exists),
        ];
    }

    /**
     * Views.
     */
    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('product.name')
                    ->title('Название')
                    ->required()
                    ->value($this->product->name ?? ''),

                TextArea::make('product.description')
                    ->title('Описание')
                    ->required()
                    ->value($this->product->description ?? ''),

                Input::make('product.price')
                    ->title('Цена')
                    ->type('number')
                    ->step(0.01)
                    ->min(0)
                    ->required()
                    ->value($this->product->price ?? 0),

                Select::make('product.categoryId')
                    ->fromModel(Category::class, 'name', 'id')
                    ->title('Категория')
                    ->required()
                    ->value($this->product->categoryId ?? ''),

                DateTimer::make('product.date')
                    ->title('Дата')
                    ->format('Y-m-d')
                    ->required()
                    ->value($this->product->date ?? now()->format('Y-m-d')),

                CheckBox::make('product.is_hidden')
                    ->title('Скрыть товар')
                    ->sendTrueOrFalse()
                    ->value((bool)($this->product->is_hidden ?? false)),
                
                Upload::make('photos')
                    ->title('Фотографии товара')
                    ->multiple()
                    ->maxFiles(10)
                    ->acceptedFiles('image/*')
                    ->value(fn() => $this->product->photos ? collect($this->product->photos)->pluck('id')->toArray() : []),
            ]),
        ];
    }

    /**
     * Save product.
     */
    public function save(Product $product, Request $request)
    {
        $validated = $request->validate([
            'product.name' => 'required|string|max:255',
            'product.description' => 'nullable|string',
            'product.price' => 'required|numeric|min:0',
            'product.categoryId' => 'required|exists:categories,id',
            'product.date' => 'required|date',
            'product.is_hidden' => 'nullable|boolean',
        ]);
    
        $data = $validated['product'];
        $data['is_hidden'] = $request->input('product.is_hidden', false);
    
        if ($request->has('photos')) {
            $photos = Attachment::whereIn('id', $request->input('photos', []))
                ->get()
                ->map(function ($attachment) {
                    return [
                        'id' => $attachment->id,
                        'url' => $attachment->url(),
                        'path' => $attachment->path,
                        'name' => $attachment->original_name,
                    ];
                })
                ->toArray();
            $data['photos'] = $photos;
        } else {
            $data['photos'] = $product->exists ? $product->photos : [];
        }
    
        $product->fill($data)->save();
    
        Toast::success('Товар успешно сохранен');
        return redirect()->route('platform.products.edit', $product);
    }    

    /**
     * Remove product.
     */
    public function remove(Product $product)
    {
        if ($product->photos) {
            Attachment::whereIn('id', collect($product->photos)->pluck('id'))->delete();
        }
        
        $product->delete();

        Toast::info('Товар успешно удален');

        return redirect()->route('platform.products.list');
    }
}
