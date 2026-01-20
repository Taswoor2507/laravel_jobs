<?php


namespace App\Jobs;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;


class SendWelcomeEmail implements ShouldQueue
{
 
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 3;       // Job maximum 3 attempts
    public $backoff = 5;   

    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void{
        if (!$this->user) {
            \Log::warning("User not found for WelcomeMail job");
            return;
        }
        
        Mail::to($this->user->email)
        ->send(new WelcomeMail($this->user));
    }
}
