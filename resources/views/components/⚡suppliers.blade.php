<?php

use Livewire\Component;
use App\Models\supplier;

new class extends Component {

    public $suppliername, $phone, $address;

    protected $rules = [
        'suppliername' => 'required',
        'phone'        => 'required',
        'address'      => 'required',
    ];

    public function store()
    {

        $this->validate();
        $name = ucfirst(strtolower($this->suppliername));
        $phone = $this->phone;
        $address = ucfirst(strtolower($this->address));
        supplier::create([

            'supplier_name' => $name,
            'phone' => $phone,
            'address' => $address,

        ]);
        $this->reset(['suppliername', 'phone', 'address']);
        session()->flash('success', 'Inserted Successfully');
    }
};
?>

<div>

    <div class="container rounded-4" style="max-width: 500px;">
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="row bg-white shadow">
            <div class="col-md-12 mt-3">
                <h1 class="text-center display-1 ">💧</h1>
                <h3 class="text-center fw-semibold">Add Suppliers</h3>
            </div>
            <form wire:submit.prevent="store" class="py-5">


                <div class="col-md-12 p-1">
                    <label for="supplier" class="form-label">Supplier Name</label>
                    <input type="text" wire:model="suppliername" class="form-control" placeholder="Enter Supplier Name">
                    @error('suppliername')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 p-1">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" wire:model="phone" class="form-control" placeholder="Enter Phone Number">
                    @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <div class="col-md-12 p-1">
                    <label for="supplier" class="form-label">Address</label>
                    <input type="text" wire:model="address" class="form-control mb-2" placeholder="Enter Address">
                    @error('address')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">Submit</button>




            </form>
        </div>



    </div>



</div>