<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiaire extends Model
{
    use HasFactory;
    protected $fillable = [
       
        'designation',
        'observation',
];

public function echeancier (){
        
    return $this->HasMany(Echeancier::class);
}


}
