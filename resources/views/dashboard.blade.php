@extends('layout.app')

@section('content')
    <style>
        .container { max-width: 1200px; margin: 0 auto; padding: 0 16px; }
        .row { display: flex; flex-wrap: wrap; margin: -8px; }
        .col-md-3 { width: 25%; padding: 8px; }
        @media (max-width: 992px) { .col-md-3 { width: 50%; } }
        @media (max-width: 576px) { .col-md-3 { width: 100%; } }

        .card-counter { position: relative; box-shadow: 2px 2px 10px #dadada; margin: 5px; padding: 20px 10px; background-color: var(--surface); height: 100px; border-radius: 5px; transition: .3s linear all; color: var(--text); }
        .card-counter:hover { box-shadow: 4px 4px 20px #dadada; transition: .3s linear all; }
        .card-counter.primary { background-color: var(--primary); color: var(--on-primary); }
        .card-counter.danger { background-color: var(--notification); color: var(--on-primary); }
        .card-counter.success { background-color: var(--secondary); color: var(--on-secondary); }
        .card-counter.info { background-color: var(--tertiary); color: var(--on-tertiary); }
        .card-counter i { font-size: 5em; opacity: 0.2; }
        .card-counter .count-numbers { position: absolute; right: 35px; top: 20px; font-size: 32px; display: block; }
        .card-counter .count-name { position: absolute; right: 35px; top: 65px; font-style: italic; text-transform: capitalize; opacity: 0.8; display: block; font-size: 18px; }
    </style>

    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="card-counter primary">
                    <i class="fa-solid fa-barcode"></i>
                    <span class="count-numbers">{{ $barcodeTotal ?? 0 }}</span>
                    <span class="count-name">Barcode Scanned</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-counter danger">
                    <i class="fa-solid fa-barcode"></i>
                    <span class="count-numbers">{{ $unscanned ?? 0 }}</span>
                    <span class="count-name">Barcode Unscanned</span>
                </div>
            </div>

        </div>
    </div>
@endsection
