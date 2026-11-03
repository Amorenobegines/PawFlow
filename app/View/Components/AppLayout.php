<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** Componente de diseño principal */
class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     * @return View la vista que representa el componente
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
