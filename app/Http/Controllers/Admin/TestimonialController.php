<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends CrudController
{
    protected function model(): string { return Testimonial::class; }
    protected function key(): string { return 'testimonials'; }
    protected function names(): array { return ['testimonial', 'testimonials']; }
    protected function searchable(): array { return ['name', 'role', 'quote']; }
    protected function defaults(): array { return ['is_active' => true]; }

    protected function query(Request $request): Builder
    {
        return Testimonial::query()->orderBy('sort')->orderBy('id');
    }

    protected function viewUrl(\Illuminate\Database\Eloquent\Model $item): ?string
    {
        return route('home') . '#testimonials';
    }

    protected function icon(): string { return 'quote'; }

    protected function fields(): array
    {
        return [
            'quote' => ['What they said', 'textarea', ['required', 'string', 'max:1000']],
            'name' => ['Name', 'text', ['required', 'string', 'max:120']],
            'role' => ['Role and company', 'text', ['nullable', 'string', 'max:160'], 'e.g. "Owner, Viva City Homes"'],
            'photo' => ['Photo (optional)', 'image', []],
            'is_active' => ['Show on the website', 'checkbox', ['boolean']],
            'sort' => ['Order', 'number', ['nullable', 'integer', 'min:0', 'max:9999']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Name' => fn (Testimonial $t) => $t->name,
            'Quote' => fn (Testimonial $t) => Str::limit($t->quote, 80),
            'Shown' => fn (Testimonial $t) => $t->is_active ? 'Yes' : 'Hidden',
        ];
    }
}
