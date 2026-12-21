<div class="form-group">
    <label for="name">Trip Name</label>

    <input type="text"
           class="form-control @error('name') is-invalid @enderror"
           id="name"
           name="name"
           value="{{ old('name', $trip->name ?? '') }}"
           placeholder="e.g. Summer in Italy"
           maxlength="255"
           required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="destination">Destination</label>

    <input type="text"
           class="form-control @error('destination') is-invalid @enderror"
           id="destination"
           name="destination"
           value="{{ old('destination', $trip->destination ?? '') }}"
           placeholder="e.g. Rome, Italy"
           maxlength="255"
           required>

    @error('destination')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">

    <div class="form-group col-md-6">

        <label for="start_date">Start Date</label>

        <input type="date"
               class="form-control @error('start_date') is-invalid @enderror"
               id="start_date"
               name="start_date"
               value="{{ old('start_date', $trip->start_date ?? '') }}"
               required>

        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <div class="form-group col-md-6">

        <label for="end_date">End Date</label>

        <input type="date"
               class="form-control @error('end_date') is-invalid @enderror"
               id="end_date"
               name="end_date"
               value="{{ old('end_date', $trip->end_date ?? '') }}"
               required>

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

</div>

<div class="form-group">

    <label for="budget">Travel Budget (&euro;)</label>

    <input type="number"
           class="form-control @error('budget') is-invalid @enderror"
           id="budget"
           name="budget"
           value="{{ old('budget', $trip->budget ?? '') }}"
           step="0.01"
           min="0"
           max="100000"
           placeholder="500.00"
           required>

    @error('budget')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>