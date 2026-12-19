{{-- The request form. With $product it is that product's order / request form. --}}
@php($product = $product ?? null)
<div class="contact-box" id="request">
    <div>
        <span class="eyebrow">// {{ $product ? 'request ' . \Illuminate\Support\Str::lower($product->name) : 'start a project' }}</span>
        <h2>{{ $product ? 'Tell us what you need. We reply within a day.' : $c->contact_title }}</h2>
        <div class="contact-lines">
            @if ($wa = $c->whatsappUrl('Hello CHEDCODES'))<a href="{{ $wa }}" rel="noopener" target="_blank">WhatsApp +{{ preg_replace('/\D+/', '', $c->whatsapp) }}</a>@endif
            @if ($tel = $c->telUrl())<a href="{{ $tel }}">{{ $c->phone }}</a>@endif
            @if ($c->contact_email)<a href="mailto:{{ $c->contact_email }}">{{ $c->contact_email }}</a>@endif
            <span>@if ($c->map_link)<a href="{{ $c->map_link }}" target="_blank" rel="noopener">{{ $c->place(true) }}</a>@else{{ $c->place(true) }}@endif</span>
            @if ($hours = $c->hours())<span class="muted-line">{{ implode(' · ', $hours) }}</span>@endif
        </div>
    </div>
    @if (session('enquiry_sent'))
        <div class="form"><div class="notice" role="status">{{ $c->contact_thanks }}</div></div>
    @else
        <form class="form" method="post" action="{{ route('enquiry') }}" @if ($product) data-item="{{ $product->name }}" @endif>
            @csrf
            <input type="hidden" name="page" value="{{ request()->path() }}">
            @if ($product)<input type="hidden" name="product_id" value="{{ $product->id }}">@endif
            <div class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <label>Your name<input type="text" name="name" required maxlength="120" autocomplete="name" value="{{ old('name') }}"></label>
            @error('name', 'enquiry')<span class="error">{{ $message }}</span>@enderror
            <div class="row">
                <label>Phone or WhatsApp<input type="tel" name="phone" maxlength="40" autocomplete="tel" value="{{ old('phone') }}"></label>
                <label>Email<input type="email" name="email" maxlength="160" autocomplete="email" value="{{ old('email') }}"></label>
            </div>
            @error('phone', 'enquiry')<span class="error">{{ $message }}</span>@enderror
            @error('email', 'enquiry')<span class="error">{{ $message }}</span>@enderror
            @unless ($product)
                <label>What do you need?
                    <select name="need">
                        @foreach ($c->lines('contact_needs') as $need)
                            <option @selected(old('need') === $need)>{{ $need }}</option>
                        @endforeach
                    </select>
                </label>
            @endunless
            <label>{{ $product ? 'Details (how many, for who, when)' : 'Anything else? (optional)' }}<textarea name="message" maxlength="3000">{{ old('message') }}</textarea></label>
            <button type="submit" class="btn btn-primary" style="justify-content:center">Send request</button>
        </form>
    @endif
</div>
