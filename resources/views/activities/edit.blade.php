<h1>Edit Activity</h1>

<form action="{{ route('activities.update', $activity->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="type" value="{{ $activity->type }}">
    <input type="number" name="grade" value="{{ $activity->grade }}">
    <input type="date" name="date" value="{{ $activity->date }}">

    <button type="submit">Update</button>
</form>