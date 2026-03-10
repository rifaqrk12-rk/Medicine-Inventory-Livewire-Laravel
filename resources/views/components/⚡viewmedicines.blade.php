<?php

use Livewire\Component;
use App\Models\purchase_med;
use App\Models\medicine;
use App\Models\supplier;
use Livewire\WithPagination;

new class extends Component
{
    public $month = null;
    public $year = null;
    public $billpath = null;
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    public function getPurchaseProperty()
    {

        $data = purchase_med::with(['medicine', 'supplier'])  // medicine aur supplier dono
            ->when($this->month, function ($query) {
                $query->whereMonth('billdate', $this->month);
            })
            ->when($this->year, function ($query) {
                $query->whereYear('billdate', $this->year);
            })
            ->orderBy('id', 'asc')  // latest purchases pehle
            ->paginate(5);
        return $data;
    }

    public function filter()
    {

        $this->resetPage();
    }

    public function viewbill($id)
    {

        $data = purchase_med::findOrFail($id);
        $this->billpath = $data->bill_path;
        $this->dispatch('openModal');
    }
};
?>

<div>

    <div class="container mt-3">
        <form wire:submit.prevent="filter">
            <div class="row d-flex align-items-center">
                <div class="col-md-4">
                    <select class="form-select" wire:model="month">
                        <option value="">--Select Month--</option>
                        @for ($i=1; $i<=12; $i++)
                            @php
                            $monthname=date('F',mktime(0,0,0,$i,1));
                            @endphp
                            <option value="{{ $i }}">{{ $monthname }}</option>
                            @endfor
                    </select>
                </div>

                <div class="col-md-4">
                    <select class="form-select" wire:model="year">
                        <option value="">--Select Year--</option>

                        @php
                        $curentyear=date('Y');
                        @endphp

                        @for ($y=$curentyear; $y>2024; $y--)

                        <option value="{{ $y }}">{{ $y }}</option>

                        @endfor

                    </select>


                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>

            </div>

        </form>

    </div>


    <table class="table mt-4">

        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Supplier Name</th>
                <th>Supplier Phone</th>
                <th>Supplier Address</th>
                <th>Bill Date</th>
                <th>Batch No</th>
                <th>Medicine Type</th>
                <th>Quantity</th>
                <th>Price Per Unit</th>
                <th>Total Price</th>
                <th>View Bill</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($this->Purchase as $data)



            <tr>
                <td>{{ $data->medicine->medicine_name }}</td>
                <td>{{ $data->supplier->supplier_name }}</td>
                <td>{{ $data->supplier->phone }}</td>
                <td>{{ $data->supplier->address }}</td>
                <td>{{ $data->billdate }}</td>
                <td>{{ $data->batch_no }}</td>
                <td>{{ $data->type}}</td>
                <td>{{ $data->quantity}}</td>
                <td>{{ $data->price_per_unit}}</td>
                <td>{{ $data->total_price}}</td>
                <td>
                    <button type="button" class="btn btn-primary" wire:click="viewbill({{ $data->id }})">View</button>
                </td>

            </tr>




            @endforeach



        </tbody>

    </table>
    <div class="mt-4 d-flex justify-content-center">
        {{ $this->Purchase->links() }}
    </div>

    <div class="modal fade" id="mymodal" tabindex="-1">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>View Bill</h3>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    @if ($billpath)
                    {{-- Direct iframe for all file types --}}
                    <iframe src="{{ asset('storage/' . $billpath) }}"
                        width="100%"
                        height="500px"
                        style="border: 1px solid #ddd; border-radius: 4px; object-fit: contain;" >
                    </iframe>

                    @endif


                </div>
            </div>
        </div>

    </div>

    <script>
        Livewire.on('openModal', () => {

            let mymodal = document.getElementById('mymodal');
            var msg = new bootstrap.Modal(mymodal);
            msg.show();

        });
    </script>

</div>