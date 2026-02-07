<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected ?string $botToken;
    protected ?string $chatId;
    protected string $apiUrl = 'https://api.telegram.org/bot';

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->chatId = config('services.telegram.chat_id');
    }

    /**
     * Check if Telegram is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->botToken) && !empty($this->chatId);
    }

    /**
     * Send message to Telegram
     */
    public function sendMessage(string $message, ?string $chatId = null): bool
    {
        // Return early if Telegram is not configured
        if (!$this->isConfigured()) {
            Log::warning('Telegram service not configured - skipping notification');
            return true; // Return true to not break the flow
        }

        $targetChatId = $chatId ?? $this->chatId;

        try {
            $response = Http::post($this->apiUrl . $this->botToken . '/sendMessage', [
                'chat_id' => $targetChatId,
                'text' => $message,
                'parse_mode' => 'HTML',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Telegram send failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send payment success notification
     */
    public function sendPaymentSuccess(array $paymentData): bool
    {
        $message = $this->formatPaymentMessage($paymentData);
        return $this->sendMessage($message);
    }

    /**
     * Format payment notification message
     */
    protected function formatPaymentMessage(array $data): string
    {
        return "✅ <b>Payment Successful!</b>\n\n"
            . "💰 Amount: <b>{$data['amount']} {$data['currency']}</b>\n"
            . "📋 Bill Number: {$data['bill_number']}\n"
            . "🏪 Store: {$data['store_label']}\n"
            . "📱 Phone: {$data['mobile_number']}\n"
            . "🕐 Time: " . now()->format('Y-m-d H:i:s') . "\n"
            . "🔑 Transaction ID: {$data['transaction_id']}";
    }
}
