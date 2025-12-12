
<?php $__env->startSection('content'); ?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Contrat</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Tâche</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <?php if(session('success')): ?>
                <script type="text/javascript">
                    swal("Félicitations!","<?php echo session('success'); ?>","success",{
                        button:"OK"
                    })
               </script>
           <?php endif; ?>

    <section class="section dashboard">
       <a href="/create"><button type="button" class="btn btn-dark btn-md m-2"><i class="bi bi-plus"></i> Ajouter un contrat</button></a>
       
       <!-- Filtre -->
        <div class="mb-2">
        <div>
                <div class="row">
                        <div class="col-6">
                            <input type="text" name="bien"  class="form-control" placeholder="Rechercher un Contrat">
                        </div>
                        <div class="col-6">
                            <select class="form-select">
                                        <option value="">Choisir le type de contrat</option>
                                        <option value="#">Contrat de stage</option>
                                        <option value="#">CDD</option>
                             </select>
                          </div>
                    </div>
          </div>
        </div>

        <!-- Table-->
        <div class="">
 <div>


     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des contrats (100)</h5>
           <!--  <div class="row">
                 <div class="col-6">
                    <input type="text" name="bien" wire:model="query"  class="form-control" placeholder="Rechercher un bien">
               </div>-->

            </div> 
             <!-- Bien table -->
              <table class="table table-hover ">
                  <thead>
                        <tr>
                        <th scope="col">#Identifiant</th>
                        <th scope="col">Type de contrat</th>
                        <th scope="col">Désignation</th>
                        <th scope="col">Etat</th>
                        <th scope="col">Action</th>
                        </tr>
                  </thead>
                        <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>CDD</td>
                                    <td>Contrat de travail</td>
                                    <td><span class="badge rounded-pill text-bg-success">En cours</span></td>
                                    <td>
                                        <a href="#"><button type="button" class="btn btn-outline-success btn-sm"><i class="bi bi-eye"></i> Voir details</button></a>
                                    </td>
                              </tr>
                       </tbody>
                </table>
                </div>
            </div>
        </div>
     </div>
</section>
</main><!-- End #main -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates/master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\web\cron\contrat\resources\views/taches/index.blade.php ENDPATH**/ ?>