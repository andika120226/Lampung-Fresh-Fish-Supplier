<?php

namespace App\Helpers;

class WhatsAppHelper
{
    /**
     * Admin WhatsApp number (without + or spaces)
     * Format: Country code + number (e.g., 6281234567890)
     */
    private static $adminNumber = '6281234567890'; // Change to actual admin number

    /**
     * Generate WhatsApp order confirmation link
     * 
     * @param \App\Models\Order $order
     * @return string
     */
    public static function getOrderConfirmationLink($order)
    {
        $message = self::formatOrderMessage($order);
        return self::generateWhatsAppLink($message);
    }

    /**
     * Format order confirmation message
     * 
     * @param \App\Models\Order $order
     * @return string
     */
    private static function formatOrderMessage($order)
    {
        return "Halo Admin Andika, saya sudah memesan dengan Order ID #{$order->order_number}. "
             . "Total: Rp " . number_format($order->total_amount, 0, ',', '.') . ". "
             . "Mohon diproses. Terima kasih!";
    }

    /**
     * Generate WhatsApp link with pre-filled message
     * 
     * @param string $message
     * @return string
     */
    private static function generateWhatsAppLink($message)
    {
        $encodedMessage = urlencode($message);
        return "https://wa.me/" . self::$adminNumber . "?text=" . $encodedMessage;
    }

    /**
     * Get admin WhatsApp number
     * 
     * @return string
     */
    public static function getAdminNumber()
    {
        return self::$adminNumber;
    }

    /**
     * Set admin WhatsApp number
     * 
     * @param string $number
     */
    public static function setAdminNumber($number)
    {
        self::$adminNumber = $number;
    }

    /**
     * Generate custom WhatsApp link
     * 
     * @param string $number
     * @param string $message
     * @return string
     */
    public static function generateLink($number, $message)
    {
        $encodedMessage = urlencode($message);
        return "https://wa.me/{$number}?text={$encodedMessage}";
    }
}
