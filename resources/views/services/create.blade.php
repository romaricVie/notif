@extends('templates/master')
@section('content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Formulaire d'enregistrement de service</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active">Service</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

     <section class="section dashboard">

          @if(session('success'))
                <script type="text/javascript">
                    swal("Félicitations!","{!! session('success') !!}","success",{
                        button:"OK"
                    })
               </script>
           @endif
           <div>
    {{-- Success is as dangerous as failure. --}}

    <div class="card">
         <div class="card-body">
            <h5 class="card-title">Ajouter un service </h5>
             <!-- Categorie Form -->
              <form  
                  class="row g-3"
                  method="POST"
                  action="{{route('service.store')}}" 
                 >
                  @csrf
                  <div class="col-6">
                            <label for="designation" class="form-label">Designation <span class="text-danger"> *</span></label>
                            <input 
                                type="text" 
                                name="designation" 
                                class="form-control @error('designation') is-invalid @enderror" 
                                id="designation" 
                                placeholder="Entrer la designation"
                                :value="old('designation')" 
                                required 
                                >    
                  </div><!-- End Designation -->
                  <div class="col-6">
                            <label for="mail" class="form-label">Mail chef de service <span class="text-danger"> *</span></label>
                            <input 
                                type="mail" 
                                name="mail" 
                                class="form-control @error('mail') is-invalid @enderror" 
                                id="mail" 
                                placeholder="Entrer le mail du service"
                                :value="old('mail')" 
                                required 
                                >    
                  </div><!-- End Designation -->

                  
                  <div class="col-6">
                            <label for="observation" class="form-label">Observations</label>
                            <input 
                                type="text" 
                                name="observation" 
                                class="form-control @error('observation') is-invalid @enderror" 
                                id="observation" 
                                placeholder="Entrer l'observation"
                                :value="old('observation')" 
                                
                                >    
                  </div>
                 
                  <div class="text-center mt-4">
                     <button type="submit" class="btn btn-outline-danger">Enregistrer service</button>
                  </div><!-- End submit -->
              </form>
         </div>
      </div>
</div>

    </section>
    
</main><!-- End #main -->
@endsection