<?php

use Livewire\Component;
use App\Models\medicine;

new class extends Component
{
    public $medname;

        public function store(){

            $mediname=ucfirst(strtolower($this->medname));

            medicine::create([

                'medicine_name'=>$mediname
            ]);
            $this->reset('medname');
           session()->flash('success','Inserted Successfully');
        }


};
?>

<div>

    <div class="container rounded-4" style="max-width: 500px;">
        @if (session('success'))
            <div class="alert alert-danger">{{ session('success') }}</div>        
        @endif
        <div class="row bg-white shadow">
            <div class="col-md-12 mt-3">
                <h1 class="text-center display-1 ">💧</h1>
                <h3 class="text-center fw-semibold">Add Medicine</h3>
            </div>
            <form wire:submit.prevent="store" class="py-5">


                <div class="col-md-12 p-3">
                    <label for="medicine" class="form-label">Add Medicine</label>
                    <input type="text" wire:model="medname" class="form-control" placeholder="Enter Medicine Name">
                </div>

                <button type="submit" class="btn btn-primary w-100">Submit</button>

                
                

            </form>
        </div>



    </div>

</div>