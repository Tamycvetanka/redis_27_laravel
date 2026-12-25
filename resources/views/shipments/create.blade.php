@extends('layout')

@section('content')

    <h1>Create Shipment</h1>

    <form action="{{ route('shipments.store') }}" method="POST">

        @csrf

        <div>
            <label>Title</label>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>From City</label>
            <input type="text" name="from_city" required>
        </div>

        <div>
            <label>From Country</label>
            <input type="text" name="from_country" required>
        </div>

        <div>
            <label>To City</label>
            <input type="text" name="to_city" required>
        </div>

        <div>
            <label>To Country</label>
            <input type="text" name="to_country" required>
        </div>

        <div>
            <label>Price</label>
            <input type="number" name="price" min="0" required>
        </div>

        <div>
            <label>User</label>
            <select name="user_id" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Details</label>
            <textarea name="details" required></textarea>
        </div>

        <button type="submit">Create Shipment</button>

    </form>

@endsection