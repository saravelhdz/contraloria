<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Modal extends Component
{
    public $id;
    public $title;
    public $formAction;
    public $method;
    public $size;

    public function __construct($id, $title, $formAction = '#', $method = 'POST', $size = 'lg')
    {
        $this->id = $id;
        $this->title = $title;
        $this->formAction = $formAction;
        $this->method = strtoupper($method);
        $this->size = $size;
    }

    public function render()
    {
        return view('components.modal');
    }
}
