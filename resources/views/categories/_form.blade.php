<div class="form-group">

    <label for="name">Category Name</label>

    <input type="text"
           name="name"
           id="name"
           class="form-control"
           value="{{ old('name', $category->name ?? '') }}"
           placeholder="e.g. Sightseeing"
           maxlength="255"
           required>

</div>

<div class="form-group">

    <label for="description">Description</label>

    <textarea name="description"
              id="description"
              rows="4"
              class="form-control"
              maxlength="255"
              required>{{ old('description', $category->description ?? '') }}</textarea>

</div>