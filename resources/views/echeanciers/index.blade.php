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
       <a href="{{route('echeanciers.create')}}"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-plus"></i>Ajouter échéancier</button></a>
       
     <div>
        @livewire('echeanciers')
     </div>
      
</section>
</main><!-- End #main -->
@endsection