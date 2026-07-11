@extends('admin.layouts.app')
@section('title', 'Activity Counters')
@section('content')
<div class="card card-cms p-4 border-0">
    <form action="{{ route('admin.counters.update') }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-md-3">
                <label class="text-secondary small">Works Completed</label>
                <input type="number" name="works_completed" class="form-control form-control-lg" value="{{ $counter->works_completed }}">
            </div>
            <div class="col-md-3">
                <label class="text-secondary small">Years of Experience (Month)</label>
                <input type="number" name="years_of_experience_months" class="form-control form-control-lg" value="{{ $counter->years_of_experience_months }}">
            </div>
            <div class="col-md-3">
                <label class="text-secondary small">Total Clients</label>
                <input type="number" name="total_clients" class="form-control form-control-lg" value="{{ $counter->total_clients }}">
            </div>
            <div class="col-md-3">
                <label class="text-secondary small">Awards & Certificates</label>
                <input type="number" name="awards_count" class="form-control form-control-lg" value="{{ $counter->awards_count }}">
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-4">Update Counters</button>
    </form>
</div>
@endsection