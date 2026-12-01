<?php

namespace App\Livewire;

use App\Models\Car;
use Livewire\Component;

class CarComparison extends Component
{
    public $carOne = null;
    public $carTwo = null;

    public function render()
    {
        $cars = Car::with('brand')
            ->orderBy('created_at', 'desc')
            ->get();

        $carOneData = $this->carOne
            ? Car::with('brand')->find($this->carOne)
            : null;

        $carTwoData = $this->carTwo
            ? Car::with('brand')->find($this->carTwo)
            : null;

        return view('livewire.car-comparison', [
            'cars' => $cars,
            'carOneData' => $carOneData,
            'carTwoData' => $carTwoData,
        ]);
    }
}