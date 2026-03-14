<aside class="form-card">
    <div class="form-title" id="formTitle">
        <span class="icon">+</span>
        Tambah Tugas Baru
    </div>
    <form id="taskForm">
        <input type="hidden" id="editId">
        <div class="form-grid">
            <div class="field full">
                <label for="inputTitle">Judul Tugas *</label>
                <input type="text" id="inputTitle" placeholder="Masukkan judul tugas..." required>
            </div>
            <div class="field full">
                <label for="inputDesc">Deskripsi</label>
                <textarea id="inputDesc" placeholder="Deskripsi tugas (opsional)..."></textarea>
            </div>
            <div class="field">
                <label for="inputPriority">Prioritas</label>
                <select id="inputPriority">
                    <option value="rendah">Rendah</option>
                    <option value="sedang" selected>Sedang</option>
                    <option value="tinggi">Tinggi</option>
                </select>
            </div>
            <div class="field">
                <label for="inputCategory">Kategori</label>
                <select id="inputCategory">
                    <option value="kerja">Kerja</option>
                    <option value="pribadi">Pribadi</option>
                    <option value="belajar">Belajar</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div class="field full">
                <label for="inputDeadline">Tenggat Waktu</label>
                <input type="date" id="inputDeadline">
            </div>
        </div>
        <div class="btn-row">
            <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
            <button type="button" class="btn btn-ghost" id="btnCancel" style="display:none">Batal</button>
        </div>
    </form>
</aside>
