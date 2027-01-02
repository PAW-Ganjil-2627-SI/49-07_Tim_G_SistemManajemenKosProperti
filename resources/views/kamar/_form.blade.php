<div class="form-grid">
    <div class="field">
        <label for="kode_kamar">Kode kamar</label>
        <input id="kode_kamar" name="kode_kamar" value="{{ old('kode_kamar', $kamar->kode_kamar) }}" placeholder="Contoh: Kamar 004" required>
        @error('kode_kamar') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="tipe">Tipe kamar</label>
        <select id="tipe" name="tipe" required>
            <option value="">Pilih tipe</option>
            @foreach (['Standard', 'Deluxe', 'Premium'] as $tipe)
                <option value="{{ $tipe }}" @selected(old('tipe', $kamar->tipe) === $tipe)>{{ $tipe }}</option>
            @endforeach
        </select>
        @error('tipe') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="panjang">Panjang ruangan (m)</label>
        <input type="number" step="0.1" min="1" id="panjang" name="panjang" value="{{ old('panjang', $kamar->panjang) }}" required>
        @error('panjang') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="lebar">Lebar ruangan (m)</label>
        <input type="number" step="0.1" min="1" id="lebar" name="lebar" value="{{ old('lebar', $kamar->lebar) }}" required>
        @error('lebar') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="harga_sewa">Harga sewa dasar (Rp / bulan)</label>
        <input type="number" min="0" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa', $kamar->harga_sewa) }}" required>
        @error('harga_sewa') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="status">Status kamar</label>
        <select id="status" name="status" required>
            @foreach (['Tersedia', 'Terisi'] as $status)
                <option value="{{ $status }}" @selected(old('status', $kamar->status ?? 'Tersedia') === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>

    <div class="field full">
        <div class="field">
        <label>Fasilitas dalam kamar</label>
            <select id="staff_id" name="staff_id">
                <option value="">Belum ditentukan</option>
                    @foreach ($daftar as $item)
                        <option value="{{$item->id}}"
                            @selected(old('staff_id', $kamar->staff_id)==$item->id)>{{$item->nama}}
                        </option>
                    @endforeach
            </select>
        @error('staff_id')<div class="error-text">{{$message}}</div>@enderror
        </div>  
        @php $terpilih = old('fasilitas', array_filter(array_map('trim', explode(',', $kamar->fasilitas ?? '')))); @endphp
        <div class="checks">
            @foreach (['Kasur', 'Lemari', 'WiFi', 'AC', 'Kamar Mandi Dalam'] as $fasilitas)
                <label>
                    <input type="checkbox" name="fasilitas[]" value="{{ $fasilitas }}" @checked(in_array($fasilitas, $terpilih))> {{ $fasilitas }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="field full">
        <label for="keterangan">Keterangan tambahan</label>
        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Opsional">{{ old('keterangan', $kamar->keterangan) }}</textarea>
    </div>
</div>

<div class="form-actions">
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn" href="{{ route('kamar.index') }}">Batal</a>
</div>
