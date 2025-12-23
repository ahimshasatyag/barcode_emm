@extends('layout.app')

@section('content')
    <style>
        .page-content { padding-top: 8px; }
        .card { background: var(--surface); border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,.08); font-size: 12px; width: 100%; }
        .card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .card-title { font-size: 12px; font-weight: 700; color: var(--text); }
        .card-body { padding: 20px; }
        .page-content .content-wrapper .content { padding-left: 0; padding-right: 0; }
        .table { width: 100%; border-collapse: collapse; }
        .table thead th { background: var(--surface-variant); color: var(--on-surface-variant); }
        .table th, .table td { border: 1px solid var(--border); padding: 10px 12px; text-align: left; font-size: 12px; }
        .table .text-center { text-align: center; }
        .table-bordered { border: 1px solid var(--border); }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #22c55e; color: #fff; }
        .actions { display: inline-flex; gap: 8px; }
        .btn-light { background: var(--surface-variant); color: var(--on-surface-variant); border: 1px solid var(--border); padding: 8px 12px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .btn-primary { background: var(--primary); color: var(--on-primary); border: 1px solid var(--primary); padding: 8px 12px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .filter-form { display: flex; gap: 10px; align-items: center; flex-wrap: nowrap; }
        .filter-input { padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--surface); color: var(--text); min-width: 360px; font-size: 12px; flex: 1; }
        .filter-select { padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--surface); color: var(--text); min-width: 200px; font-size: 12px; }
        .d-flex { display: flex; }
        .justify-content-start { justify-content: flex-start; }
        .justify-content-center { justify-content: center; }
        .mt-4 { margin-top: 16px; }
        .pagination { display: inline-flex; gap: 6px; align-items: center; }
        .page-item { list-style: none; }
        .page-link { display: inline-block; padding: 6px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--surface); color: var(--text); font-size: 12px; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); color: var(--on-primary); }
        .page-item.disabled .page-link { opacity: .5; pointer-events: none; }
        .pagination-wrap { display: flex; flex-direction: column; gap: 8px; align-items: center; }
        .pagination-summary { color: var(--on-surface-variant); font-size: 12px; }
    </style>

    <div class="page-content pt-3">
        <div class="content-wrapper">
                <div class="card">
                    <div class="card-header header-elements-inline">
                        <h3 class="card-title"><b>Barcode List</b></h3>
                        <div class="header-elements">
                            <div class="filter-form">
                                <div style="min-width:360px; flex:1" wire:ignore>
                                    <select id="productSelect" class="filter-select" style="width:100%">
                                        <option value="">Semua produk</option>
                                        @foreach (($products ?? []) as $p)
                                            <option value="{{ $p }}" {{ request('product') === $p ? 'selected' : '' }}>{{ $p }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="button" class="btn-light" id="filterApply">Filter</button>
                                <a class="btn-primary" href="{{ route('barcode.generate', [], false) }}">Tambah</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body align-items-sm-center flex-sm-wrap">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px">No</th>
                                    <th class="text-center">Produk</th>
                                    <th class="text-center">Lokasi</th>
                                    <th class="text-center">Nomor SN</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barcodes as $barcode)
                                    @php $rowNumber = (($barcodes->firstItem() ?? 1) + $loop->index); @endphp
                                    @php $ok = strtoupper($barcode->status ?? '') === 'SUCCESS'; @endphp
                                    @php $pName = optional($barcode->product)->nm_product ?? '-'; @endphp
                                    @php $lName = optional($barcode->location)->location_name ?? optional($barcode->location)->full_name ?? '-'; @endphp
                                    <tr>
                                        <td class="text-center">{{ $rowNumber }}</td>
                                        <td class="text-center">{{ $pName }}</td>
                                        <td class="text-center">{{ $lName }}</td>
                                        <td class="text-center">{{ $barcode->sn ?? '-' }}</td>
                                        <td class="text-center">{{ isset($barcode->date) ? \Carbon\Carbon::parse($barcode->date)->format('d-m-Y') : '-' }}</td>
                                        <td class="text-center"><span class="badge {{ $ok ? 'badge-success' : 'badge-secondary' }}">{{ $ok ? 'SUCCESS' : ($barcode->status ?? '-') }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @if($barcodes->hasPages())
                            <div class="pagination-wrap mt-4 d-flex justify-content-center">
                                <ul class="pagination">
                                    <li class="page-item {{ $barcodes->onFirstPage() ? 'disabled' : '' }}">
                                        @if($barcodes->onFirstPage())
                                            <span class="page-link">Prev</span>
                                        @else
                                            <a class="page-link" href="{{ $barcodes->previousPageUrl() }}">Prev</a>
                                        @endif
                                    </li>
                                    @for ($page = 1; $page <= $barcodes->lastPage(); $page++)
                                        <li class="page-item {{ $page === $barcodes->currentPage() ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $barcodes->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endfor
                                    <li class="page-item {{ !$barcodes->hasMorePages() ? 'disabled' : '' }}">
                                        @if($barcodes->hasMorePages())
                                            <a class="page-link" href="{{ $barcodes->nextPageUrl() }}">Next</a>
                                        @else
                                            <span class="page-link">Next</span>
                                        @endif
                                    </li>
                                </ul>
                                <div class="pagination-summary" style="text-align:center">
                                    Menampilkan {{ $barcodes->firstItem() }} sampai {{ $barcodes->lastItem() }} dari {{ $barcodes->total() }} data
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
        </div>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        (function(){
            var $sel = $('#productSelect');
            if ($sel.length) {
                $sel.select2({
                    placeholder: 'Cari produk',
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "{{ route('barcode.products', [], false) }}",
                        dataType: 'json',
                        delay: 200,
                        data: function (params) {
                            return {
                                q: params.term || '',
                                page: params.page || 1
                            };
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return {
                                results: data.results || [],
                                pagination: { more: data.pagination && data.pagination.more }
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });
                var initial = @json(request('product'));
                if (initial && initial !== 'Semua produk') {
                    var opt = new Option(initial, initial, true, true);
                    $sel.append(opt).trigger('change');
                }
                function apply(val) {
                    if (window.Livewire && typeof window.Livewire.emit === 'function') {
                        window.Livewire.emit('barcodeFilterChanged', { product: val });
                    } else {
                        var base = "{{ route('barcode.list', [], false) }}";
                        var url = val ? (base + "?product=" + encodeURIComponent(val)) : base;
                        window.location.assign(url);
                    }
                }
                $('#filterApply').on('click', function(){ apply($sel.val() || ''); });
            }
        })();
    </script>
    @endsection
