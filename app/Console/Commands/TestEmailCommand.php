<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:test-email')]
#[Description('Test email configuration')]
class TestEmailCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing email configuration...');
        
        try {
            $status = Mail::raw('Test Email', function ($message) {
                $message->to('test@example.com')->subject('Dating App Test');
            });
            
            if ($status) {
                $this->info('✅ Email sent successfully!');
                $this->info('MAIL_MAILER: ' . config('mail.mailer'));
                $this->info('MAIL_HOST: ' . config('mail.host'));
                $this->info('MAIL_PORT: ' . config('mail.port'));
                $this->info('MAIL_USERNAME: ' . config('mail.username'));
            } else {
                $this->error('❌ Failed to send email');
                $this->error('Please check your .env configuration');
            }
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
        
        return Command::SUCCESS;
    }
}
