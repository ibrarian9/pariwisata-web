<?php

namespace App\Livewire;

use App\Models\Destination;
use Livewire\Component;

class DestinationPage extends Component
{

    public $search = "";

    public function render()
    {
        $destinations = Destination::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('location', 'like', '%' . $this->search . '%')
            ->get();

        return view('livewire.destination-page', compact("destinations"));
    }
}
