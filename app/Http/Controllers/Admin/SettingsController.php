<?php

namespace App\Http\Controllers\Admin;

use App\Support\Content;

/** "Site settings": business details, contacts, social links, Google & reviews, search & sharing */
class SettingsController extends ContentController
{
    protected function schema(): array
    {
        return Content::SETTINGS;
    }

    protected function screen(): array
    {
        return ['route' => 'admin.settings', 'title' => 'Site settings', 'crumb' => 'Settings / Site settings',
            'intro' => 'Who you are and how people reach you. Keep these the same as on your Google Business Profile: Google trusts businesses whose details match everywhere.'];
    }
}
