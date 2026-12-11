<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/** Layout halaman publik (landing): <x-guest-layout title="..."> */
class GuestLayout extends Component
{
    public function __construct(public ?string $title = null)
    {
    }

    public function render(): View
    {
        return view('layouts.guest');
    }
}
