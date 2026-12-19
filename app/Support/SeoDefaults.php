<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;

/**
 * Google titles and descriptions for the starting products and articles.
 * Written for what people search for (web design, SEO, AEO, Google Business Profile, NFC cards
 * in Kenya and Africa), within Google's limits: titles up to 60 characters, descriptions up to 160.
 */
class SeoDefaults
{
    public const PRODUCTS = [
        'ched-ops' => [
            'seo_title' => 'CHED Ops: Business Management Software for Africa',
            'seo_description' => 'Run tasks, HR and leave, expenses, budgets, sales, store and reports in one system. Built for multi-branch, multi-country businesses in Africa.',
        ],
        'nfc-business-cards' => [
            'seo_title' => 'NFC Business Cards in Kenya: Tap to Share | CHEDCODES',
            'seo_description' => 'Branded NFC smart business cards: one tap shares your contact, website, WhatsApp and Google reviews. No app needed. Team prices for companies.',
        ],
    ];

    public const POSTS = [
        'what-is-aeo-and-why-your-business-needs-it-now' => [
            'seo_title' => 'What Is AEO? Answer Engine Optimisation for Businesses',
            'seo_description' => 'AEO helps your business get recommended by ChatGPT, Gemini and Google AI. Learn what Answer Engine Optimisation is and four simple steps to start.',
        ],
        'set-up-your-google-business-profile-in-5-steps' => [
            'seo_title' => 'Google Business Profile Setup: 5 Steps to Show on Maps',
            'seo_description' => 'Set up and verify your Google Business Profile in 5 steps to appear on Google Maps with your hours, photos and reviews, and get more calls.',
        ],
        'how-one-tap-replaces-a-stack-of-business-cards' => [
            'seo_title' => 'How NFC Business Cards Work: One Tap, No App Needed',
            'seo_description' => 'NFC business cards share your contact, website and WhatsApp with one tap. See how they work, why teams use them and how they replace paper cards.',
        ],
    ];

    /** Fill in only what is still empty, so nothing written in the admin is overwritten */
    public static function apply(): void
    {
        foreach ([Product::class => self::PRODUCTS, Post::class => self::POSTS] as $model => $list) {
            foreach ($list as $slug => $fields) {
                $item = $model::where('slug', $slug)->first();
                if (! $item) {
                    continue;
                }
                foreach ($fields as $field => $value) {
                    if (blank($item->{$field})) {
                        $item->{$field} = $value;
                    }
                }
                $item->save();
            }
        }
    }
}
