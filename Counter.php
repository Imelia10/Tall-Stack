<?php
namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 100;
    public $nama = '';
    public $isOpen = false;

    public function mount()
    {
        $this->count =  $this->count * 200;
    }

    public function updated($property)
        {
            logger("Properti $property diperbarui");
        }

    public function increment()
    {
        $this->count++;
    }

     public function decrement()
    {
        $this->count--;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}