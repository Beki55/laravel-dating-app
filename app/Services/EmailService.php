<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\OtpEmail;

class EmailService
{
    public static function sendOtp(string $email, string $otp): bool
    {
        try {
            // Send actual email via Gmail SMTP
            Mail::to($email)->send(new OtpEmail($otp));
            Log::info("OTP sent to {$email} via Gmail SMTP");
            return true;
            
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
            return false;
        }
    }
    
    public static function getDevelopmentOtp(string $email): ?string
    {
        // Helper method to get the latest OTP for development testing
        if (config('mail.mailer') !== 'log') {
            return null;
        }
        
        $logs = Log::channel()->getLogger()->read();
        
        // Search for OTP in logs (this is a simplified approach for development)
        foreach (array_reverse($logs) as $log) {
            if (str_contains($log, "OTP for {$email}:")) {
                preg_match("/OTP for {$email}: ([0-9]{6})/", $log, $matches);
                return $matches[1] ?? null;
            }
        }
        
        return null;
    }
}
