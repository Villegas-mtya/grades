<h1>Add Activity</h1>

<form action="{{ route('activities.store') }}" method="POST">
    @csrf

    <input type="hidden" name="subject_id" value="{{ $subject_id }}">

    <input type="text" name="type" placeholder="Type">
    <input type="number" name="grade" placeholder="Grade">
    <input type="date" name="date">

    <button type="submit">Save</button>
</form>