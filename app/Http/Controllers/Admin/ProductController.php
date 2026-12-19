<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\HtmlString;

class ProductController extends CrudController
{
    protected function model(): string { return Product::class; }
    protected function key(): string { return 'products'; }
    protected function names(): array { return ['product', 'products']; }
    protected function slugFrom(): ?string { return 'name'; }
    protected function searchable(): array { return ['name', 'summary', 'tags']; }
    protected function defaults(): array { return ['is_active' => true, 'button_text' => 'Request this', 'sort' => Product::max('sort') + 1]; }

    protected function query(Request $request): Builder
    {
        return Product::query()->orderBy('sort')->orderBy('id')->withCount(['enquiries' => fn ($q) => $q->where('status', 'new')]);
    }

    protected function icon(): string { return 'box'; }

    protected function fields(): array
    {
        return [
            'name' => ['Name', 'text', ['required', 'string', 'max:120']],
            'eyebrow' => ['Small line above', 'text', ['nullable', 'string', 'max:120'], 'e.g. "ops.chedcodes.com" or "nfc business cards"'],
            'headline' => ['Big heading on the card', 'text', ['nullable', 'string', 'max:160'], 'Leave empty to use the name. E.g. "Tap. Share. Done."'],
            'summary' => ['Short description', 'textarea', ['nullable', 'string', 'max:600'], 'On the product card, and on Google when the Google description is empty.', 'limit' => 160],
            'image' => ['Photo', 'image', []],
            'tags' => ['Tags', 'text', ['nullable', 'string', 'max:300'], 'Separate with commas: tasks, hr, finance'],
            'price_label' => ['Price', 'text', ['nullable', 'string', 'max:60'], 'e.g. "$25" or "KES 2,500". Leave empty to hide the price.'],
            'price_note' => ['Under the price', 'text', ['nullable', 'string', 'max:120'], 'e.g. "per card · team prices"'],
            'button_text' => ['Main button', 'text', ['nullable', 'string', 'max:60']],
            'button_url' => ['Main button link', 'url', ['nullable', 'string', 'max:300'], 'Leave empty to open this product\'s request form.'],
            'second_button_text' => ['Second button (optional)', 'text', ['nullable', 'string', 'max:60']],
            'second_button_url' => ['Second button link', 'url', ['nullable', 'string', 'max:300'], 'Leave empty to open the request form.'],
            'body' => ['Product page', 'richtext', ['nullable', 'string', 'max:50000'], 'Everything on the product\'s own page.'],
            'is_featured' => ['Highlight it (blue card)', 'checkbox', ['boolean']],
            'is_active' => ['Show on the website', 'checkbox', ['boolean']],
            'sort' => ['Order', 'number', ['nullable', 'integer', 'min:0', 'max:9999'], 'Lower numbers come first.'],
            'seo_title' => ['Google title', 'text', ['nullable', 'string', 'max:160'], 'Shown as the blue link on Google. Leave empty to use the name.', 'limit' => 60],
            'seo_description' => ['Google description', 'textarea', ['nullable', 'string', 'max:300'], 'The grey text under the link on Google. Say what it is, who it is for and why click.', 'limit' => 160],
        ];
    }

    protected function columns(): array
    {
        return [
            'Product' => fn (Product $p) => $p->name,
            'Price' => fn (Product $p) => $p->price_label ?: '—',
            'New requests' => fn (Product $p) => $p->enquiries_count ? new HtmlString('<span class="pill new">' . $p->enquiries_count . '</span>') : '0',
            'Shown' => fn (Product $p) => $p->is_active ? 'Yes' : 'Hidden',
        ];
    }
}
