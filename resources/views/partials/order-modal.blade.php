{{--
  Modal Pemesanan (tema hijau katalog). Pasang sekali di halaman yang punya tombol pesan:
      @include('partials.order-modal')
  Tombol pemicu: elemen apa pun dengan class "btn-select-menu" atau atribut data-order-open
  yang membawa data-menu-id, data-menu-name, data-menu-price (dan opsional data-menu-image).
  Tombol "Pesan Menu Ini" di halaman katalog sudah memakai atribut ini.
--}}
<style>
  .om-backdrop{position:fixed;inset:0;background:rgba(51,106,41,.55);display:none;align-items:center;justify-content:center;padding:16px;z-index:1050}
  .om-backdrop.is-open{display:flex}
  .om-dialog{background:#F9FBE7;color:#336A29;width:100%;max-width:500px;max-height:calc(100vh - 40px);max-height:calc(100dvh - 40px);overflow:hidden;border:2px solid #498428;border-radius:26px;padding:0;font-family:'Plus Jakarta Sans',system-ui,sans-serif;box-shadow:0 18px 34px rgba(51,106,41,.28)}
  .om-dialog-scroll{box-sizing:border-box;max-height:calc(100vh - 44px);max-height:calc(100dvh - 44px);margin-right:12px;overflow-y:auto;overflow-x:hidden;scrollbar-gutter:stable;scrollbar-width:thin;scrollbar-color:#80B155 #F9FBE7;padding:26px}
  .om-dialog-scroll::-webkit-scrollbar{width:9px}
  .om-dialog-scroll::-webkit-scrollbar-track{margin-block:12px;background:transparent}
  .om-dialog-scroll::-webkit-scrollbar-thumb{border:2px solid #F9FBE7;border-radius:999px;background:#80B155}
  .om-dialog-scroll::-webkit-scrollbar-thumb:hover{background:#498428}
  .om-dialog h2{margin:0 0 12px;font-family:'Fredoka',sans-serif;font-size:1.5rem}
  .om-menu{display:flex;gap:14px;align-items:center;margin-bottom:16px;background:#C1D95C;border-radius:16px;padding:10px}
  .om-menu img{width:72px;height:72px;object-fit:cover;border-radius:12px;display:none;background:#DCDCDC}
  .om-menu-name{font-weight:700;margin:0}
  .om-menu-price{margin:0;font-size:.9rem;font-weight:600}
  .om-field{margin-bottom:14px}
  .om-field label.om-label{display:block;font-size:.85rem;font-weight:700;margin-bottom:4px}
  .om-field input[type=text],.om-field input[type=tel],.om-field input[type=date],.om-field input[type=number],.om-field textarea{width:100%;box-sizing:border-box;padding:9px 14px;border:2px solid #498428;border-radius:14px;background:#fff;font:inherit;color:#336A29}
  .om-field input:focus,.om-field textarea:focus{outline:2px solid #336A29;outline-offset:1px}
  .om-qty{display:flex;align-items:center;gap:8px}
  .om-qty button{width:38px;height:38px;border:2px solid #498428;background:#fff;color:#336A29;border-radius:999px;font-size:1.1rem;font-weight:700;cursor:pointer}
  .om-qty input{width:70px!important;text-align:center}
  .om-slots{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  .om-slot{position:relative;border:2px solid #498428;background:#fff;border-radius:14px;padding:8px 12px;font-size:.88rem;font-weight:600;cursor:pointer;display:flex;flex-direction:column}
  .om-slot small{font-weight:500;opacity:.8}
  .om-slot input{position:absolute;opacity:0}
  .om-slot:has(input:checked){background:#498428;color:#F9FBE7}
  .om-slot:has(input:focus-visible){outline:2px solid #336A29;outline-offset:2px}
  .om-slot.is-full{opacity:.45;cursor:not-allowed}
  .om-hint{font-size:.85rem;opacity:.85}
  .om-error{color:#b91c1c;font-size:.82rem;margin-top:4px;font-weight:600}
  .om-total{display:flex;justify-content:space-between;font-weight:700;font-size:1.05rem;padding:12px 0;border-top:2px solid rgba(51,106,41,.2);margin-top:6px}
  .om-actions{display:flex;gap:8px;justify-content:flex-end}
  .om-btn{padding:10px 20px;border-radius:999px;border:2px solid #498428;background:#fff;color:#336A29;font:inherit;font-weight:700;cursor:pointer}
  .om-btn.primary{background:#498428;color:#F9FBE7}
  .om-btn.primary:hover{background:#336A29}
</style>

<div class="om-backdrop" id="orderModal" role="dialog" aria-modal="true" aria-labelledby="omTitle">
  <form class="om-dialog" method="POST" action="{{ route('orders.store') }}">
    <div class="om-dialog-scroll">
      @csrf
      <input type="hidden" name="menu_id" id="omMenuId" value="{{ old('menu_id') }}">

      <h2 id="omTitle">Pesan Menu</h2>
      <div class="om-menu">
        <img id="omMenuImg" alt="">
        <div>
          <p class="om-menu-name" id="omMenuName"></p>
          <p class="om-menu-price" id="omMenuPrice"></p>
        </div>
      </div>

      <div class="om-field">
        <label class="om-label" for="omQty">Jumlah</label>
        <div class="om-qty">
          <button type="button" id="omMinus" aria-label="Kurangi">−</button>
          <input type="number" name="quantity" id="omQty" min="1" max="20" value="{{ old('quantity', 1) }}">
          <button type="button" id="omPlus" aria-label="Tambah">+</button>
        </div>
        @error('quantity')<div class="om-error">{{ $message }}</div>@enderror
      </div>

      <div class="om-field">
        <label class="om-label" for="omPhone">Nomor telepon</label>
        <input type="tel" name="phone" id="omPhone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
        @error('phone')<div class="om-error">{{ $message }}</div>@enderror
      </div>

      <div class="om-field">
        <label class="om-label" for="omAddress">Alamat lengkap</label>
        <textarea name="address" id="omAddress" rows="3" placeholder="Jalan, nomor, kecamatan, kota">{{ old('address') }}</textarea>
        @error('address')<div class="om-error">{{ $message }}</div>@enderror
      </div>

      <div class="om-field">
        <label class="om-label" for="omDate">Tanggal pengiriman</label>
        <input type="date" name="delivery_date" id="omDate" value="{{ old('delivery_date') }}"
               min="{{ now()->toDateString() }}" max="{{ now()->addDays(config('booking.max_days_ahead'))->toDateString() }}">
        @error('delivery_date')<div class="om-error">{{ $message }}</div>@enderror
      </div>

      <div class="om-field">
        <label class="om-label">Jam pengiriman</label>
        <div class="om-slots" id="omSlots"><span class="om-hint">Pilih tanggal untuk melihat jam yang tersedia.</span></div>
        @error('time_slot')<div class="om-error">{{ $message }}</div>@enderror
      </div>

      <div class="om-total"><span>Total</span><span id="omTotal">Rp 0</span></div>

      <div class="om-actions">
        <button type="button" class="om-btn" id="omCancel">Batal</button>
        <button type="submit" class="om-btn primary">Lanjut ke pembayaran</button>
      </div>
    </div>
  </form>
</div>

<script>
(() => {
  const modal = document.getElementById('orderModal');
  const qty = document.getElementById('omQty');
  const dateInput = document.getElementById('omDate');
  const slotsBox = document.getElementById('omSlots');
  const oldSlot = @json(old('time_slot'));
  let unitPrice = 0;

  const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
  const updateTotal = () => {
    const q = Math.min(Math.max(parseInt(qty.value) || 1, 1), 20);
    document.getElementById('omTotal').textContent = rupiah(unitPrice * q);
  };

  const open = (b) => {
    document.getElementById('omMenuId').value = b.menuId;
    document.getElementById('omMenuName').textContent = b.menuName;
    document.getElementById('omMenuPrice').textContent = rupiah(parseFloat(b.menuPrice) || 0);
    const img = document.getElementById('omMenuImg');
    img.style.display = b.menuImage ? 'block' : 'none';
    img.src = b.menuImage || '';
    img.alt = b.menuName;
    unitPrice = parseFloat(b.menuPrice) || 0;
    updateTotal();
    modal.classList.add('is-open');
    if (dateInput.value) loadSlots();
  };
  const close = () => modal.classList.remove('is-open');

  async function loadSlots() {
    slotsBox.innerHTML = '<span class="om-hint">Memuat jam…</span>';
    try {
      const res = await fetch(`{{ route('orders.slots') }}?date=${dateInput.value}`, {headers: {Accept: 'application/json'}});
      if (!res.ok) throw new Error();
      const slots = await res.json();
      slotsBox.innerHTML = '';
      slots.forEach(s => {
        const full = s.remaining === 0;
        const availability = s.started ? 'Sudah Terlewat' : (full ? 'Penuh' : 'Sisa ' + s.remaining);
        const label = document.createElement('label');
        label.className = 'om-slot' + (full ? ' is-full' : '');
        label.innerHTML = `<input type="radio" name="time_slot" value="${s.slot}" ${full ? 'disabled' : ''} ${s.slot === oldSlot ? 'checked' : ''}>
          <span>${s.slot}</span><small>${availability}</small>`;
        slotsBox.appendChild(label);
      });
    } catch {
      slotsBox.innerHTML = '<span class="om-error">Jam gagal dimuat. Pilih ulang tanggal.</span>';
    }
  }

  document.querySelectorAll('[data-order-open], .btn-select-menu').forEach(btn =>
    btn.addEventListener('click', () => open(btn.dataset)));
  document.getElementById('omCancel').addEventListener('click', close);
  modal.addEventListener('click', e => { if (e.target === modal) close(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  document.getElementById('omMinus').addEventListener('click', () => { qty.value = Math.max(1, (parseInt(qty.value) || 1) - 1); updateTotal(); });
  document.getElementById('omPlus').addEventListener('click', () => { qty.value = Math.min(20, (parseInt(qty.value) || 1) + 1); updateTotal(); });
  qty.addEventListener('input', updateTotal);
  dateInput.addEventListener('change', loadSlots);

  // Buka kembali modal jika validasi server gagal
  @if ($errors->any() && old('menu_id'))
    @php($m = \App\Models\Menu::find(old('menu_id')))
    @if ($m)
      open({menuId: {{ $m->id_menu }}, menuName: @json($m->nama_menu), menuPrice: {{ $m->harga }}, menuImage: @json(\App\Support\MenuImage::url($m))});
    @endif
  @endif
})();
</script>
