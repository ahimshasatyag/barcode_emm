@extends('layout.app')

@section('content')
    <style>
        .page-content { padding-top: 8px; }
        .card { background: var(--surface); border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,.08); font-size: 12px; width: 100%; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .card-title { font-size: 12px; font-weight: 700; color: var(--text); }
        .card-body { padding: 20px; }
        .page-content .content-wrapper .content { padding-left: 0; padding-right: 0; }

        .detail { display: grid; grid-template-columns: 180px 1fr; gap: 12px 16px; }
        .label { font-weight: 600; color: var(--text); font-size: 12px; }
        .value { color: var(--text); font-size: 12px; }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #22c55e; color: #fff; }
        .badge-secondary { background: var(--surface-variant); color: var(--on-surface-variant); }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .btn-primary { background: var(--primary); color: var(--on-primary); border: 1px solid var(--primary); padding: 10px 14px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .btn-light { background: var(--surface-variant); color: var(--on-surface-variant); border: 1px solid var(--border); padding: 10px 14px; border-radius: 8px; font-weight: 600; font-size: 12px; }
    </style>

    <div class="page-content pt-3">
        <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><b>Detail Barcode</b></h3>
                    </div>
                    <div class="card-body">
                        @php
                            $b = null;
                            if (isset($barcode)) {
                                $b = is_array($barcode) ? (object) $barcode : $barcode;
                            }
                        @endphp

                        @if($b)
                            <div class="detail">
                                <div class="label">Produk</div>
                                <div class="value">{{ $b->product ?? '-' }}</div>

                                <div class="label">Lokasi</div>
                                <div class="value">{{ $b->location ?? '-' }}</div>

                                <div class="label">Nomor SN</div>
                                <div class="value">{{ $b->sn ?? '-' }}</div>

                                <div class="label">Date</div>
                                <div class="value">{{ isset($b->date) ? \Carbon\Carbon::parse($b->date)->format('Y-m-d') : '-' }}</div>

                                <div class="label">Status</div>
                                <div class="value">
                                    @php $ok = strtoupper($b->status ?? '') === 'SUCCESS'; @endphp
                                    <span class="badge {{ $ok ? 'badge-success' : 'badge-secondary' }}">{{ $ok ? 'SUCCESS' : ($b->status ?? '-') }}</span>
                                </div>
                            </div>
                        @else
                            <div class="value">Tidak ada data</div>
                        @endif

                        <div class="actions">
                            <a class="btn-light" href="{{ route('barcode.list', [], false) }}">Kembali</a>
                            <a class="btn-primary" href="{{ route('barcode.create', [], false) }}">Tambah</a>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    @endsection
