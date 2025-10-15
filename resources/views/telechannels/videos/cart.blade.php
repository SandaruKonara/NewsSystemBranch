@extends('admin.home')

@section('content')

<style>
   .btn-navy {
        background-color: #001f3f; /* Navy blue */
        color: white;
        border: 1px solid #001737;
        transition: background-color 0.3s ease;
    }

    .btn-navy:hover {
        background-color: #001737;
        color: white;
    }
</style>

<div class="container my-4">
    <div class="card shadow-sm border-0">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color:#1e3a8a;">
            <h2 class="mb-0"> News Cart</h2>
            <small class="text-light">Manage and print your selected news articles</small>
        </div>

        <div class="card-body">

            {{-- Form and checkbox list --}}
<form action="{{ route('telechannels.videos.remove.selected') }}" method="POST">
    @csrf

    <div class="list-group mb-3">
        @foreach($newsItems as $entry)
            <label class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <input class="form-check-input me-2" type="checkbox" name="selected_news[]" value="{{ $entry->id }}">
                    <strong>{{ $entry->headline }}</strong>
                </div>
            </label>
        @endforeach
    </div>

    {{-- Both buttons on same row, right aligned --}}
    <div class="d-flex justify-content-end gap-2">
        {{-- Remove Selected --}}
        <button type="submit" class="btn btn-success">
            🗑️ Remove Selected
        </button>

        {{-- Clear Entire Cart (in separate form) --}}
        </form> <!-- Close first form here -->

        <form action="{{ route('telechannels.videos.cart.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-navy">
                🧹 Clear Entire Cart
            </button>
        </form>
    </div>


            {{-- Hidden form for printing selected --}}
            <form action="{{ route('telechannels.videos.print.selected') }}" method="POST" class="mt-4">
                @csrf

                @foreach($newsItems as $entry)
                    <input type="checkbox" name="selected_news[]" value="{{ $entry->id }}"
                        id="print-news-{{ $entry->id }}" style="display: none;">
                @endforeach

                <div class="d-flex justify-content-between align-items-center">
                    
                   <button type="submit" class="btn btn-navy px-4 py-2 shadow-sm rounded">
                    Print Selected
                </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript to sync checkboxes --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const visibleCheckboxes = document.querySelectorAll('form[action="{{ route('telechannels.videos.remove.selected') }}"] input[type="checkbox"]');
        visibleCheckboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                const printCb = document.querySelector(`#print-news-${cb.value}`);
                if (printCb) {
                    printCb.checked = cb.checked;
                }
            });
        });
    });
</script>

@endsection