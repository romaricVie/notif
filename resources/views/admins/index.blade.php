@extends('templates/master')
@section('content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Bienvenue sur la page d'dministration</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active">Biens</li>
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
    <div>
    <a href="{{route('users.create')}}"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-plus"></i>Ajouter un utilisateur</button></a>
    <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des utilisateurs(14)</h5>
            <div class="row">
                 <div class="col-6">
                    <input type="text" name="utilisateur"  class="form-control" placeholder="Rechercher un utilisateur">
               </div> <!-- End search -->
            </div>
             <!-- employe table -->
              <table class="table table-hover ">
                  <thead>
                    <tr>
                       <th scope="col">#</th>
                       <th scope="col">Nom et prenom</th>
                       <th scope="col">Email</th>
                       <th scope="col">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($users as $user)
                      <tr>
                        <th scope="row">1</th>
                         <td><a href="#">{{$user->name}}</a></td>
                         <td>{{$user->email}}</td>
                        <td>
                           <!--Gates edit-users--->
                      
                            <a href="#"><button class="btn btn-primary"><i class="bi bi-pencil-square"></i> Editer</button></a>
                      
                       <!--Gates delete-users--->
                          <form 
                           action="#"
                           method="POST"
                           class="d-inline"
                           onsubmit ="return confirm('Etre vous sur de vouloir supprimer cet utilisateur?');"
                          >
                            @csrf
                            @method('DELETE')
                            <a href="#"><button class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button></a>
                       </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
          </table>
         </div>
      </div>
</div>
</section>
</main><!-- End #main -->
@endsection