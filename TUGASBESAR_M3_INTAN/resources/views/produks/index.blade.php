@extends('layouts.app')

@section('title', 'PAW Store | Product Catalog')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">YOUR STORE, YOUR STYLE</p>
            <h1>Katalog Produk<span>.</span></h1>
            <p class="subtitle">Kelola produk tokomu dengan lebih mudah.</p>
        </div>
        <button class="btn btn-primary" onclick="openAddModal()">
            <span>＋</span> Add Item
        </button>
    </section>

    <section class="toolbar">
        <form method="GET" action="{{ route('produks.index') }}" class="search-box">
            <span>⌕</span>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk atau merek...">
        </form>
        <span class="product-count">
            Total <strong>{{ count($produk) }}</strong> produk
        </span>
    </section>

    <section class="catalog">
        <div class="catalog-heading">
            <span>PRODUK</span>
            <span>DETAIL PRODUK</span>
            <span>STOK</span>
            <span>AKSI</span>
        </div>

        @forelse ($produk as $p)
        <article class="product-row">
            <div class="product-identity">
                <div class="product-thumb">
                    {{ strtoupper(substr($p->nama_produk, 0, 1)) }}
                </div>
                <div>
                    <h3>{{ $p->nama_produk }}</h3>
                    <p>{{ $p->merek }} · {{ $p->warna }} · {{ $p->ukuran }}</p>
                    <strong class="price">Rp{{ number_format($p->harga, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="product-detail">
                <small>BERAT</small>
                <span>{{ $p->berat }} gram</span>
            </div>

            <div>
                <span class="stock-pill {{ $p->stok <= 5 ? 'low-stock' : '' }}">
                    {{ $p->stok }} unit
                </span>
            </div>

            <div class="row-actions">
                <button class="btn-edit"
                    onclick="openEditModal(this)"
                    data-id="{{ $p->id }}"
                    data-nama="{{ $p->nama_produk }}"
                    data-merek="{{ $p->merek }}"
                    data-harga="{{ $p->harga }}"
                    data-warna="{{ $p->warna }}"
                    data-ukuran="{{ $p->ukuran }}"
                    data-stok="{{ $p->stok }}"
                    data-berat="{{ $p->berat }}">
                    Edit
                </button>
                
                <form action="{{ route('produks.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete" aria-label="Hapus produk">×</button>
                </form>
            </div>
        </article>
        @empty
            <div class="empty-state">
                <div class="empty-icon">♡</div>
                <h3>Belum ada produk</h3>
                <p>Yuk, tambahkan produk pertamamu ke PAW Store.</p>
                <button class="btn btn-primary" onclick="openAddModal()">
                    + Tambah Produk
                </button>
            </div>
        @endforelse
    </section>

    <!-- MODAL TAMBAH / EDIT -->
    <div class="modal-overlay" id="productModal" onclick="closeModalOutside(event)">
        <section class="modal" role="dialog">
            <div class="modal-heading">
                <div class="modal-symbol" id="modalSymbol">＋</div>
                <div class="modal-title">
                    <h2 id="modalTitle">Tambah Produk</h2>
                    <p id="modalSubtitle">Masukkan informasi produk baru.</p>
                </div>
                <button type="button" class="close-modal" onclick="closeModal()">×</button>
            </div>

            <form method="POST" id="productForm">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <label for="nama">Nama Produk</label>
                <input id="nama" name="nama_produk" type="text" required maxlength="100">

                <label for="merek">Merek</label>
                <input id="merek" name="merek" type="text" required maxlength="100">

                <div class="form-grid">
                    <div>
                        <label for="harga">Harga (Rp)</label>
                        <input id="harga" name="harga" type="number" min="0" required>
                    </div>
                    <div>
                        <label for="stok">Stok</label>
                        <input id="stok" name="stok" type="number" min="0" required>
                    </div>
                    <div>
                        <label for="warna">Warna</label>
                        <input id="warna" name="warna" type="text" required maxlength="50">
                    </div>
                    <div>
                        <label for="ukuran">Ukuran</label>
                        <input id="ukuran" name="ukuran" type="text" required maxlength="20">
                    </div>
                </div>

                <label for="berat">Berat (gram)</label>
                <input id="berat" name="berat" type="number" min="0" required>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveButton">Simpan Produk</button>
                </div>
            </form>
        </section>
    </div>

    <script>
    const modal = document.getElementById("productModal");
    const form = document.getElementById("productForm");
    const formMethod = document.getElementById("formMethod");

    function openAddModal() {
        form.reset();
        form.action = "{{ route('produks.store') }}";
        formMethod.value = "POST";
        document.getElementById("modalTitle").textContent = "Tambah Produk";
        document.getElementById("modalSymbol").textContent = "＋";
        document.getElementById("saveButton").textContent = "Simpan Produk";
        modal.classList.add("show");
    }

    function openEditModal(button) {
        form.reset();
        const id = button.dataset.id;
        form.action = `/produks/${id}`;
        formMethod.value = "PUT";

        document.getElementById("nama").value = button.dataset.nama;
        document.getElementById("merek").value = button.dataset.merek;
        document.getElementById("harga").value = button.dataset.harga;
        document.getElementById("warna").value = button.dataset.warna;
        document.getElementById("ukuran").value = button.dataset.ukuran;
        document.getElementById("stok").value = button.dataset.stok;
        document.getElementById("berat").value = button.dataset.berat;

        document.getElementById("modalTitle").textContent = "Edit Produk";
        document.getElementById("modalSymbol").textContent = "✎";
        document.getElementById("saveButton").textContent = "Simpan Perubahan";
        modal.classList.add("show");
    }

    function closeModal() {
        modal.classList.remove("show");
    }

    function closeModalOutside(event) {
        if (event.target === modal) closeModal();
    }
    </script>
@endsection