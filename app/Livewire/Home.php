<?php

namespace App\Livewire;

use App\Models\Destination;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $destination = Destination::limit(3)->get();

        return view('livewire.home', compact('destination'));
    }
}
