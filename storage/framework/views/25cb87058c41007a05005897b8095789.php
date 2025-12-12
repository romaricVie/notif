<div>
    


     <div class="card">
         <div class="card-body">
            <h5 class="card-title">Liste des échéanciers (<?php echo e($echeanciers->count()); ?>)</h5>
             <div class="row">
                 <div class="col-6">
                    <input type="text" wire:model.live="search"  class="form-control" placeholder="Rechercher un echéancier...">
               </div>
               <div class="col-auto ml-auto">
                 Afficher
                 <select wire:model.lazy="perPage" class="custom-select w-auto">
                     <!--[if BLOCK]><![endif]--><?php for($i=5; $i<= 25; $i+=5): ?>
                        <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>
                     <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->
                 </select>
                 <label>Par page</label>
               </div>
            </div> 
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
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $echeanciers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $echeancier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                       </tbody>
                </table>
                  <?php echo e($echeanciers->links()); ?>

                </div>
            </div>
</div>
<?php /**PATH C:\web\compta\resources\views/livewire/echeanciers.blade.php ENDPATH**/ ?>