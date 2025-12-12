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
       <a href="{{route('beneficiaire.create')}}"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-plus"></i>Ajouter bénéficiaire</button></a>
       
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
            <h5 class="card-title">Liste des bénéficiaires ({{$beneficiaires->count()}})</h5>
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
                            <th scope="col">Bénéficiaire</th>
                            <th scope="col">Action</th>
                        </tr>
                  </thead>
                        <tbody>
                            @foreach($beneficiaires as $beneficiaire)
                                <tr>
                                    <th scope="row">{{$beneficiaire->id}}</th>
                                    <td>{{$beneficiaire->designation}}</td>
                                    <td>
                                        <a href="{{route('beneficiaire.show',['beneficiaire' =>$beneficiaire->id])}}"><button type="button" class="btn btn-outline-success btn-sm"><i class="bi bi-eye"></i> Voir details</button></a>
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