<div>
    {{-- Stop trying to control. --}}


     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des échéanciers ({{$echeanciers->count()}})</h5>
             <div class="row">
                 <div class="col-6">
                    <input type="text" wire:model.live="search"  class="form-control" placeholder="Rechercher un echéancier...">
               </div>
               <div class="col-auto ml-auto">
                 Afficher
                 <select wire:model.lazy="perPage" class="custom-select w-auto">
                     @for($i=5; $i<= 25; $i+=5)
                        <option value="{{ $i}}">{{ $i }}</option>
                     @endfor
                 </select>
                 <label>Par page</label>
               </div>
            </div> 
             <!-- Bien table -->
              <table class="table table-hover ">
                  <thead>
                        <tr>
                        <th scope="col">#Id</th>
                        <th scope="col">Bénéficiaire</th>
                        <th scope="col">Service</th>
                        <th scope="col">Désignation</th>
                        <th scope="col">Date de notification</th>
                        <th scope="col">Action</th>
                        </tr>
                  </thead>
                        <tbody>
                            @foreach($echeanciers as $echeancier)
                                <tr>
                                    <th scope="row">{{$echeancier->id}}</th>
                                    <td>{{$echeancier->beneficiaire->designation}}</td>
                                    <td>{{$echeancier->service->designation}}</td>
                                    <td> <?= substr($echeancier->designation,0,20) ?></td>
                                    <td>{{ Carbon\Carbon::parse($echeancier->date_notif)->format('d  M. Y')}}</td>
                                   <!-- <td><span class="badge rounded-pill text-bg-< $echeancier->etat== 'en_cours' ? 'success' : 'primary'?>">{{$echeancier->etat}} </span></td> -->
                                    <td>
                                        <a href="{{route('echeanciers.show',['echeancier' => $echeancier])}}"><button type="button" class="btn btn-outline-success btn-sm"><i class="bi bi-eye"></i> Voir details</button></a>
                                    </td>
                              </tr>
                              @endforeach
                       </tbody>
                </table>
                  {{$echeanciers->links()}}
                </div>
            </div>
</div>
