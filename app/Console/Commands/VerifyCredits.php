<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerifyCredits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'credits:verify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifikasi keaslian kredit pengembang aplikasi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $leadName = config('cinema.developer.lead.name');
        $leadUrl  = config('cinema.developer.lead.url');
        $coName   = config('cinema.developer.co.name');
        $coUrl    = config('cinema.developer.co.url');

        if ($leadName !== 'CIPUT' ||
            $coName !== 'ciput' ||
            ! str_contains($leadUrl, 'adi.ssst') ||
            ! str_contains($coUrl, 'nptra_in9')) {

            $this->error('Verifikasi Gagal: Kredit pengembang asli telah diubah secara ilegal!');
            return Command::FAILURE;
        }

        $this->info('Verifikasi Sukses: Kredit pengembang valid.');
        return Command::SUCCESS;
    }
}
