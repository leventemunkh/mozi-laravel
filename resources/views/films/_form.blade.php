@csrf
<div class="mb-3">
  <label class="form-label">Cím</label>
  <input type="text" name="cim" value="{{ old('cim', $film->cim ?? '') }}" class="form-control" required>
  @error('cim')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">Év</label>
  <input type="number" name="ev" value="{{ old('ev', $film->ev ?? '') }}" class="form-control" required>
  @error('ev')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
  <label class="form-label">Hossz (perc)</label>
  <input type="number" name="hossz" value="{{ old('hossz', $film->hossz ?? '') }}" class="form-control" required>
  @error('hossz')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<button class="btn btn-primary">Mentés</button>
<a href="{{ route('films.index') }}" class="btn btn-secondary">Mégse</a>
