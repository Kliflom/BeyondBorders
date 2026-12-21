<div class="form-group">

    <label for="name">Activity Name</label>

    <input type="text"
           name="name"
           id="name"
           class="form-control"
           value="{{ old('name', $activity->name ?? '') }}"
           placeholder="e.g. Visit the Colosseum"
           maxlength="255"
           required>

</div>

<div class="form-group">

    <label for="description">Description</label>

    <textarea name="description"
              id="description"
              rows="3"
              class="form-control"
              maxlength="255"
              required>{{ old('description', $activity->description ?? '') }}</textarea>

</div>

<div class="form-row">

    <div class="form-group col-md-6">

        <label for="trip_id">Trip</label>

        <select class="form-control" name="trip_id" id="trip_id" required>

            <option value="">Select a Trip</option>

            @foreach($trips as $id => $name)
                @if($id)
                    <option value="{{ $id }}" {{ old('trip_id', $activity->trip_id ?? '') == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endif
            @endforeach

        </select>

    </div>

    <div class="form-group col-md-6">

        <label for="category_id">Category</label>

        <select class="form-control" name="category_id" id="category_id" required>

            <option value="">Select a Category</option>

            @foreach($categories as $id => $name)
                @if($id)
                    <option value="{{ $id }}" {{ old('category_id', $activity->category_id ?? '') == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endif
            @endforeach

        </select>

    </div>

</div>

<div class="form-row">

    <div class="form-group col-md-6">

        <label for="activity_date">Activity Date</label>

        <input type="date"
               class="form-control"
               name="activity_date"
               id="activity_date"
               value="{{ old('activity_date', $activity->activity_date ?? '') }}"
               required>

    </div>

    <div class="form-group col-md-6">

        <label for="estimated_cost">Estimated Cost (&euro;)</label>

        <input type="number"
               class="form-control"
               name="estimated_cost"
               id="estimated_cost"
               value="{{ old('estimated_cost', $activity->estimated_cost ?? '') }}"
               min="0"
               max="100000"
               step="0.01"
               placeholder="0.00"
               required>

    </div>

</div>