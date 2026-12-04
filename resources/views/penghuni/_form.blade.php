@csrf

<div class="form-grid">
    <div class="field">
        <label for="nama">Nama</label>
        <input id="nama" type="text" name="nama" placeholder="Contoh: Greenaura" value="{{ old('nama', $penghuni->nama) }}">
        @error('nama') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="no_ktp">No KTP</label>
        <input id="no_ktp" type="text" name="no_ktp" placeholder="No KTP" maxlength="16" value="{{ old('no_ktp', $penghuni->no_ktp) }}">
        @error('no_ktp') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="pekerjaan">Pekerjaan</label>
        <select id="pekerjaan" name="pekerjaan">
            <option value="">-- Pilih --</option>
            <option value="Mahasiswa" {{ old('pekerjaan', $penghuni->pekerjaan) == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            <option value="Karyawan" {{ old('pekerjaan', $penghuni->pekerjaan) == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
            <option value="Lainnya" {{ old('pekerjaan', $penghuni->pekerjaan) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
        @error('pekerjaan') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="no_kamar">No Kamar</label>
        <input id="no_kamar" type="text" name="no_kamar" placeholder="Contoh: 001" value="{{ old('no_kamar', $penghuni->no_kamar) }}">
        @error('no_kamar') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="no_hp">No HP</label>
        <input id="no_hp" type="text" name="no_hp" placeholder="Contoh: 085707965768" value="{{ old('no_hp', $penghuni->no_hp) }}">
        @error('no_hp') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="kontak_darurat">Kontak Darurat</label>
        <input id="kontak_darurat" type="text" name="kontak_darurat" placeholder="Contoh: 085707965768" value="{{ old('kontak_darurat', $penghuni->kontak_darurat) }}">
        @error('kontak_darurat') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label for="catatan">Catatan <span>(opsional)</span></label>
        <textarea id="catatan" name="catatan" placeholder="Opsional">{{ old('catatan') }}</textarea>
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('penghuni.index') }}" class="btn">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>
