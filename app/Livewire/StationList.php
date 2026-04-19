<?php

namespace App\Livewire;

use App\Models\Station; // Pastikan Model di-import
use Livewire\Component;

class StationList extends Component 
{
    public $userLat, $userLng, $lang = 'id';
    protected $listeners = ['updateLocation'];

    public function updateLocation($lat, $lng)
    {
        $this->userLat = $lat;
        $this->userLng = $lng;
    }

    public function calculateDistance($lat2, $lng2)
    {
        if (!$this->userLat || !$this->userLng || !$lat2 || !$lng2) {
            return 0;
        }

        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $this->userLat);
        $dLon = deg2rad($lng2 - $this->userLng);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($this->userLat)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return round($earthRadius * $c, 2);
    }

    // Menangani penggantian bahasa
    public function setLanguage($newLang) 
    {
        // Validasi agar hanya bahasa yang didukung yang bisa masuk
        if (in_array($newLang, ['id', 'en', 'cn'])) {
            $this->lang = $newLang;
        }
    }

    public function render()
    {
        return view('livewire.station-list', [
            'stations' => \App\Models\Station::orderBy('id', 'asc')->get()
        ]);
    }
    
    public function getWelcomeMessage($stationName)
    {
        $messages = [
            'id' => "Selamat datang di stasiun $stationName",
            'en' => "Welcome to $stationName Station",
            'cn' => "欢迎来到 $stationName 站",
        ];

        return $messages[$this->lang] ?? $messages['en'];
    }
}