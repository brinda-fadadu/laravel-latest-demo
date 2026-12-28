<?php

namespace App\View\Components\Producer;

use App\Models\Shop;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Thumbnail extends Component
{
    public $currentDate;

    public function __construct(public $shop, public? bool $showAddress = false)
    {
        $this->currentDate = now()->format('Y-m-d');
    }

    public function render(): View|Closure|string
    {
        return view('components.producer.thumbnail');
    }
}
