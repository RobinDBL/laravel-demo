<?php

use Livewire\Component;
use App\Models\Event;

new class extends Component
{
    public $events;

    public function mount() {
        $this->events = Event::all();
    }
};
?>

<div>
    @foreach($this->events as $event)
        <h1 class="text-6xl">{{ $event->name }}</h1>
        <p>{{ $event->description }}</p>
        @endforeach
</div>
