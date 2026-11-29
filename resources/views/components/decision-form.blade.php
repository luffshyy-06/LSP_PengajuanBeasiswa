@props(['action', 'field' => 'status'])

<form action="{{ $action }}" method="POST" class="d-flex flex-wrap gap-2">
    @csrf
    @method('PATCH')
    <button type="submit" name="{{ $field }}" value="approved" class="btn btn-success">Setujui</button>
    <button type="submit" name="{{ $field }}" value="rejected" class="btn btn-outline-danger">Tolak</button>
</form>
