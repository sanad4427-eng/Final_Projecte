<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FormInput extends Component
{
    public function __construct(
        public $label,
        public $name,
        public $value = null
    ) {}

    public function render()
    {
        return view('components.form-input');
    }
}
