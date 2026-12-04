<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class Closed extends Component
{
    #[Layout('layouts.livewire.close')]
    public function render()
    {
        return view('livewire.closed');
    }
}
