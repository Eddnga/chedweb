{{-- The form fields for one item, used in the "Add" pop-up and on the edit page --}}
<div class="fields two">
    @foreach ($fields as $name => $f)
        @php
            [$label, $type] = $f;
            $help = $f[3] ?? null;
            // Read only stored values: a field named like a model method (e.g. a project's "url") must not call the method
            $stored = array_key_exists($name, $item->getAttributes()) ? $item->getAttribute($name) : null;
            $value = old($name, $stored);
            $wide = in_array($type, ['textarea', 'richtext', 'image'], true) || $loop->first;
            $fid = ($prefix ?? 'f') . '-' . $name;
            $limit = isset($f['limit']) ? 'data-limit=' . (int) $f['limit'] : '';
        @endphp
        <div class="field {{ $wide ? 'wide' : '' }}">
            @if ($type === 'checkbox')
                <label class="switch"><input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $stored))> {{ $label }}</label>
            @else
                <label for="{{ $fid }}">{{ $label }}</label>
                @switch($type)
                    @case('textarea')
                        <textarea id="{{ $fid }}" name="{{ $name }}" rows="3" {{ $limit }}>{{ $value }}</textarea>
                        @break
                    @case('richtext')
                        @include('admin.partials.richtext', ['name' => $name, 'value' => $value, 'id' => $fid])
                        @break
                    @case('image')
                        <div class="dropzone">
                            @if ($stored)<img src="{{ \App\Support\Media::url($stored) }}" alt="">@else<span class="none">{!! \App\Support\Icons::admin('box', 22) !!}</span>@endif
                            <div style="display:flex;flex-direction:column;gap:8px;min-width:0">
                                <input id="{{ $fid }}" type="file" name="{{ $name }}" accept="image/*">
                                <span class="help">JPG, PNG or WebP, up to 6 MB.</span>
                                @if ($stored)<label class="check" style="font-size:13px"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove the photo</label>@endif
                            </div>
                        </div>
                        @break
                    @case('select')
                        <select id="{{ $fid }}" name="{{ $name }}"><option value="">—</option>@foreach ($f['options'] as $v => $l)<option value="{{ $v }}" @selected((string) $value === (string) $v)>{{ $l }}</option>@endforeach</select>
                        @break
                    @case('datetime')
                        <input id="{{ $fid }}" type="datetime-local" name="{{ $name }}" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '' }}">
                        @break
                    @case('number')
                        <input id="{{ $fid }}" type="number" name="{{ $name }}" value="{{ $value }}">
                        @break
                    @default
                        <input id="{{ $fid }}" type="text" name="{{ $name }}" value="{{ $value }}" {{ $limit }} @if ($type === 'url') inputmode="url" placeholder="https://" @endif>
                @endswitch
            @endif
            @if ($help)<span class="help">{{ $help }}</span>@endif
            @error($name)<span class="error">{{ $message }}</span>@enderror
        </div>
        @if ($loop->first && $hasSlug)
            <div class="field wide">
                <label for="{{ ($prefix ?? 'f') }}-slug">Page address</label>
                <input id="{{ ($prefix ?? 'f') }}-slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" placeholder="made from the name">
                <span class="help">The end of the link{{ $item->slug ? ': …/' . $item->slug : '' }}. Leave empty to make it from the name. Changing it breaks links already shared.</span>
                @error('slug')<span class="error">{{ $message }}</span>@enderror
            </div>
        @endif
    @endforeach
    @if (array_key_exists('seo_title', $fields))
        {{-- How it will look on Google, updated as you type --}}
        <div class="field wide">
            <span class="label">How it looks on Google</span>
            <div class="serp" data-serp data-site="{{ preg_replace('#^https?://#', '', rtrim(url('/'), '/')) }}" data-suffix="{{ $c->site_name }}">
                <span class="serp-url"></span>
                <span class="serp-title"></span>
                <span class="serp-desc"></span>
            </div>
        </div>
    @endif
</div>
