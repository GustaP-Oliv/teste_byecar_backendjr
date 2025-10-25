<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * file não usado na aplicação
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
