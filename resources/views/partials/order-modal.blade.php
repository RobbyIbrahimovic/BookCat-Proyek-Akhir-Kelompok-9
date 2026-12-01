{{--
  Modal Pemesanan. Pasang sekali di halaman yang punya tombol pesan:
      @include('partials.order-modal')
  Tombol pemicu:
      <button type="button" data-order-open
              data-menu-id="{{ $menu->id_menu }}"
              data-menu-name="{{ $menu->nama_menu }}"
              data-menu-price="{{ $menu->harga }}">Pesan</button>
--}}
<style>
  .om-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:16px;z-index:1050}
  .om-backdrop.is-open{display:flex}
  .om-dialog{background:#fff;color:#1f2a44;width:100%;max-width:480px;max-height:92vh;overflow:auto;border-radius:12px;padding:24px;font-family:system-ui,sans-serif}
  .om-dialog h2{margin:0 0 4px;font-size:1.25rem}
  .om-sub{margin:0 0 16px;color:#5b6577;font-size:.9rem}
  .om-field{margin-bottom:14px}
  .om-field label{display:block;font-size:.85rem;font-weight:600;margin-bottom:4px}
  .om-field input,.om-field textarea{width:100%;box-sizing:border-box;padding:9px 10px;border:1px solid #c5ccd8;border-radius:8px;font:inherit}
  .om-field input:focus,.om-field textarea:focus,.om-slot:focus-within{outline:2px solid #0f766e;outline-offset:1px}
  .om-qty{display:flex;align-items:center;gap:8px}
  .om-qty button{width:36px;height:36px;border:1px solid #c5ccd8;background:#fff;border-radius:8px;font-size:1.1rem;cursor:pointer}
  .om-qty input{width:64px;text-align:center}
  .om-slots{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  .om-slot{border:1px solid #c5ccd8;border-radius:8px;padding:8px 10px;font-size:.88rem;cursor:pointer;display:flex;flex-direction:column}
  .om-slot small{color:#5b6577}
  .om-slot input{position:absolute;opacity:0}
  .om-slot:has(input:checked){border-color:#0f766e;background:#ecfdf5}
  .om-slot.is-full{opacity:.45;cursor:not-allowed}
  .om-error{color:#b91c1c;font-size:.82rem;margin-top:4px}
  .om-total{display:flex;justify-content:space-between;font-weight:700;padding:12px 0;border-top:1px solid #e3e7ee;margin-top:6px}
  .om-actions{display:flex;gap:8px;justify-content:flex-end}
  .om-btn{padding:10px 16px;border-radius:8px;border:1px solid #c5ccd8;background:#fff;font:inherit;cursor:pointer}
  .om-btn.primary{background:#0f766e;border-color:#0f766e;color:#fff;font-weight:600}
  @media (prefers-reduced-motion:no-preference){.om-dialog{animation:om-in .15s ease-out}@keyframes om-in{from{transform:translateY(8px);opacity:0}}}
</style>

<div class="om-backdrop" id="orderModal" role="dialog" aria-modal="true" aria-labelledby="omTitle">
  <form class="om-dialog" method="POST" action="{{ route('orders.store') }}">
    @csrf
    <input type="hidden" name="menu_id" id="omMenuId" value="{{ old('menu_id') }}">

    <h2 id="omTitle">Pesan menu</h2>
    <p class="om-sub" id="omMenuInfo"></p>

    <div class="om-field">
      <label for="omQty">Jumlah</label>
      <div class="om-qty">
        <button type="button" id="omMinus" aria-label="Kurangi">−</button>
        <input type="number" name="quantity" id="omQty" min="1" max="20" value="{{ old('quantity', 1) }}">
        <button type="button" id="omPlus" aria-label="Tambah">+</button>
      </div>
      @error('quantity')<div class="om-error">{{ $message }}</div>@enderror
    </div>

    <div class="om-field">
      <label for="omPhone">Nomor telepon</label>
      <input type="tel" name="phone" id="omPhone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
      @error('phone')<div class="om-error">{{ $message }}</div>@enderror
    </div>

    <div class="om-field">
      <label for="omAddress">Alamat lengkap</label>
      <textarea name="address" id="omAddress" rows="3" placeholder="Jalan, nomor, kecamatan, kota">{{ old('address') }}</textarea>
      @error('address')<div class="om-error">{{ $message }}</div>@enderror
    </div>

    <div class="om-field">
      <label for="omDate">Tanggal pemesanan</label>
      <input type="date" name="order_date" id="omDate" value="{{ old('order_date') }}"
             min="{{ now()->toDateString() }}" max="{{ now()->addDays(config('booking.max_days_ahead'))->toDateString() }}">
      @error('order_date')<div class="om-error">{{ $message }}</div>@enderror
    </div>

    <div class="om-field">
      <label>Time slot</label>
      <div class="om-slots" id="omSlots"><span class="om-sub">Pilih tanggal untuk melihat slot yang tersedia.</span></div>
      @error('time_slot')<div class="om-error">{{ $message }}</div>@enderror
    </div>

    <div class="om-total"><span>Total</span><span id="omTotal">Rp 0</span></div>

    <div class="om-actions">
      <button type="button" class="om-btn" id="omCancel">Batal</button>
      <button type="submit" class="om-btn primary">Lanjut ke pembayaran</button>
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
    document.getElementById('omMenuInfo').textContent = `${b.menuName} · ${rupiah(b.menuPrice)}`;
    unitPrice = parseFloat(b.menuPrice) || 0;
    updateTotal();
    modal.classList.add('is-open');
    if (dateInput.value) loadSlots();
  };
  const close = () => modal.classList.remove('is-open');

  async function loadSlots() {
    slotsBox.innerHTML = '<span class="om-sub">Memuat slot…</span>';
    try {
      const res = await fetch(`{{ route('orders.slots') }}?date=${dateInput.value}`, {headers: {Accept: 'application/json'}});
      if (!res.ok) throw new Error();
      const slots = await res.json();
      slotsBox.innerHTML = '';
      slots.forEach(s => {
        const full = s.remaining === 0;
        const label = document.createElement('label');
        label.className = 'om-slot' + (full ? ' is-full' : '');
        label.innerHTML = `<input type="radio" name="time_slot" value="${s.slot}" ${full ? 'disabled' : ''} ${s.slot === oldSlot ? 'checked' : ''}>
          <span>${s.slot}</span><small>${full ? 'Penuh' : 'Sisa ' + s.remaining}</small>`;
        slotsBox.appendChild(label);
      });
    } catch {
      slotsBox.innerHTML = '<span class="om-error">Slot gagal dimuat. Pilih ulang tanggal.</span>';
    }
  }

  document.querySelectorAll('[data-order-open]').forEach(btn =>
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
      open({menuId: {{ $m->id_menu }}, menuName: @json($m->nama_menu), menuPrice: {{ $m->harga }}});
    @endif
  @endif
})();
</script>
