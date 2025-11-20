@extends('layouts.app')

@section('title', 'Blank Page')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h3 class="page-title">Blank Page</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Blank Page</li>
        </ol>
    </nav>
</div>

<!-- Main Content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Card Title</h4>
                <p class="card-description">
                    This is a blank page template with basic structure including title, breadcrumb, and card.
                </p>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                    Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
                <p class="mb-0">
                    Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                    Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Additional Example Cards -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Example Card 1</h4>
                <p class="card-description">
                    You can add multiple cards in a row using grid system.
                </p>
                <p class="mb-0">
                    This card uses col-md-6 class to take half width on medium screens and above.
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Example Card 2</h4>
                <p class="card-description">
                    Cards provide a clean bordered container for your content.
                </p>
                <p class="mb-0">
                    You can customize the content inside each card as needed for your application.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
