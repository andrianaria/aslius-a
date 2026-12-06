<?php

namespace App\Http\Livewire;

use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use LivewireUI\Modal\ModalComponent;

class SupplierCreateModal extends ModalComponent
{
    public $name;
    public $email;
    public $phone = '';
    public $address = '';
    public $isEditing = false;
    public $supplier;

    public function mount($supplierId = null)
    {
        if ($supplierId) {
            $this->supplier = Supplier::find($supplierId);
            $this->name = $this->supplier->name;
            $this->email = $this->supplier->email;
            $this->phone = $this->supplier->phone;
            $this->address = $this->supplier->address;
            $this->isEditing = true;
        } else {
            $this->supplier = new Supplier();
        }
    }

    public function store()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('suppliers')->ignore($this->supplier->id ?? null)],
            'phone' => 'string',
            'address' => 'string',
        ]);

        // Perform the necessary actions to save the supplier
        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->id;
            $supplier = $this->supplier->update($data);
        } else {
            $data['merchant_id'] = Auth::user()->merchant_id;
            $data['created_by'] = Auth::user()->id;
            $data['updated_by'] = Auth::user()->id;
            $supplier = $this->supplier->create($data);
            $this->reset(['supplier']);
        }

        session()->flash('success_message',  'Supplier "' . $data['name'] . '" has been successfully saved.');

        return redirect('/purchase-orders/create/' . $supplier->id);
    }

    public function render()
    {
        return view('livewire.supplier-create-modal');
    }

    public static function modalMaxWidth(): string
    {
        return '3xl';
    }
}
