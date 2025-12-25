<?php

namespace App\Orchid\Screens\UserPoints;

use App\Models\UserPointHistory;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Fields\Input;

class UserPointHistoryListScreen extends Screen
{
    public $name = 'История баллов';
    public $description = 'Список всех начислений и списаний баллов пользователей';

    public function query(): array
    {
        return [
            'Histories' => UserPointHistory::with('user')->filters()->defaultSort('id', 'desc')->paginate(),
        ];
    }

    public function commandBar(): array
    {
        return [
            Link::make('Начислить')
                ->icon('plus')
                ->route('platform.user_point_histories.create'),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('Histories', [
                TD::make('id', 'ID')->sort(),
                TD::make('user_id', 'Пользователь')->sort()->filter(Input::make())
                    ->render(function ($history) {
                        $user = $history->user;
                        if ($user) {
                            $avatar = $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name);
                            return '<div style="display:flex;align-items:center;gap:8px;">'
                                .'<img src="'.$avatar.'" alt="avatar" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">'
                                .'<span>'.$user->name.' <span style="color:#888;font-size:12px;">(ID: '.$user->id.')</span></span>'
                                .'</div>';
                        }
                        return 'ID: ' . $history->user_id;
                    }),
                TD::make('points', 'Баллы')->sort()->filter(Input::make())
                    ->render(function ($history) {
                        $icon = asset('images/icons/bonus_blue.png');
                        return '<span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:8px;font-weight:bold;background:transparent;color:#222;">'
                            . $history->points .
                            '<img src="'.$icon.'" alt="bonus" style="width:18px;height:18px;vertical-align:middle;">'
                            . '</span>';
                    }),
                TD::make('type', 'Тип')->sort()->filter(Input::make())
                    ->render(function ($history) {
                        if ($history->type === 'credit') {
                            return '<span style="color:green;font-weight:bold;"><i class="bs bi-arrow-up-circle"></i> Начисление</span>';
                        } elseif ($history->type === 'debit') {
                            return '<span style="color:red;font-weight:bold;"><i class="bs bi-arrow-down-circle"></i> Списание</span>';
                        }
                    }),
                TD::make('name_source', 'Источник')->sort()->width(300)->filter(Input::make())
                    ->render(function ($history) {
                        $source = $history->name_source;
                        
                        if ($history->product_id) {
                            $product = \App\Models\Product::find($history->product_id);
                            if ($product) {
                                $source = htmlspecialchars($product->name);
                            }
                        }
                        
                        return $source;
                    }),
                TD::make('source_type', 'Тип источника')->filter(Input::make())
                    ->render(function ($history) {
                        $gradientStyle = 'background:linear-gradient(90deg,#ff559f,#7f07f7,#075bf7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;';
                        return '<span style="'.$gradientStyle.'">'.htmlspecialchars($history->source_type).'</span>';
                    }),
                TD::make('created_at', 'Дата')->render(fn($h) => $h->created_at?->format('d.m.Y H:i')),
            ]),
        ];
    }
} 