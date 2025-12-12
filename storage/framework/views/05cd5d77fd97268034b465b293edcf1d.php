
<?php $__env->startSection('content'); ?>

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
    <?php if(session('success')): ?>
                <script type="text/javascript">
                    swal("Félicitations!","<?php echo session('success'); ?>","success",{
                        button:"OK"
                    })
               </script>
           <?php endif; ?>

    <section class="section dashboard">

    

     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des échéanciers terminés (<?php echo e($echeanciers->count()); ?>)</h5>
             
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
                            <?php $__currentLoopData = $echeanciers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $echeancier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <th scope="row"><?php echo e($echeancier->id); ?></th>
                                    <td><?php echo e($echeancier->beneficiaire->designation); ?></td>
                                    <td><?php echo e($echeancier->service->designation); ?></td>
                                    <td> <?= substr($echeancier->designation,0,20) ?></td>
                                    <td><?php echo e(Carbon\Carbon::parse($echeancier->date_notif)->format('d  M. Y')); ?></td>
                                   <!-- <td><span class="badge rounded-pill text-bg-< $echeancier->etat== 'en_cours' ? 'success' : 'primary'?>"><?php echo e($echeancier->etat); ?> </span></td> -->
                                    <td>
                                        <a href="<?php echo e(route('echeanciers.show',['echeancier' => $echeancier])); ?>"><button type="button" class="btn btn-outline-success btn-sm"><i class="bi bi-eye"></i> Voir details</button></a>
                                    </td>
                              </tr>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                       </tbody>
                </table>
            
                </div>
            </div>
</div>

     </div>
      
</section>
</main><!-- End #main -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates/master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\web\compta\resources\views/echeanciers/payer.blade.php ENDPATH**/ ?>