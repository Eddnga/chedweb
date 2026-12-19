{{-- A plain text box with buttons for headings, bold, lists, links and photos, and a preview --}}
<div class="md-wrap" data-md>
    <div class="md-toolbar" role="toolbar" aria-label="Formatting">
        <button type="button" data-wrap="## |" title="Heading">H2</button>
        <button type="button" data-wrap="### |" title="Small heading">H3</button>
        <button type="button" data-wrap="**|**" title="Bold"><b>B</b></button>
        <button type="button" data-wrap="*|*" title="Italic"><i>I</i></button>
        <span class="sep"></span>
        <button type="button" data-wrap="- |" title="List">• List</button>
        <button type="button" data-wrap="1. |" title="Numbered list">1. List</button>
        <button type="button" data-wrap="> |" title="Quote">“ Quote</button>
        <button type="button" data-link title="Link">Link</button>
        <button type="button" data-photo title="Add a photo">Photo</button>
        <input type="file" accept="image/*" hidden data-photo-file>
        <span class="sep"></span>
        <button type="button" data-preview>Preview</button>
    </div>
    <textarea id="f-{{ $name }}" name="{{ $name }}" class="md">{{ $value }}</textarea>
    <div class="md-preview prose" hidden></div>
    <span class="help">Write normally. ## starts a heading, **two stars** make bold, - starts a list.</span>
</div>
@once
@push('scripts')
<script>
document.querySelectorAll('[data-md]').forEach(function (box) {
  var ta = box.querySelector('textarea'), pv = box.querySelector('.md-preview'), token = document.querySelector('input[name=_token]').value;
  function insert(before, after) {
    var s = ta.selectionStart, e = ta.selectionEnd, text = ta.value.slice(s, e);
    var lineStart = !after && before.trim().length <= 4;
    if (lineStart) { var ls = ta.value.lastIndexOf('\n', s - 1) + 1; ta.setRangeText(before, ls, ls, 'end'); }
    else { ta.setRangeText(before + (text || 'text') + after, s, e, 'select'); }
    ta.focus();
  }
  box.querySelectorAll('[data-wrap]').forEach(function (b) { b.addEventListener('click', function () { var p = b.dataset.wrap.split('|'); insert(p[0], p[1]); }); });
  box.querySelector('[data-link]').addEventListener('click', function () { var url = prompt('Link address (https://…)'); if (url) insert('[', '](' + url + ')'); });
  var file = box.querySelector('[data-photo-file]');
  box.querySelector('[data-photo]').addEventListener('click', function () { file.click(); });
  file.addEventListener('change', function () {
    if (!file.files[0]) return;
    var fd = new FormData(); fd.append('photo', file.files[0]); fd.append('_token', token);
    var btn = box.querySelector('[data-photo]'); btn.textContent = 'Uploading…';
    fetch(@json(route('admin.upload')), { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || 'Upload failed'); return j; }); })
      .then(function (j) { ta.setRangeText('\n![](' + j.url + ')\n', ta.selectionStart, ta.selectionEnd, 'end'); ta.focus(); })
      .catch(function (e) { alert(e.message); })
      .finally(function () { btn.textContent = 'Photo'; file.value = ''; });
  });
  var pb = box.querySelector('[data-preview]');
  pb.addEventListener('click', function () {
    if (!pv.hidden) { pv.hidden = true; ta.hidden = false; pb.classList.remove('on'); pb.textContent = 'Preview'; return; }
    var fd = new FormData(); fd.append('text', ta.value); fd.append('_token', token);
    fetch(@json(route('admin.preview')), { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (j) { pv.innerHTML = j.html || '<p class="muted">Nothing written yet.</p>'; pv.hidden = false; ta.hidden = true; pb.classList.add('on'); pb.textContent = 'Back to writing'; });
  });
});
</script>
@endpush
@endonce
