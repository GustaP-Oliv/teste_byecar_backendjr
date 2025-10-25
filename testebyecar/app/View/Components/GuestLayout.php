<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * File não usado na aplicação
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
