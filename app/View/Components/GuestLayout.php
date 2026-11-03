<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** Componente de diseño para usuarios no autenticados */
class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     * @return View la vista que representa el componente
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
