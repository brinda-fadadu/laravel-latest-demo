<?php

namespace App\View\Components;

use App\Models\Shop;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class Vendors extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public string $title, public Collection $vendors)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.vendors');
    }
}
