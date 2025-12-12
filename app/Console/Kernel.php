<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;
use App\Models\Echeancier;
use App\Mail\RappelMail;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $echeanciers= Echeancier::where('date_notif',Carbon::today())->get();
            // Définissez un tableau avec les adresses email des destinataires en copie
             $rh = [

                    'hiedadie123@gmail.com',
                    'romaric.ndrk@gmail.com',
                    'dadie.hie@voodoo-com.net',
                    'romaric.ndri@voodoo-com.net'
                   
                    // Ajoutez autant d'adresses que nécessaire
                ];

     $comptabilite = [
                     'romaric.ndrk@gmail.com',
                     'dadie.hie@voodoo-com.net',
                     'romaric.ndri@voodoo-com.net'
                    // Ajoutez autant d'adresses que nécessaire
                ];
         $juridique = [
                    'hiedadie123@gmail.com',
                    'romaric.ndrk@gmail.com',
                    'romaric.ndri@voodoo-com.net'
                    // Ajoutez autant d'adresses que nécessaire
                ];

         $financier = [
                    'ndrikouameromaric2016@gmail.com',
                    'kouame.ndri@uvci.edu.ci',
                    'romaric.ndri@voodoo-com.net'
                    // Ajoutez autant d'adresses que nécessaire
                ];

            
            
            foreach ($echeanciers as $echeancier) {
                // Déterminez les destinataires en copie en fonction du service
                $ccRecipients = [];
                if ($echeancier->service_id === 1) {
                    $ccRecipients = $rh;
                } elseif ($echeancier->service_id === 2) {
                    $ccRecipients = $comptabilite;
                } elseif ($echeancier->service_id === 3) {
                    $ccRecipients = $juridique;
                } elseif ($echeancier->service_id === 4) {
                    $ccRecipients = $financier;
                }

                Mail::to($echeancier->service->mail)
                        ->cc($ccRecipients)
                        ->send(new RappelMail($echeancier->id,$echeancier->designation, $echeancier->date_fin));
            }
        })->everyMinute();   // daily()  everyMinute()
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

       require base_path('routes/console.php');
    }
}
