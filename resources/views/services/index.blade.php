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
       <a href="{{route('service.create')}}"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-plus"></i>Ajouter un service</button></a>
       
       <!-- Filtre
        <div class="mb-2">
            <div>
                    <div class="row">
                            <div class="col-6">
                                <input type="text" name="bien"  class="form-control" placeholder="Rechercher un type">
                            </div>
                    </div>
            </div>
        </div>
 -->
        <!-- Table-->
        <div class="">
 <div>


     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des services ({{$services->count()}})</h5>
           <!--  <div class="row">
                 <div class="col-6">
                    <input type="text" name="bien" wire:model="query"  class="form-control" placeholder="Rechercher un bien">
               </div>-->

            </div> 
             <!-- Bien table -->
              <table class="table table-hover ">
                  <thead>
                        <tr>
                            <th scope="col">#Id</th>
                            <th scope="col">Désignation</th>
            
                        </tr>
                  </thead>
                        <tbody>
                            @foreach($services as $service)
                                <tr>
                                    <th scope="row">{{$service->id}}</th>
                                    <td>{{$service->designation}}</td>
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
