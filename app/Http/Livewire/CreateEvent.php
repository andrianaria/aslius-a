<?php

namespace App\Http\Livewire;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateEvent extends Component
{
    public $name;
    public $date;
    public $merchant_id = 1;
    public $event;
    public $isEditing = false;

    public function mount($event_id = null)
    {
        if ($event_id) {
            $this->isEditing = true;

            $this->event = Event::find($event_id);
            if ($this->event) {
                $this->name = strtoupper($this->event->name);
                $this->date = $this->event->date;
                $this->merchant_id = $this->event->merchant_id;
            }
        }
    }
    public function render()
    {
        return view('livewire.create-event');
    }

    public function createEvent()
    {
        $data = [
            'name' => $this->name,
            'date' => $this->date,
            'merchant_id' => 1, // Adjust as necessary
        ];
        if (!$this->isEditing) {
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;
            Event::create($data);
        } else {
            $data['updated_by'] = Auth::user()->id;
            $this->event->update($data);
        }
        // Reset fields after creation
        $this->resetFields();
        session()->flash('success_message', 'Event has been created.');
        return redirect()->route('events');
    }

    public function resetFields()
    {
        $this->name = '';
        $this->date = '';
        $this->merchant_id = '';
    }
}
