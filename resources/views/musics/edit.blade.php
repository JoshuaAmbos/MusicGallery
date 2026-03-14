<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Musicr</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="navbar bg-body-tertiary px-4 py-3">
        <h1>Actor Music</h1>
    </div>

    <div class="form-container" style="margin-top: 50px; margin-left: 200px; margin-right: 200px;">
        <h1 class="form-title fw-bold">Edit Music</h1>
        <form action="{{ route('characters.update', $character->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ $music->name }}">
            </div>

            <div class="mb-3">
                <label>Artist</label>
                <input type="text" name="artist" class="form-control" value="{{ $music->artist }}">
            </div>

            <div class="mb-3">
                <label>Genre</label>
                <input type="text" name="genre" class="form-control" value="{{ $genre->genre }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-outline-dark">Save Music</button>
                <a href="{{ route('characters.index') }}" class="btn btn-outline-dark">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>