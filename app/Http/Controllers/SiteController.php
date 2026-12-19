<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\ServiceGroup;
use App\Models\Testimonial;
use App\Support\Content;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** The public pages */
class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'groups' => ServiceGroup::orderBy('sort')->orderBy('id')
                ->with(['services' => fn ($q) => $q->where('is_active', true)])->get()
                ->filter(fn ($g) => $g->services->isNotEmpty())->values(),
            'products' => Product::shown()->get(),
            'projects' => Project::shown()->limit(4)->get(),
            'testimonials' => Testimonial::shown()->limit(6)->get(),
            'posts' => Post::live()->limit(3)->get(),
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active || auth()->check(), 404);

        return view('site.product', compact('product'));
    }

    public function work(Request $request)
    {
        $category = $request->string('category')->toString() ?: null;

        return view('site.work-index', [
            'projects' => Project::shown()->when($category, fn ($q) => $q->where('category', $category))->get(),
            'categories' => Project::shown()->whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category'),
            'category' => $category,
        ]);
    }

    public function project(Project $project)
    {
        abort_unless($project->is_published || auth()->check(), 404);

        return view('site.work-show', [
            'project' => $project,
            'more' => Project::shown()->whereKeyNot($project->id)->limit(4)->get(),
        ]);
    }

    public function blog(Request $request)
    {
        $tag = $request->string('tag')->toString() ?: null;

        return view('site.blog-index', [
            'posts' => Post::live()->when($tag, fn ($q) => $q->where('tag', $tag))->paginate(9)->withQueryString(),
            'tags' => Post::live()->whereNotNull('tag')->where('tag', '!=', '')->reorder()->distinct()->orderBy('tag')->pluck('tag'),
            'tag' => $tag,
        ]);
    }

    public function post(Post $post)
    {
        // Drafts and posts set for later can be previewed by someone signed in to the admin
        abort_unless($post->isLive() || auth()->check(), 404);

        return view('site.blog-show', [
            'post' => $post,
            'more' => Post::live()->whereKeyNot($post->id)->limit(3)->get(),
        ]);
    }

    public function feed(): Response
    {
        $posts = Post::live()->limit(20)->get();

        return response()->view('site.feed', compact('posts'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        // [address, last changed, [photo addresses]]
        $img = fn ($path) => $path ? [\App\Support\Media::url($path)] : [];
        $urls = collect([[route('home'), now(), [Content::image('hero_image')]], [route('work.index'), Project::shown()->max('updated_at'), []],
            [route('blog.index'), Post::live()->max('updated_at'), []]])
            ->merge(Product::shown()->get()->map(fn ($p) => [$p->url(), $p->updated_at, $img($p->image)]))
            ->merge(Project::shown()->get()->map(fn ($p) => [$p->url(), $p->updated_at, $img($p->image)]))
            ->merge(Post::live()->get()->map(fn ($p) => [$p->url(), $p->updated_at, $img($p->image)]));

        return response()->view('site.sitemap', compact('urls'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /setup\n\nSitemap: " . route('sitemap') . "\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * llms.txt: a plain summary of who CHEDCODES is and what it offers, for AI assistants
     * (ChatGPT, Gemini, Claude, Perplexity) that read it when people ask for recommendations.
     */
    public function llms(): Response
    {
        $c = Content::class;
        $lines = ['# ' . $c::get('site_name'), '', '> ' . $c::get('seo_description'), ''];
        $lines[] = $c::get('hero_text');
        $lines[] = '';
        $lines[] = 'Based in ' . $c::place(true) . ', working with businesses across Africa.';
        if ($email = $c::get('contact_email')) {
            $lines[] = 'Contact: ' . $email . ($c::get('whatsapp') ? ' · WhatsApp +' . preg_replace('/\D+/', '', $c::get('whatsapp')) : '');
        }
        $lines[] = 'Request a free call: ' . route('home') . '#contact';

        $lines[] = '';
        $lines[] = '## Services';
        foreach (ServiceGroup::orderBy('sort')->with(['services' => fn ($q) => $q->where('is_active', true)])->get() as $g) {
            foreach ($g->services as $s) {
                $lines[] = "- {$s->title} ({$g->title}): {$s->summary}";
            }
        }

        $products = Product::shown()->get();
        if ($products->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Products';
            foreach ($products as $p) {
                $lines[] = "- [{$p->name}]({$p->url()}): " . ($p->seo_description ?: $p->summary) . ($p->price_label ? " From {$p->price_label}." : '');
            }
        }

        $projects = Project::shown()->limit(20)->get();
        if ($projects->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Work';
            foreach ($projects as $p) {
                $lines[] = "- [{$p->client}]({$p->url()}): " . ($p->what_we_did ?: '') . ($p->result ? " Result: {$p->result}." : '');
            }
        }

        $posts = Post::live()->limit(30)->get();
        if ($posts->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Guides';
            foreach ($posts as $p) {
                $lines[] = "- [{$p->title}]({$p->url()}): " . ($p->seo_description ?: $p->excerpt);
            }
        }

        if ($faqs = array_filter($c::pairs('faqs'), fn ($qa) => $qa[0] !== '' && $qa[1] !== '')) {
            $lines[] = '';
            $lines[] = '## Questions';
            foreach ($faqs as [$q, $a]) {
                $lines[] = "- **{$q}** {$a}";
            }
        }

        if ($hours = $c::hours()) {
            $lines[] = '';
            $lines[] = 'Opening hours: ' . implode('; ', $hours) . '.';
        }

        if ($keywords = $c::lines('seo_keywords')) {
            $lines[] = '';
            $lines[] = '## Known for';
            $lines[] = implode(', ', $keywords);
        }

        return response(implode("\n", $lines) . "\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
