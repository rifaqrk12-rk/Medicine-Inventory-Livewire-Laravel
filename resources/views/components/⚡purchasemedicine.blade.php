<?php

use Livewire\Component;
use App\Models\medicine;
use App\Models\purchase_med;
use App\Models\supplier;
use Carbon\Carbon;
use Livewire\WithFileUploads;

new class extends Component
{
    public $medicine_name, $medicine_id, $supplier_name, $supplier_id, $billdate, $batch_no, $expiry_date, $type, $quantity, $price_per_unit, $bill_path;
    public $suggestion = [];
    public $suppliersuggestion = [];

    use WithFileUploads;

    public function updatedMedicineName()
    {

        if (strlen($this->medicine_name) > 1) {
        
            $this->suggestion=medicine::select('id','medicine_name')->where('medicine_name','like','%'.$this->medicine_name.'%')->limit(6)->get();

        } else {
            $this->suggestion = [];
        }
    }

    public function selectmedicine($id, $name)
    {

        $data = medicine::findOrFail($id);
        $this->medicine_name = $data->medicine_name;
        $this->medicine_id = $data->id;
        $this->suggestion = [];
    }

    public function updatedSupplierName()
    {

        if (strlen($this->supplier_name) > 1) {
            $this->suppliersuggestion = supplier::where('supplier_name', 'like', '%' . $this->supplier_name . '%')->limit(5)->get();
        } else {
            $this->suppliersuggestion = [];
        }
    }

    public function selectsupplier($id, $name)
    {

        $data = supplier::findOrFail($id);
        $this->supplier_id = $data->id;
        $this->supplier_name = $data->supplier_name;
        $this->suppliersuggestion = [];
    }

    public function save()
    {

        $this->validate([

            'medicine_id' => 'required',
            'supplier_id' => 'required',
            'billdate' => 'required',
            'batch_no' => 'required',
            'expiry_date' => 'required',
            'type' => 'required',
            'quantity' => 'required',
            'price_per_unit' => 'required',
            'bill_path' => 'required|file|mimes:pdf,png,jpeg,jpg|max:2048',

        ]);
        $billpath = null;
        if ($this->bill_path) {
            $billpath = $this->bill_path->store('purchasebills', 'public');
        }

        $data = purchase_med::create([




            'medicine_id' => $this->medicine_id,
            'supplier_id' => $this->supplier_id,
            'billdate' => $this->billdate,
            'batch_no' => $this->batch_no,
            'expiry_date' => $this->expiry_date,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'price_per_unit' => $this->price_per_unit,
            'total_price' => $this->quantity * $this->price_per_unit,
            'bill_path' => $billpath,
            'month' => Carbon::now()->month,
            'year' => Carbon::now()->year,
        ]);
        session()->flash('success', 'Inserted Successfully');
        $this->reset([
            'medicine_name',
            'medicine_id',
            'supplier_name',
            'supplier_id',
            'billdate',         // Fixed
            'batch_no',
            'expiry_date',
            'type',             // Fixed
            'quantity',
            'price_per_unit',   // Fixed
            'bill_path'
        ]);
    }
};
?>

<div>




        <div class="container bg-white py-5 rounded-4" style="max-width: 600px;">
            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>

            @endif
            <div class="row">
                <div class="col-md-12">
                    <h3 class="text-center">Purchase Now</h3>
                </div>



                <form wire:submit.prevent="save">

                    <input type="hidden" wire:model="medicine_id">
                    <input type="hidden" wire:model="supplier_id">

                    <div class="position-relative">
                        <label class="form-label fw-semibold">Select Medicine:</label>
                        <input type="text" class="form-control py-2 mb-2" wire:model.live="medicine_name" placeholder="Search Medicine Name">

                        @if (!empty($suggestion))
                        <div class="position-absolute bg-white shadow w-100" style="max-height:200px; z-index: 1000; overflow-y: auto;">
                            @foreach ($suggestion as $suggest)
                            <div class="p-2 border-bottom" wire:click="selectmedicine({{ $suggest->id }}, '{{ $suggest->medicine_name }}')" style="cursor: pointer;">
                                {{ $suggest->medicine_name }}
                            </div>
                            @endforeach
                           
                        </div>

                         @endif
                    </div>


                    <div class="position-relative">

                        <label class="form-label fw-semibold">Select Supplier:</label>
                        <input type="text" wire:model.live="supplier_name" class="form-control py-2" placeholder="Search Supplier Name">



                        @if (!empty($suppliersuggestion))
                        <div class="position-absolute bg-white shadow-sm w-100" style="max-height: 200px; overflow-y: auto; z-index:1000">
                            @foreach ($suppliersuggestion as $suggest)

                            <div class="p-2 border-bottom" wire:click="selectsupplier({{ $suggest->id }}, '{{ $suggest->supplier_name }}')" style="cursor:pointer">
                                {{ $suggest->supplier_name }}
                            </div>

                            @endforeach

                           

                        </div>
                         @endif
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Bill Date:</label>
                        <input type="date" wire:model.defer="billdate" class="form-control ">
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Batch_no:</label>
                        <input type="text" wire:model.defer="batch_no" class="form-control ">
                    </div>


                    <div class="mt-2">
                        <label class="form-label fw-semibold">Expiry_date:</label>
                        <input type="date" wire:model.defer="expiry_date" class="form-control ">
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Medicine Type:</label>
                        <select class="form-select " wire:model.defer="type">

                            <option value="">--Select Medicine Type--</option>
                            <option value="tablet">Tablet</option>
                            <option value="syrup">Syrup</option>
                            <option value="injection">Injection</option>
                            <option value="drop">Drop</option>
                            <option value="drip">Drip</option>

                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Quantity:</label>
                        <input type="number" wire:model.defer="quantity" class="form-control" placeholder="Enter Quantity">
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Price_per_unit:</label>
                        <input type="number" wire:model.defer="price_per_unit" class="form-control " placeholder="Enter Price Per Unit">
                    </div>

                    <div class="mt-2">
                        <label class="form-label fw-semibold">Bill_path:</label>
                        <input type="file" wire:model.defer="bill_path" class="form-control">
                    </div>

                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </div>


                </form>


            </div>
        </div>






</div>

