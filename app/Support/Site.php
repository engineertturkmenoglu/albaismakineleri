<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;

class Site
{
    public static function shoppingEnabled(): bool
    {
        return Setting::bool('shopping_enabled', true);
    }

    public static function whatsappNumber(): ?string
    {
        $number = preg_replace('/\D/', '', (string) Setting::get('whatsapp_number', ''));

        return $number !== '' ? $number : null;
    }

    /** Ürün için WhatsApp teklif linki (yoksa null). */
    public static function whatsappUrl(?Product $product = null): ?string
    {
        $number = static::whatsappNumber();
        if (! $number) {
            return null;
        }

        $message = (string) Setting::get('whatsapp_message', 'Merhaba, aşağıdaki ürün için teklif almak istiyorum:');

        if ($product) {
            $message .= "\n\n".$product->name;
            if ($product->sku) {
                $message .= ' (Kod: '.$product->sku.')';
            }
            $message .= "\n".route('product.show', $product);
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}
