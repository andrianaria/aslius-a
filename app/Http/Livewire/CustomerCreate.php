<?php

// app/Http/Livewire/CustomerCreate.php

namespace App\Http\Livewire;

use App\Models\City;
use Livewire\Component;
use App\Models\Customer;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Validation\Rule;

class CustomerCreate extends Component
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

    public function mount($customerId = null)
    {
        $this->bankList = Config::get('banks.bank_list');
        $this->cities = City::all();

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
        if (!$this->isEditing) {
            // Normalize phone early
            $normalizedPhone = $this->normalizePhone($this->phone);
            $this->phone = $normalizedPhone;

            // Duplicate checks BEFORE validate(), so we can show a toast and highlight the field.
            $existsInCustomers = Customer::query()
                ->whereRaw($this->sqlNormalizeExpr('phone') . ' = ?', [$normalizedPhone])
                ->when($this->isEditing && $this->customer?->id, fn ($q) => $q->where('id', '!=', $this->customer->id))
                ->exists();

            // Adjust the column if yours is different (e.g., 'phone' or 'billing_phone')
            $existsInSalesOrders = SalesOrder::query()
                ->whereRaw($this->sqlNormalizeExpr('phone_number') . ' = ?', [$normalizedPhone])
                ->exists();

            if ($existsInCustomers || $existsInSalesOrders) {
                $where = [];
                if ($existsInCustomers) {
                    $where[] = 'customers';
                }
                if ($existsInSalesOrders) {
                    $where[] = 'sales orders';
                }

                $this->addError('phone', 'This phone number is already used in: ' . implode(' and ', $where) . '.');
                $this->dispatchBrowserEvent('showToast', [
                    'type' => 'warning',
                    'message' => 'Cannot save: phone number already exists in ' . implode(' and ', $where) . '.'
                ]);
                return;
            }
        }

        $data = $this->validate([
            'name' => 'required|string',
            'email' => 'string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'string',
            'bank_name' => 'string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
            'bank_branch' => 'string',
            'postal_code' => 'string',
            'shipping_fee' => 'numeric',
        ]);

        $data['customer_id'] = $this->generateCustomerId();

        // Perform the necessary actions to save the category
        if ($this->isEditing) {
            $data['updated_by'] = Auth::user()->merchant_id;
            $this->customer->update($data);
        } else {
            $data['merchant_id'] = Auth::user()->merchant_id;
            $data['created_by'] = Auth::user()->merchant_id;
            $data['updated_by'] = Auth::user()->merchant_id;
            $this->customer->create($data);
            $this->reset(['customer']);
        }

        session()->flash('success_message',  'Customer "' . $data['name'] . '" is created.');

        return redirect('/customers');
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

        return view('livewire.customer-create');
    }

    private function normalizePhone(?string $raw): string
    {
        if (!$raw) return '';
        // Keep digits only
        $digits = preg_replace('/\D+/', '', $raw);

        // If starts with 62 (Indonesia), convert to 0
        if (strpos($digits, '62') === 0) {
            $digits = '0' . substr($digits, 2);
        }

        // If already starts with 0, keep it. Otherwise, leave as-is.
        if (strpos($digits, '0') !== 0 && strlen($digits) > 0) {
            // fallback: add leading 0 (optional — comment out if you don’t want this)
            $digits = '0' . $digits;
        }

        return $digits;
    }

    /**
     * SQL expression that normalizes a phone column into 0xxxxxxxxxx for comparison.
     * MySQL 8+ version (uses REGEXP_REPLACE). Use it in whereRaw bindings.
     */
    private function sqlNormalizeExpr(string $column): string
    {
        // 1) strip non-digits, 2) if starts with 62 -> replace with 0 + rest, else keep
        return "(
        CASE
            WHEN REGEXP_REPLACE($column, '[^0-9]', '') REGEXP '^62'
                THEN CONCAT('0', SUBSTRING(REGEXP_REPLACE($column, '[^0-9]', ''), 3))
            ELSE REGEXP_REPLACE($column, '[^0-9]', '')
        END
    )";
    }
}
