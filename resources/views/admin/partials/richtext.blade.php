{{-- Rich editor (Summernote) with code view. What it saves is cleaned on the server (App\Support\Html). --}}
<textarea id="{{ $id ?? 'f-' . $name }}" name="{{ $name }}" class="rte">{{ \App\Support\Html::forEditor($value) }}</textarea>
@once
@push('head')
<link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-lite.min.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('vendor/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/summernote/summernote-lite.min.js') }}"></script>
<script>
(function () {
  var token = document.querySelector('meta[name=csrf-token]').content;
  function upload(file, $editor) {
    var fd = new FormData(); fd.append('photo', file); fd.append('_token', token);
    return fetch(@json(route('admin.upload')), { method: 'POST', body: fd, headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error((j.errors && j.errors.photo && j.errors.photo[0]) || j.message || 'Upload failed'); return j; }); })
      .then(function (j) { $editor.summernote('insertImage', j.url, function ($img) { $img.css('max-width', '100%'); $img.attr('alt', ''); }); })
      .catch(function (e) { alert(e.message); });
  }
  window.chedEditors = function (scope) {
    $(scope || document).find('textarea.rte').each(function () {
      var $t = $(this);
      if ($t.data('summernote')) return;
      $t.summernote({
        height: $t.closest('dialog').length ? 320 : 460,
        placeholder: 'Start writing…',
        codeviewFilter: true,
        codeviewIframeFilter: true,
        disableDragAndDrop: false,
        styleTags: ['p', 'blockquote', 'pre', 'h2', 'h3', 'h4'],
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
          ['color', ['forecolor']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['insert', ['link', 'picture', 'video', 'table', 'hr']],
          ['view', ['undo', 'redo', 'codeview', 'fullscreen']]
        ],
        callbacks: {
          onImageUpload: function (files) { var $e = $t; Array.prototype.forEach.call(files, function (f) { upload(f, $e); }); }
        }
      });
      // Code view edits must be saved too
      $t.closest('form').on('submit', function () { if ($t.summernote('codeview.isActivated')) $t.summernote('codeview.deactivate'); });
    });
  };
  window.chedEditors();
})();
</script>
@endpush
@endonce
