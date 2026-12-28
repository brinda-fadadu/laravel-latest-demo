<?php

namespace App\View\Components;

use App\Models\Chatting;
use App\Traits\ChatTrait;
use App\Traits\RouteTrait;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class IncomingMessage extends Component
{
    use RouteTrait, ChatTrait;
    /**
     * Create a new component instance.
     */
    public function __construct(public Chatting $message, public $messenger, public string $currentUserType, public ?string $userType = null)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.incoming-message');
    }
}
