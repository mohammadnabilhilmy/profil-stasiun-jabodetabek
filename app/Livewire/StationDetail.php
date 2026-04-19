<?php

namespace App\Livewire;

use Livewire\Component;

class StationDetail extends Component
{
    public $station;
public $lang = 'id';

public function mount($slug)
{
    // Mengambil data stasiun berdasarkan slug di URL
    $this->station = \App\Models\Station::where('slug', $slug)->first();
}

    public function render()
    {
        return view('livewire.station-detail');
    }
}
