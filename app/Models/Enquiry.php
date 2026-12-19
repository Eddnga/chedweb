<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'won' => 'Won', 'lost' => 'Lost'];

    protected $fillable = ['name', 'email', 'phone', 'need', 'message', 'product_id', 'page', 'status', 'notes', 'ip'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** A WhatsApp link to reply, when we have a number */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (strlen($digits) < 9) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = \App\Support\Content::get('whatsapp_country_code', '254') . substr($digits, 1);
        }
        $text = rawurlencode("Hello {$this->name}, this is CHEDCODES. Thank you for getting in touch" . ($this->need ? " about {$this->need}" : '') . '.');

        return "https://wa.me/{$digits}?text={$text}";
    }
}
