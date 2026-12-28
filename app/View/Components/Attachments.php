<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Enums\GlobalConstant;
use App\Utils\FileManagerLogic;

class Attachments extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public array $attachments, public int $messageId, public bool $isCustomer = false) 
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.attachments');
    }

    public function hasValidExtension($attachment): bool
    {
        if (empty($attachment['key'])) {
            return false;
        }

        return in_array($this->getExtension($attachment), GlobalConstant::DOCUMENT_EXTENSION);
    }

    public function getExtension($attachment): string
    {
        return strrchr($attachment['key'], '.');
    }

    public function getIcon($attachment): string
    {
        return in_array($this->getExtension($attachment), ['.pdf', '.doc', 'docx', '.txt']) ? 'word-icon' : 'default-icon';
    }

    public function getSize($attachment): ?string
    {
        return FileManagerLogic::getFileSize($attachment['path']);
    }
}
