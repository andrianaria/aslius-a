<?php

namespace App\Http\Livewire;

use App\Models\City;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Validation\Rule;
use LivewireUI\Modal\ModalComponent;

class CustomerCreateModal extends ModalComponent
{
    public $name;
    public $email = '';
    public $phone;
    public $address;
    public $bank_name = '';
    public $account_number = '';
    public $account_name = '';
    public $bank_branch = '';
    public $bankList = [];
    public $postal_code = '';
    public $shipping_fee = 0;
    public $isEditing = false;
    public $customer;
    public $city = '';
    public $cities;

    // public $modalMaxWidth = 'modal-custom-width';


    public function mount($customerId = null)
    {
        $this->bankList = Config::get('banks.bank_list');
        $this->cities = City::orderBy('name')->get();

        if ($customerId) {
            $this->customer = Customer::find($customerId);
            $this->name = $this->customer->name;
            $this->email = $this->customer->email;
            $this->phone = $this->customer->phone;
            $this->address = $this->customer->address;
            $this->bank_name = $this->customer->bank_name;
            $this->city = $this->customer->city;
            $this->account_number = $this->customer->account_number;
            $this->account_name = $this->customer->account_name;
            $this->bank_branch = $this->customer->bank_branch;
            $this->postal_code = $this->customer->postal_code;
            $this->shipping_fee = $this->customer->shipping_fee;
            $this->isEditing = true;
        } else {
            $this->customer = new Customer();
        }
    }

    public function store()
    {
        $data = $this->validate([
            'name' => 'required|string',
            'email' => 'string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'string',
            'bank_name' => 'string',
            'account_number' => 'nullable|string',
            'account_name' => 'nullable|string',
            'bank_branch' => 'string',
            'postal_code' => 'string',
            'shipping_fee' => 'numeric',
        ]);

        $data['customer_id'] = $this->generateCustomerId();
        $id = null;

        // Perform the necessary actions to save the category
        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->merchant_id;
            $this->customer->update($data);
            $id = $this->customer->id;
        } else {
            $data['merchant_id'] = Auth::user()->merchant_id;
            $data['created_by'] = Auth::user()->merchant_id;
            $data['updated_by'] = Auth::user()->merchant_id;
            $customer = $this->customer->create($data);
            $id = $customer->id;
            $this->reset(['customer']);
        }

        $this->emit('customerCreated', ['id' => $id, 'name' => $data['name'], 'phone' => $data['phone']]);
        $this->closeModal();
    }

    public function generateCustomerId()
    {
        $lastFourDigits = substr(preg_replace("/[^0-9]/", "", $this->phone), -4);
        $firstName = explode(' ', trim($this->name))[0]; // Extract the first name
        $nameWithoutSpaces = str_replace(' ', '', $firstName);
        $customerId = $lastFourDigits . '_' . strtoupper($nameWithoutSpaces);
        return $customerId;
    }

    public function render()
    {
        $this->bankList = Config::get('banks.bank_list');

        return view('livewire.customer-create-modal');
    }
}
