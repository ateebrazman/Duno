@props([
    'label' => 'Cover Image',
    'fileName' => 'image_file',
    'selectName' => 'image_select',
    'altName' => 'alt',
    'current' => 'hero-still.webp',
    'altValue' => '',
    'images' => [],
])
<div class="adm-stack" data-img-field data-img-base="{{ asset('assets/images/') }}">
  <div class="adm-preview">
    <img
      src="{{ asset('assets/images/'.ltrim((string) $current, '/')) }}"
      alt="{{ $altValue ?: $label }}"
      data-img-preview
    />
  </div>

  <div class="field">
    <label for="{{ $selectName }}">{{ $label }} (existing asset)</label>
    <select id="{{ $selectName }}" name="{{ $selectName }}" data-img-select>
      @foreach($images as $img)
        <option value="{{ $img }}" @selected(old($selectName, $current) === $img)>{{ $img }}</option>
      @endforeach
    </select>
  </div>

  <div class="adm-upload">
    <label for="{{ $fileName }}" style="font: 600 var(--fs-xs)/1 var(--f-body); letter-spacing: .06em; text-transform: uppercase;">
      Or upload fresh image (JPG, PNG, WebP)
    </label>
    <input id="{{ $fileName }}" type="file" name="{{ $fileName }}" accept="image/jpeg,image/png,image/webp" data-img-file />
    @error($fileName)
      <p class="field__err" role="alert">{{ $message }}</p>
    @enderror
  </div>

  <div class="field">
    <label for="{{ $altName }}">Descriptive Alt Text (SEO)</label>
    <input id="{{ $altName }}" type="text" name="{{ $altName }}" value="{{ old($altName, $altValue) }}" placeholder="Concise description of what the screenshot shows..." />
  </div>
</div>
