<div class="form-group">
    <label for="name">Trip Name</label>

    <input type="text"
           class="form-control"
           id="name"
           name="name"
           value="{{ old('name', $trip->name ?? '') }}"
           placeholder="e.g. Summer in Italy"
           required>
</div>

<div class="form-group">
    <label for="destination">Destination</label>

    <input type="text"
           class="form-control"
           id="destination"
           name="destination"
           value="{{ old('destination', $trip->destination ?? '') }}"
           placeholder="e.g. Rome, Italy"
           required>
</div>

<div class="form-row">

    <div class="form-group col-md-6">

        <label for="start_date">Start Date</label>

        <input type="date"
               class="form-control"
               id="start_date"
               name="start_date"
               value="{{ old('start_date', $trip->start_date ?? '') }}"
               required>

    </div>

    <div class="form-group col-md-6">

        <label for="end_date">End Date</label>

        <input type="date"
               class="form-control"
               id="end_date"
               name="end_date"
               value="{{ old('end_date', $trip->end_date ?? '') }}"
               required>

    </div>

</div>

<div class="form-group">

    <label for="budget">Travel Budget (&euro;)</label>

    <input type="number"
           class="form-control"
           id="budget"
           name="budget"
           value="{{ old('budget', $trip->budget ?? '') }}"
           step="0.01"
           min="0"
           placeholder="500.00"
           required>

</div>