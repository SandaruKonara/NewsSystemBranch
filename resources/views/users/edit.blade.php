
<div class="container">
    <h1>Edit User</h1>

    @if ($errors->any())
        <div>
            <strong>Whoops!</strong> Please fix the following errors:<br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
        </div>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('users.index') }}">Back to User List</a>
</div>

