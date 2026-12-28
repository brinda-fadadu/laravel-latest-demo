<?php

namespace App\View\Components;

use App\Models\Post;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class MediaLibrary extends Component
{
    public $mediaLibrary;

    public $nextMedia = null;

    public $noOfItemsToDisplay = 5;

    public $remainingMedia = 0;

    public function __construct(public Post $post)
    {
        $this->remainingMedia = $this->total() - $this->noOfItemsToDisplay;

        $this->mediaLibrary = $post->mediaFiles->take($this->noOfItemsToDisplay);

        if($this->exceededItemsToDisplay()) {
            $this->nextMedia = $post->mediaFiles
                ->take($this->noOfItemsToDisplay + 1)
                ->last();
        }
    }

    public function total() {
        return $this->post->mediaFiles->count();
    }

    public function exceededItemsToDisplay(): bool
    {
        return $this->total() > $this->noOfItemsToDisplay;
    }

    public function render(): View|Closure|string
    {
        return view('components.media-library');
    }
}
