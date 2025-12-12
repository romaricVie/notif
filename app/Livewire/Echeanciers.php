<?php

namespace App\Livewire;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Echeancier;

class Echeanciers extends Component
{
    use WithPagination;
    public $search="";
    public $perPage=5;
    public $paginationTheme ='bootstrap';

    public function render()
    {
        return view('livewire.echeanciers',[
            'echeanciers' => Echeancier::where('designation', 'like', '%' . $this->search.'%')
                                  ->orWhere('date_debut', 'like', '%' . $this->search.'%')
                                  ->orWhere('date_fin', 'like', '%' . $this->search.'%')
                                  ->orWhere('date_notif', 'like', '%' . $this->search.'%')
                                  ->orderBy('created_at','DESC')
                                  ->paginate($this->perPage),

        ]);
    }
}
