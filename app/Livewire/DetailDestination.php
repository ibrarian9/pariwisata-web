<?php

namespace App\Livewire;

use App\Models\Destination;
use Livewire\Component;

class DetailDestination extends Component
{
    public $destination;

    public function mount($id)
    {
        $this->destination = Destination::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.detail-destination');
    }
}
