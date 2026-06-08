@extends('layouts.admin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <h2>BUAT TRANSAKSI BARU (KASIR)</h2>
        </div>

        <div class="row clearfix">
            <div class="col-xs-12" style="margin-bottom: 15px;">
                <a href="{{ route('transaksi.index') }}" class="btn btn-default waves-effect">
                    <i class="material-icons" style="vertical-align: middle; font-size: 18px;">arrow_back</i>
                    Kembali ke Daftar Transaksi
                </a>
            </div>
        </div>

        <form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
            @csrf
            
            <div class="row clearfix">
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header bg-blue">
                            <h2>Informasi Transaksi & Pelanggan</h2>
                        </div>
                        <div class="body">
                            <label>Tipe Transaksi</label>
                            <div class="form-group">
                                <input name="tipe_transaksi" type="radio" id="radio_servis" value="servis" class="with-gap radio-col-blue" checked />
                                <label for="radio_servis">Servis Bengkel (Alur B)</label>
                                <br>
                                <input name="tipe_transaksi" type="radio" id="radio_penjualan" value="penjualan_langsung" class="with-gap radio-col-teal" />
                                <label for="radio_penjualan">Penjualan Langsung (Alur A)</label>
                            </div>

                            <hr>
                            <div id="section_pelanggan">
                                <label>Plat Nomor Kendaraan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="plat_nomor" id="input_plat_nomor" class="form-control" placeholder="Ketik Plat Nomor (Misal: B 1234 ABC)" autocomplete="off">
                                    </div>
                                    <small class="text-info" id="status_pelanggan">*Ketik plat nomor untuk mencari, atau ketik baru.</small>
                                </div>

                                <label>Nama Pelanggan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <input type="text" name="nama_pelanggan" id="input_nama_pelanggan" class="form-control" placeholder="Nama lengkap pelanggan">
                                    </div>
                                </div>
                                <input type="hidden" name="pelanggan_id" id="hidden_pelanggan_id" value="">
                            </div>
                        </div>
                    </div>
                    <div class="card" id="card_servis_info">
                        <div class="header bg-orange">
                            <h2>Alokasi Paddock & Mekanik</h2>
                        </div>
                        <div class="body">
                            <label>Pilih Paddock (Yang Idle)</label>
                            <div class="form-group">
                                <select name="paddock_id" id="paddock_id" required style="width: 100%; padding: 6px 12px; border: 1px solid #ccc; height: 34px; background-color: white; border-bottom: 1px solid #ddd; outline: none; box-shadow: none; border-radius: 0;">
                                    <option value="">-- Pilih Paddock --</option>
                                    @foreach($paddocks as $pad)
                                        @if($pad->status == 'idle')
                                            <option value="{{ $pad->id }}">{{ $pad->nomor_paddock }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <br>
                            <label class="">Pilih Mekanik (Yang Hadir & Idle)</label>
                            <div class="form-group">
                                <select name="mekanik_id" id="mekanik_id" required style="width: 100%; padding: 6px 12px; border: 1px solid #ccc; height: 34px; background-color: white; border-bottom: 1px solid #ddd; outline: none; box-shadow: none; border-radius: 0;">
                                    <option value="">-- Pilih Mekanik --</option>
                                    @foreach($mekaniks as $mek)
                                        <option value="{{ $mek->id }}">{{ $mek->nama_mekanik }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <br>
                            <label>Keluhan Kendaraan</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <textarea name="keluhan" rows="3" class="form-control no-resize" placeholder="Catatan keluhan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>Rincian Item (Jasa / Sparepart)</h2>
                            <ul class="header-dropdown m-r--5">
                                <li>
                                    <button type="button" class="btn bg-green waves-effect" id="btnTambahBaris">
                                        <i class="material-icons">add</i> TAMBAH ITEM
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="tabelRincian">
                                    <thead>
                                        <tr>
                                            <th width="15%">Jenis</th>
                                            <th width="35%">Nama Item</th>
                                            <th width="10%">Qty</th>
                                            <th width="20%">Harga Satuan (Rp)</th>
                                            <th width="15%">Subtotal (Rp)</th>
                                            <th width="5%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyRincian">
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-right"><strong>TOTAL BAYAR :</strong></td>
                                            <td>
                                                <input type="text" class="form-control font-bold col-cyan text-right" id="total_bayar_display" value="0" readonly style="border: none; background: transparent; font-size: 18px;">
                                                <input type="hidden" name="total_bayar" id="total_bayar_input" value="0">
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-block btn-lg bg-pink waves-effect">PROSES & SIMPAN TRANSAKSI</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        const jasas = @json($jasas);
        const spareparts = @json($spareparts);
        const pelanggans = @json($pelanggans);
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mematikan paksa plugin selectpicker bawaan AdminBSB yang membandel
            setTimeout(function() {
                if (typeof $ !== 'undefined' && $.fn.selectpicker) {
                    $('#paddock_id').selectpicker('destroy');
                    $('#mekanik_id').selectpicker('destroy');
                    
                    // Memastikan dropdown asli tetap terlihat
                    $('#paddock_id').css('display', 'block');
                    $('#mekanik_id').css('display', 'block');
                }
            }, 500);

            // Logika Pencarian Pelanggan Pintar
            const inputPlat = document.getElementById('input_plat_nomor');
            const inputNama = document.getElementById('input_nama_pelanggan');
            const hiddenPelangganId = document.getElementById('hidden_pelanggan_id');
            const statusPelanggan = document.getElementById('status_pelanggan');

            inputPlat.addEventListener('input', function() {
                // Jangan pakai trim() di sini, karena kalau user ketik spasi di akhir, spasinya langsung hilang
                let rawInput = this.value.toUpperCase();
                this.value = rawInput; // auto uppercase tanpa menghilangkan spasi di tengah ngetik
                
                let searchPlat = rawInput.trim(); // Trim hanya untuk pencarian
                
                if (searchPlat === '') {
                    hiddenPelangganId.value = '';
                    inputNama.value = '';
                    statusPelanggan.innerHTML = '*Ketik plat nomor untuk mencari, atau ketik baru.';
                    statusPelanggan.className = 'text-info';
                    return;
                }

                // Cari di database (JSON)
                let found = pelanggans.find(p => p.plat_nomor.toUpperCase().trim() === searchPlat);
                
                if (found) {
                    // Jika ketemu pelanggan lama
                    hiddenPelangganId.value = found.id;
                    inputNama.value = found.nama_pelanggan;
                    statusPelanggan.innerHTML = '✔️ Pelanggan Ditemukan!';
                    statusPelanggan.className = 'text-success font-bold';
                    // Optional: kunci input nama agar tidak diubah sembarangan jika ketemu
                    // inputNama.setAttribute('readonly', 'readonly');
                } else {
                    // Jika pelanggan baru
                    hiddenPelangganId.value = '';
                    statusPelanggan.innerHTML = '✨ Pelanggan Baru. Silakan isi nama.';
                    statusPelanggan.className = 'text-warning font-bold';
                    inputNama.removeAttribute('readonly');
                }
            });
            // Toggling Panel Servis vs Penjualan Langsung
            const radioServis = document.getElementById('radio_servis');
            const radioPenjualan = document.getElementById('radio_penjualan');
            const cardServisInfo = document.getElementById('card_servis_info');
            const selectPaddock = document.getElementById('paddock_id');
            const selectMekanik = document.getElementById('mekanik_id');

            function toggleTipeTransaksi() {
                const sectionPelanggan = document.getElementById('section_pelanggan');
                if(radioPenjualan.checked) {
                    cardServisInfo.style.display = 'none';
                    sectionPelanggan.style.display = 'none'; // Sembunyikan form pelanggan
                    selectPaddock.removeAttribute('required');
                    selectMekanik.removeAttribute('required');
                } else {
                    cardServisInfo.style.display = 'block';
                    sectionPelanggan.style.display = 'block'; // Tampilkan form pelanggan
                    selectPaddock.setAttribute('required', 'required');
                    selectMekanik.setAttribute('required', 'required');
                }
            }

            radioServis.addEventListener('change', toggleTipeTransaksi);
            radioPenjualan.addEventListener('change', toggleTipeTransaksi);
            toggleTipeTransaksi(); // run on load

            // Menambah baris item
            const btnTambahBaris = document.getElementById('btnTambahBaris');
            const tbodyRincian = document.getElementById('tbodyRincian');
            let rowCount = 0;

            btnTambahBaris.addEventListener('click', function() {
                rowCount++;
                
                // Jika Penjualan Langsung, hanya boleh sparepart
                let jenisOptions = radioPenjualan.checked ? 
                    `<option value="sparepart" selected>Sparepart</option>` : 
                    `<option value="">-- Pilih --</option>
                     <option value="jasa">Jasa</option>
                     <option value="sparepart">Sparepart</option>`;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select class="form-control select-jenis" name="items[${rowCount}][jenis]" required>
                            ${jenisOptions}
                        </select>
                    </td>
                    <td>
                        <select class="form-control select-item" name="items[${rowCount}][id_item]" required>
                            <option value="">-- Pilih Jenis Dulu --</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" class="form-control input-qty" name="items[${rowCount}][qty]" value="1" min="1" required>
                    </td>
                    <td>
                        <input type="number" class="form-control input-harga" name="items[${rowCount}][harga]" value="0" min="0" required readonly>
                    </td>
                    <td>
                        <input type="text" class="form-control input-subtotal text-right" value="0" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-xs btnHapusBaris"><i class="material-icons">delete</i></button>
                    </td>
                `;
                tbodyRincian.appendChild(tr);
                
                // Re-init bootstrap-select for dynamically added elements if needed (optional since we use standard select class="form-control" without show-tick here to avoid bootstrap-select JS bugs on dynamic elements)
                
                // Event listener untuk row baru
                attachRowEvents(tr, rowCount);
                if(radioPenjualan.checked) {
                    tr.querySelector('.select-jenis').dispatchEvent(new Event('change'));
                }
            });

            function attachRowEvents(row, rowIndex) {
                const selectJenis = row.querySelector('.select-jenis');
                const selectItem = row.querySelector('.select-item');
                const inputQty = row.querySelector('.input-qty');
                const inputHarga = row.querySelector('.input-harga');
                const inputSubtotal = row.querySelector('.input-subtotal');
                const btnHapus = row.querySelector('.btnHapusBaris');

                // Saat jenis berubah (Jasa / Sparepart)
                selectJenis.addEventListener('change', function() {
                    let type = this.value;
                    let options = '<option value="">-- Pilih Item --</option>';
                    
                    if(type === 'jasa') {
                        jasas.forEach(j => {
                            options += `<option value="${j.id}" data-harga="${j.harga}">${j.nama_jasa}</option>`;
                        });
                        // Kunci Qty ke 1 untuk Jasa
                        inputQty.value = 1;
                        inputQty.setAttribute('readonly', 'readonly');
                        inputQty.style.background = '#f5f5f5';
                    } else if (type === 'sparepart') {
                        spareparts.forEach(s => {
                            options += `<option value="${s.id}" data-harga="${s.harga_jual}">[${s.kode_part}] ${s.nama_part}</option>`;
                        });
                        // Bebaskan Qty untuk Sparepart
                        inputQty.removeAttribute('readonly');
                        inputQty.style.background = '';
                    }
                    
                    selectItem.innerHTML = options;
                    inputHarga.value = 0;
                    inputHarga.setAttribute('readonly', 'readonly');
                    hitungSubtotal();
                });

                // Saat Item dipilih (Update Harga Satuan)
                selectItem.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const harga = selectedOption.getAttribute('data-harga');
                    
                    if(harga !== null) {
                        inputHarga.value = harga;
                        // Logika Jasa Kustom (Dinamis) -> Jika harga dari database 0, buka readonly
                        if(parseFloat(harga) === 0 && selectJenis.value === 'jasa') {
                            inputHarga.removeAttribute('readonly');
                        } else {
                            inputHarga.setAttribute('readonly', 'readonly');
                        }
                    } else {
                        inputHarga.value = 0;
                    }
                    hitungSubtotal();
                });

                // Saat Qty atau Harga diinput manual (untuk custom) berubah
                inputQty.addEventListener('input', hitungSubtotal);
                inputHarga.addEventListener('input', hitungSubtotal);

                function hitungSubtotal() {
                    const q = parseFloat(inputQty.value) || 0;
                    const h = parseFloat(inputHarga.value) || 0;
                    const sub = q * h;
                    inputSubtotal.value = new Intl.NumberFormat('id-ID').format(sub);
                    hitungTotalBayar();
                }

                // Hapus Baris
                btnHapus.addEventListener('click', function() {
                    row.remove();
                    hitungTotalBayar();
                });
            }

            // Menghitung Total Keseluruhan
            function hitungTotalBayar() {
                let total = 0;
                document.querySelectorAll('#tbodyRincian tr').forEach(row => {
                    const q = parseFloat(row.querySelector('.input-qty').value) || 0;
                    const h = parseFloat(row.querySelector('.input-harga').value) || 0;
                    total += (q * h);
                });
                document.getElementById('total_bayar_display').value = new Intl.NumberFormat('id-ID').format(total);
                document.getElementById('total_bayar_input').value = total;
            }
        });
    </script>
</section>
@endsection
