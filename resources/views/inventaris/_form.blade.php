{{-- Isian form dipakai bersama oleh create.blade.php dan edit.blade.php --}}
<div class="form-grid">
    <div class="field">
        <label for="lokasi">Lokasi</label>
        <select id="lokasi" name="lokasi" required>
            <option value="">Pilih lokasi</option>
            @foreach (\App\Models\Inventaris::DAFTAR_LOKASI as $lantai => $isi)
                <optgroup label="{{ $lantai }}">
                    @foreach ($isi as $lokasi)
                        <option value="{{ $lokasi }}" @selected(old('lokasi', $inventaris->lokasi) === $lokasi)>{{ $lokasi }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('lokasi') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="barang">Nama barang</label>
        <select id="barang" name="barang" required>
            <option value="">Pilih barang</option>
            @foreach (\App\Models\Inventaris::DAFTAR_BARANG as $barang)
                <option value="{{ $barang }}" @selected(old('barang', $inventaris->barang) === $barang)>{{ $barang }}</option>
            @endforeach
        </select>
        @error('barang') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="merek">Merek</label>
        <input type="text" id="merek" name="merek" list="daftar-merek" maxlength="50"
            value="{{ old('merek', $inventaris->merek) }}" placeholder="Contoh: Panasonic" required>
        <datalist id="daftar-merek">
            @foreach ($daftarMerek ?? [] as $merek)
                <option value="{{ $merek }}">
            @endforeach
        </datalist>
        @error('merek') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field>
    
    <div class="field">
        <label for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" required>
            @foreach (\App\Models\Inventaris::KONDISI as $kondisi)
                <option value="{{ $kondisi }}" @selected(old('kondisi', $inventaris->kondisi ?? 'Baik') === $kondisi)>{{ $kondisi }}</option>
            @endforeach
        </select>
        @error('kondisi') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label for="keterangan">Keterangan tambahan</label>
        <textarea id="keterangan" name="keterangan" rows="3" maxlength="255" placeholder="Opsional (contoh: AC kurang dingin)">{{ old('keterangan', $inventaris->keterangan) }}</textarea>
        @error('keterangan') <div class="error-text">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn" href="{{ route('inventaris.index') }}">Batal</a>
</div>
