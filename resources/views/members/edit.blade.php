@extends('templates.layoutApp')

@section('content')
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Edit Member</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            @if ($errors->any())
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Form Edit Member</h3>
                  </div>

                  <form method="POST" action="{{ route('members.update', $member->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                      <div class="mb-3 row">
                        <label for="code" class="col-sm-3 col-form-label">Code</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $member->code) }}">
                        </div>
                      </div>

                      <div class="mb-3 row">
                        <label for="name" class="col-sm-3 col-form-label">Member Name</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $member->name) }}">
                        </div>
                      </div>

                      <div class="mb-3 row">
                        <label for="phone" class="col-sm-3 col-form-label">Phone</label>
                        <div class="col-sm-9">
                          <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $member->phone) }}">
                        </div>
                      </div>

                      <div class="mb-3 row">
                        <label for="address" class="col-sm-3 col-form-label">Address</label>
                        <div class="col-sm-9">
                          <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $member->address) }}</textarea>
                        </div>
                      </div>
                    </div>

                    <div class="card-footer">
                      <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
                      <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
@endsection