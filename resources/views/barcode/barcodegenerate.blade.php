@extends('layout.app')

@section('content')
    <style>
        .page-content { padding-top: 8px; }
        .card { background: var(--surface); border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,.08); font-size: 12px; width: 100%; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .card-title { font-size: 12px; font-weight: 700; color: var(--text); }
        .card-body { padding: 20px; }
        .page-content .content-wrapper .content { padding-left: 0; padding-right: 0; }

        .form-group { margin-bottom: 16px; }
        .label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 12px; }
        .input, .select { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--surface); color: var(--text); font-size: 12px; }
        .actions { display: flex; gap: 10px; }
        .btn-primary { background: var(--primary); color: var(--on-primary); border: 1px solid var(--primary); padding: 10px 14px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .btn-danger { background: #ef4444; color: #fff; border: 1px solid #ef4444; padding: 10px 14px; border-radius: 8px; font-weight: 600; font-size: 12px; }
    </style>

    <div class="page-content pt-3">
        <div class="content-wrapper">
                <div class="card">
                    <div class="card-header header-elements-inline">
                        <h3 class="card-title"><b>Generate Barcode</b></h3>
                    </div>
                    <div class="card-body align-items-sm-center flex-sm-wrap">
                        <form action="{{ route('barcode.create', [], false) }}" method="get">
                            @csrf
                            <div class="form-group">
                                <label class="label" for="sn">Nomor SN</label>
                                <input type="text" id="sn" name="sn" value="{{ old('sn', request('sn')) }}" class="input" placeholder="Masukkan nomor SN" required autofocus>
                            </div>

                            <div class="actions">
                                <button class="btn-primary" type="submit">Submit</button>
                                <a class="btn-danger" href="{{ route('barcode.list', [], false) }}">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
        </div>
    </div>
    <script>
        (function () {
            var el = document.getElementById('sn');
            if (!el) return;
            el.focus({ preventScroll: true });
            el.select();
            setTimeout(function () {
                el.focus({ preventScroll: true });
                el.select();
            }, 0);
            window.addEventListener('load', function () {
                el.focus({ preventScroll: true });
                el.select();
            });
            if (location.hash === '#sn') {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.focus({ preventScroll: true });
                el.select();
            }
        })();
    </script>
@endsection
