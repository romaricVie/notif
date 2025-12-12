
<?php $__env->startSection('content'); ?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Formulaire d'enregistrement type d'échéancier</h1>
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
            <h5 class="card-title">Enregistrer type d'échéancier </h5>
             <!-- Categorie Form -->
              <form  
                  class="row g-3"
                  method="POST"
                  action="<?php echo e(route('types.store')); ?>" 
                 >
                  <?php echo csrf_field(); ?>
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
                  </div><!-- End Designation -->
                  <?php echo csrf_field(); ?>
                  <div class="col-6">
                            <label for="observation" class="form-label">Observations</label>
                            <input 
                                type="text" 
                                name="observation" 
                                class="form-control <?php $__errorArgs = ['observation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="observation" 
                                placeholder="Entrer l'observation"
                                :value="old('observation')" 
                                
                                >    
                  </div>
                 
                  <div class="text-center mt-4">
                     <button type="submit" class="btn btn-outline-danger">Enregistrer type d'échéancier</button>
                  </div><!-- End submit -->
              </form>
         </div>
      </div>
</div>

    </section>
    
</main><!-- End #main -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates/master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\web\compta\resources\views/types/create.blade.php ENDPATH**/ ?>