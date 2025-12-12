
<?php $__env->startSection('content'); ?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Formulaire d'enregistrement d'échéancier</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/">Home</a></li>
          <li class="breadcrumb-item active">échéancier</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

     <section class="section dashboard">

          <?php if(session('success')): ?>
                <script type="text/javascript">
                    swal("Félicitations!","<?php echo session('success'); ?>","success",{
                        button:"OK"
                    })
               </script>
           <?php endif; ?>
           <div>
    

    <div class="card">
         <div class="card-body">
            <h5 class="card-title">Enregistrement d'échéancier</h5>
             <!-- Categorie Form -->
              <form  
                  class="row g-3"
                  method="POST"
                  action="<?php echo e(route('echeanciers.store')); ?>" 
                  enctype="multipart/form-data">
                 
                  <?php echo csrf_field(); ?>
                  <div class="col-6">
                      <label for="beneficiaire_id" class="form-label">Bénéficiaire<span class="text-danger"> *</span></label>
                      <select
                            name="beneficiaire_id"
                            class="form-select form-select-sm"
                            id="beneficiaire_id"
                            aria-label=".form-select-sm example"
                            required
                        >
                           <option selected>Choisir bénéficiaire</option>
                             <?php $__currentLoopData = $beneficiaires; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiaire): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($beneficiaire->id); ?>"><?php echo e($beneficiaire->designation); ?></option>
                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div><!-- End entrepot -->
                  <div class="col-6">
                    <label for="designation" class="form-label">Designation <span class="text-danger"> *</span></label>
                    <input 
                           type="text" 
                           name="designation" 
                           class="form-control <?php $__errorArgs = ['designation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="designation" 
                           placeholder="Entrer la designation"
                           :value="old('designation')" 
                           required 
                           >
                  </div><!-- End Designation datetime-local -->

                 <div class="col-6">
                        <label for="date_debut" class="form-label">Date de debut <span class="text-danger"> *</span></label>
                            <input 
                                type="date"
                                name="date_debut" 
                                class="form-control"
                                id="date_debut"
                                placeholder="Entrer la date de debut" 
                                :value="old('date_debut')"
                                required
                            >
               </div><!-- End Debut -->
               <div class="col-6">
                        <label for="date_fin" class="form-label">Date de fin <span class="text-danger"> *</span></label>
                            <input 
                                type="date"
                                name="date_fin" 
                                class="form-control"
                                id="date_fin"
                                placeholder="Entrer la date de debut" 
                                :value="old('date_fin')"
                                required
                            >
               </div>
               <div class="col-6">
                        <label for="date_notif" class="form-label">Date de notification souhaitée<span class="text-danger"> *</span></label>
                            <input 
                                type="date"
                                name="date_notif" 
                                class="form-control"
                                id="date_notif"
                                placeholder="Entrer la date de notif" 
                                :value="old('date_notif')"
                                required
                            >
               </div>
                <div class="col-6">
                       <label for="montant" class="form-label">Montant échéancier</label>
                    <input 
                           type="text" 
                           name="montant" 
                           class="form-control <?php $__errorArgs = ['montant'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="montant" 
                           placeholder="Entrer la montant"
                           :value="old('montant')" 
                           >
               </div>

                <div class="col-6">
                      <label for="service" class="form-label">Service à notifié<span class="text-danger"> *</span></label>
                      <select
                            name="service_id"
                            class="form-select form-select-sm"
                            id="service"
                            aria-label=".form-select-sm example"
                            required
                        >
                           <option selected>Service à notifiée</option>
                                 <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <option value="<?php echo e($service->id); ?>"><?php echo e($service->designation); ?></option>
                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div><!-- End employed -->

          <!-- Etat contrat 
               <div class="col-4">
                  <label for="etat" class="form-label"> Etat échéancier</label>
                    <div class=" form-check">
                        <input class="form-check-input" type="radio" value="en_cours" name="etat" id="en_cours">
                        <label class="form-check-label" for="en_cours">En cours</label>
                    </div>
    
                    <div class=" form-check">
                        <input class="form-check-input" type="radio" value="partiel" name="etat" id="partiel">
                        <label class="form-check-label" for="partiel">Réglé partiellement</label>
                    </div>
               </div>
-->
               <span class="text-center fs-3">Joindre un fichier</span>
                <div class="col-6 input-group mb-3">
                     <input
                         class="form-control" 
                         name="doc" 
                         type="file" 
                         id="formFile"
                         accept="pdf/*"
                         >
                     <label class="input-group-text" for="formFile">Fichier</label>
                </div><!--End image-->


                 <div class="col-6 form-floating">
                     <textarea class="form-control" name="observation" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
                      <label for="floatingTextarea">Observations</label>
                </div>
                  <div class="text-center mt-5">
                     <button type="submit" class="btn btn-outline-danger">J'enregistre l'échéancier</button>
                  </div><!-- End submit -->
              </form>
         </div>
      </div>
</div>

    </section>
    
</main><!-- End #main -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates/master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\web\compta\resources\views/echeanciers/create.blade.php ENDPATH**/ ?>