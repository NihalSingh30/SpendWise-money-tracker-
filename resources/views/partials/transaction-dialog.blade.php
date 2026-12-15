<dialog class="transaction-dialog" aria-labelledby="modal-title" data-modal>
    <header class="dialog-heading">
        <h2 id="modal-title">Tambah transaksi</h2>
        <button class="icon-button" type="button" aria-label="Tutup dialog" data-modal-close><x-icon name="close" /></button>
    </header>
    <form class="transaction-form" data-transaction-form>
        <fieldset class="transaction-type">
            <legend>Jenis transaksi</legend>
            <label><input type="radio" name="type" value="expense" checked> Pengeluaran</label>
            <label><input type="radio" name="type" value="income"> Pemasukan</label>
        </fieldset>
        <div class="field"><label for="amount">Jumlah (Rp)</label><input id="amount" name="amount" type="number" min="1" step="1" inputmode="numeric" placeholder="0" required autofocus></div>
        <div class="form-grid">
            <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category" required>
                    <option value="">Pilih kategori</option>
                    <option>Makanan</option><option>Transportasi</option><option>Pendidikan</option><option>Hiburan</option>
                    <option>Belanja</option><option>Tagihan</option><option>Kesehatan</option><option>Lainnya</option>
                    <option data-income-category hidden disabled>Pemasukan</option>
                </select>
            </div>
            <div class="field"><label for="date">Tanggal</label><input id="date" name="date" type="date" value="2026-09-{{ $daysPassed }}" required></div>
        </div>
        <div class="field"><label for="note">Catatan</label><input id="note" name="note" type="text" placeholder="Contoh: Makan siang di kantin" required></div>
        <p class="form-note">Transaksi dari form demo ini tidak disimpan.</p>
        <footer class="dialog-actions"><button class="button" type="button" data-modal-close>Batal</button><button class="button primary-button" type="submit">Simpan transaksi</button></footer>
    </form>
</dialog>
