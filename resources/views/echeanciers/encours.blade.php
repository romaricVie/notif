@extends('templates/master')
@section('content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>échéancier</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">échéancier</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @if(session('success'))
                <script type="text/javascript">
                    swal("Félicitations!","{!! session('success') !!}","success",{
                        button:"OK"
                    })
               </script>
           @endif

    <section class="section dashboard">

    {{-- Stop trying to control. --}}

     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des échéanciers en cours ({{$echeanciers->count()}})</h5>
             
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
            
                </div>
            </div>
</div>

     </div>
      
</section>
</main><!-- End #main -->
@endsection