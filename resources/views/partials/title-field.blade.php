<div class="mb-3">
    <label for="title" class="form-label">Name</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $value ?? '') }}" maxlength="255" required>
    @error('title')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
