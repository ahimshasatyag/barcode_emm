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
                        <h3 class="card-title"><b>Tambah Barcode</b></h3>
                    </div>
                    <div class="card-body align-items-sm-center flex-sm-wrap">
                        <form action="{{ route('barcode.store', [], false) }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label class="label" for="product">Produk</label>
                                <div wire:ignore>
                                    <select id="productSelect" class="select" style="width:100%">
                                        @php $oldProduct = old('product'); @endphp
                                        @if($oldProduct)
                                            <option value="{{ $oldProduct }}" selected>{{ $oldProduct }}</option>
                                        @endif
                                    </select>
                                </div>
                                <input type="text" id="product" name="product" value="{{ old('product') }}" list="productOptions" class="input" placeholder="Pilih/cari produk" required style="display:none">
                                <datalist id="productOptions">
                                    @foreach (($products ?? []) as $p)
                                        <option value="{{ $p }}"></option>
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="form-group">
                                <label class="label" for="location">Lokasi</label>
                                <div wire:ignore>
                                    <select id="locationSelect" class="select" style="width:100%">
                                        @php $oldLocation = old('location'); @endphp
                                        @if($oldLocation)
                                            <option value="{{ $oldLocation }}" selected>{{ $oldLocation }}</option>
                                        @endif
                                    </select>
                                </div>
                                <input type="text" id="location" name="location" value="{{ old('location') }}" list="locationOptions" class="input" placeholder="Pilih/cari lokasi" required style="display:none">
                                <datalist id="locationOptions">
                                    @foreach (($locations ?? []) as $l)
                                        <option value="{{ $l }}"></option>
                                    @endforeach
                                </datalist>
                            </div>

                            <div class="form-group">
                                <label class="label" for="sn">Nomor SN</label>
                                <input type="text" id="sn" name="sn" value="{{ old('sn', request('sn')) }}" class="input" placeholder="Masukkan nomor SN" required>
                            </div>

                            <div class="actions">
                                <button class="btn-primary" type="button" id="btn-save">Simpan</button>
                                <a class="btn-danger" href="{{ route('barcode.list', [], false) }}">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
        </div>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('btn-save');
            var $productSelect = window.jQuery ? window.jQuery('#productSelect') : null;
            var $locationSelect = window.jQuery ? window.jQuery('#locationSelect') : null;
            if ($productSelect && $productSelect.length) {
                $productSelect.select2({
                    placeholder: 'Pilih/cari produk',
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "{{ route('barcode.products', [], false) }}",
                        dataType: 'json',
                        delay: 200,
                        data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return { results: data.results || [], pagination: { more: data.pagination && data.pagination.more } };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });
                var oldProduct = @json(old('product'));
                if (oldProduct) {
                    var optP = new Option(oldProduct, oldProduct, true, true);
                    $productSelect.append(optP).trigger('change');
                }
                $productSelect.on('change', function () {
                    var val = $productSelect.val() || '';
                    var hidden = document.getElementById('product');
                    if (hidden) hidden.value = val;
                });
            }
            if ($locationSelect && $locationSelect.length) {
                $locationSelect.select2({
                    placeholder: 'Pilih/cari lokasi',
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: "{{ route('barcode.locations', [], false) }}",
                        dataType: 'json',
                        delay: 200,
                        data: function (params) { return { q: params.term || '', page: params.page || 1 }; },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            return { results: data.results || [], pagination: { more: data.pagination && data.pagination.more } };
                        },
                        cache: true
                    },
                    minimumInputLength: 0
                });
                var oldLocation = @json(old('location'));
                if (oldLocation) {
                    var optL = new Option(oldLocation, oldLocation, true, true);
                    $locationSelect.append(optL).trigger('change');
                }
                $locationSelect.on('change', function () {
                    var val = $locationSelect.val() || '';
                    var hidden = document.getElementById('location');
                    if (hidden) hidden.value = val;
                });
            }
            if (btn) {
                btn.addEventListener('click', function () {
                    var doSave = function(){
                        if (window.Swal) { window.Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: function(){ window.Swal.showLoading(); } }); }
                        var tokenEl = document.querySelector('input[name="_token"]');
                        var token = tokenEl ? tokenEl.value : '';
                        var pEl = document.getElementById('product');
                        var lEl = document.getElementById('location');
                        var sEl = document.getElementById('sn');
                        var pVal = pEl ? (pEl.value || '').trim() : '';
                        var lVal = lEl ? (lEl.value || '').trim() : '';
                        var sVal = sEl ? (sEl.value || '').trim() : '';
                        var realAssign = window.location.assign.bind(window);
                        var pendingRedirect = null;
                        window.location.assign = function (u) { pendingRedirect = u; };
                        var fd = new FormData();
                        fd.append('_token', token);
                        fd.append('product', pVal);
                        fd.append('location', lVal);
                        fd.append('sn', sVal);
                        var savePromise = fetch("{{ route('barcode.store', [], false) }}", { method: 'POST', body: fd }).catch(function(){});
                        var snEl = document.getElementById('sn');
                        var snVal = snEl ? (snEl.value || '').trim() : '';
                        var base = "{{ route('barcode.generate', [], false) }}";
                        var url = snVal ? (base + "?sn=" + encodeURIComponent(snVal) + "#sn") : (base + "#sn");
                        window.location.assign(url);
                        savePromise.then(function(){
                            if (window.Swal) { try { window.Swal.close(); } catch(e) {} return window.Swal.fire({ icon: 'success', title: 'Berhasil', timer: 900, showConfirmButton: false }); }
                        }).then(function(){
                            window.location.assign = realAssign;
                            if (pendingRedirect) { realAssign(pendingRedirect); }
                        }).catch(function(){
                            window.location.assign = realAssign;
                            if (pendingRedirect) { realAssign(pendingRedirect); }
                        });
                    };
                    var runConfirm = function(){
                        if (window.Swal) {
                            window.Swal.fire({ title: 'Simpan data', text: 'Apakah Anda membuat data ini?', icon: 'question', showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Tidak' }).then(function(res){ if (res.isConfirmed) { doSave(); } });
                        } else {
                            if (window.confirm('Simpan data')) { doSave(); }
                        }
                    };
                    var loadSweetAlertAndRun = function(){
                        if (window.Swal) { runConfirm(); return; }
                        var sources = [
                            "{{ asset('global_assets/js/plugins/sweetalert2/sweetalert2.all.min.js') }}",
                            "https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"
                        ];
                        var idx = 0;
                        var tryLoad = function(){
                            var sc = document.createElement('script');
                            sc.src = sources[idx++];
                            sc.async = true;
                            sc.onload = runConfirm;
                            sc.onerror = function(){ if (idx < sources.length) { tryLoad(); } else { runConfirm(); } };
                            document.head.appendChild(sc);
                        };
                        tryLoad();
                    };
                    loadSweetAlertAndRun();
                });
            }
        });
    </script>
    @endsection
