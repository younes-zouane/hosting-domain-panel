<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render()
    {
        $user = auth()->user();

        // If not logged in, use default Breeze layout
        if (!$user) {
            return view('layouts.app');
        }

        // If admin
        if ($user->role === 'admin') {
            return view('layouts.admin');
        }

        // If client (or anything else)
        return view('layouts.client');
    }


}
