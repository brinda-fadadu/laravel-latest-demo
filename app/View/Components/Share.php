<?php

namespace App\View\Components;

use App\Models\Share as ModelsShare;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Share extends Component
{
    public array $links = [];
    
    public function __construct(public string $url)
    {
        $this->links = ModelsShare::currentPage($url)
            ->facebook()
            ->twitter()
            ->linkedin()
            ->telegram()
            ->getRawLinks();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.share');
    }
}
