@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Formulir Pendaftaran Berobat</h4>
                    
                    <form action="{{ route('pendaftaran.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="fw-bold">Keluhan Kesehatan</label>
        <textarea name="keluhan" class="form-control" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
</form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection