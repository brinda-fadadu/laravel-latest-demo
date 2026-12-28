<?php

namespace App\View\Components\Producer;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Map extends Component
{

    public function __construct(public $producers)
    {
    }

 
    public function render(): View|Closure|string
    {
        return view('components.producer.map');
    }
}
