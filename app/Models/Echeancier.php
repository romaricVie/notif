<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Echeancier extends Model
{
    use HasFactory;
    protected $fillable = [
       
                 'designation',
                 'date_debut',
                 'date_fin',
                 'date_notif',
                 'doc',
                 'observation',
                // 'etat',
                 'montant',
                 'user_id',
                 'beneficiaire_id',
                 'service_id',
    ];



    public function user (){
        
        return $this->belongsTo(User::class);
    }

    public function beneficiaire (){
        
        return $this->belongsTo(Beneficiaire::class);
    }

     public function service (){
        
        return $this->belongsTo(Service::class);
    }




}
