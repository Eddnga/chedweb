<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProjectController extends CrudController
{
    protected function model(): string { return Project::class; }
    protected function key(): string { return 'projects'; }
    protected function names(): array { return ['project', 'work']; }
    protected function slugFrom(): ?string { return 'client'; }
    protected function searchable(): array { return ['client', 'what_we_did', 'category']; }
    protected function defaults(): array { return ['is_published' => true]; }

    protected function query(Request $request): Builder
    {
        return Project::query()->orderBy('sort')->latest('id');
    }

    protected function icon(): string { return 'briefcase'; }

    protected function fields(): array
    {
        return [
            'client' => ['Client or project name', 'text', ['required', 'string', 'max:120']],
            'what_we_did' => ['What we did (one line)', 'text', ['nullable', 'string', 'max:160'], 'e.g. "Website, SEO and Google profile"'],
            'category' => ['Category', 'text', ['nullable', 'string', 'max:60'], 'e.g. Websites, Branding, Motion ads, Systems. Used for the filter on the Work page.'],
            'image' => ['Main photo or screenshot', 'image', []],
            'result' => ['Result (optional)', 'text', ['nullable', 'string', 'max:160'], 'e.g. "3x more calls in 2 months"'],
            'url' => ['Link to the live work', 'url', ['nullable', 'url', 'max:300']],
            'body' => ['The story', 'richtext', ['nullable', 'string', 'max:50000'], 'What the client needed, what we built, how it went. Add photos with the picture button.'],
            'is_published' => ['Show on the website', 'checkbox', ['boolean']],
            'sort' => ['Order', 'number', ['nullable', 'integer', 'min:0', 'max:9999'], 'Lower numbers come first; the home page shows the first 4.'],
            'seo_title' => ['Google title', 'text', ['nullable', 'string', 'max:160'], 'Shown as the blue link on Google. Leave empty to use the name.', 'limit' => 60],
            'seo_description' => ['Google description', 'textarea', ['nullable', 'string', 'max:300'], 'The grey text under the link on Google. Say what it is, who it is for and why click.', 'limit' => 160],
        ];
    }

    protected function columns(): array
    {
        return [
            'Project' => fn (Project $p) => $p->client,
            'What we did' => fn (Project $p) => $p->what_we_did ?: '—',
            'Category' => fn (Project $p) => $p->category ?: '—',
            'Shown' => fn (Project $p) => $p->is_published ? 'Yes' : 'Hidden',
        ];
    }
}
