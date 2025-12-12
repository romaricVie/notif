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
       <a href="{{route('echeanciers.index')}}"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-arrow-left-circle"></i> Retour</button></a>
      <!--
       <form 
                action="{{route('echeanciers.update',['echeancier' => $echeancier->id])}}"
                method="post"
                onsubmit="return confirm('êtes vous sûr de vouloir payer ce échéancier ?')"
                class="d-inline"
       >
        @csrf
        @method('put')
               <button type="submit" class="btn btn-primary btn-md m-2"><i class="bi bi-cash-coin"></i> Payer</button>
       </form>

       <form 
                action="{{route('echeanciers.destroy',['echeancier' => $echeancier->id])}}"
                method="post"
                onsubmit="return confirm('êtes vous sûr de vouloir supprimer ce echeancier ?')"
                class="d-inline"
       >
        @csrf
        @method('DELETE')
               <button type="submit" class="btn btn-dark btn-md m-2"><i class="bi bi-trash"></i> Supprimer</button>
       </form>
  -->

         <a href="{{route('echeanciers.edit',['echeancier' => $echeancier->id])}}"><button type="button" class="btn btn-primary btn-md m-2"><i class="bi bi-pencil"></i> Modifier</button></a>
      
 <div>
     <div class="card p-4">
         <div class="card-body">
              <h5 class="card-title">Designation : {{$echeancier->designation }}</h5>
         </div> 
            <div class="row">
                <div class="col-lg-3 col-md-4 label">Bénéficiaire :</div>
                <div class="col-lg-9 col-md-8">{{$echeancier->beneficiaire->designation}}</div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-4 label">Service notifié :</div>
                <div class="col-lg-9 col-md-8">{{$echeancier->service->designation}}</div>
            <div class="row">
                <div class="col-lg-3 col-md-4 label">Date de debut :</div>
                <div class="col-lg-9 col-md-8">{{ Carbon\Carbon::parse($echeancier->date_debut)->format('d  M. Y')}}</div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-4 label">Date de fin :</div>
                <div class="col-lg-9 col-md-8">{{ Carbon\Carbon::parse($echeancier->date_fin)->format('d  M. Y')}}</div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-4 label ">Date de notification :</div>
                <div class="col-lg-9 col-md-8">{{ Carbon\Carbon::parse($echeancier->date_notif)->format('d  M. Y')}}</div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-4 label ">Montant :</div>
                <div class="col-lg-9 col-md-8">{{$echeancier->montant}}</div>
            </div>
           
            <div class="row mt-2">
                @if($echeancier->doc)
                    <div class="col-lg-3 col-md-4 label ">Pièce jointe</div>
                    <div class="col-lg-9 col-md-8"><a href="{{ asset('storage/'.$echeancier->doc) }}"><button class="btn btn-outline-primary">Générer</button></a></div>
                @endif
            </div>
          </div>
        </div>
     </div>
</section>
</main><!-- End #main -->
@endsection