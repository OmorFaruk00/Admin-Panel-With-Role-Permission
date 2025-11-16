<?php

namespace App\Console\Commands;

use App\Models\AlumniInfo;
use App\Models\Student;
use Illuminate\Console\Command;

class AlumniPhone extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'AlumniPhoneCheck';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $count = 0;

    AlumniInfo::where('phone_no', '')
        ->orderBy('id', 'desc')
        ->limit(100) // use limit() instead of take() with chunk
        ->chunk(50, function ($alumniChunk) use (&$count) {
            foreach ($alumniChunk as $data) {
                $student = Student::where('reg_code', 'like', "%{$data->regcode}%")->first();
                if ($student) {
                    $phone = $student->PHONE_NO;
                    $this->info("Reg Code: {$data->regcode}, Phone: {$phone}");
                    $count++; 
                }
            }
        });

    // After chunk finishes
    $this->info("Processed successfully. Total matched: $count");

    }
}
