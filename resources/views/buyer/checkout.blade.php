@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-8 bg-white shadow-xl rounded-xl mt-28">

    <h1 class="text-3xl font-bold mb-6 text-green-700">🛒 Checkout Produk</h1>

    <form action="{{ route('buyer.checkout.process', $product->id) }}" 
      method="POST" 
      enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 gap-5">

            <div>
                <label class="font-semibold">Nama Penerima</label>
                <input type="text" name="shipping_name"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                    required>
            </div>

            <div>
                <label class="font-semibold">No HP</label>
                <input type="text" name="shipping_phone"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                    required>
            </div>

            <div>
                <label class="font-semibold">Alamat Lengkap</label>
                <textarea name="shipping_address"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                    required></textarea>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="font-semibold">Kota</label>
                    <input type="text" name="shipping_city"
                        class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                        required>
                </div>

                <div>
                    <label class="font-semibold">Provinsi</label>
                    <input type="text" name="shipping_province"
                        class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                        required>
                </div>

                <div>
                    <label class="font-semibold">Kode Pos</label>
                    <input type="text" name="shipping_postal_code"
                        class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200"
                        required>
                </div>
            </div>

        </div>
        <div class="mt-6">
    <label class="font-semibold block mb-2">Metode Pembayaran</label>

    <label class="flex items-center gap-2">
        <input type="radio" name="payment_method" value="cod" checked>
        <span>COD (Bayar di Tempat)</span>
    </label>

    <label class="flex items-center gap-2 mt-2">
        <input type="radio" name="payment_method" value="transfer">
        <span>Transfer Bank</span>
    </label>

    <div class="mt-4 hidden" id="transfer-proof">
    <label class="font-semibold block mb-2">Upload Bukti Transfer</label>
    <input type="file" name="payment_proof"
        class="w-full border rounded-lg p-3">
</div>

</div>


        <button class="mt-6 bg-green-600 text-white px-6 py-3 rounded-lg shadow hover:bg-green-700 transition">
            Buat Pesanan
        </button>

        <script>
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function () {
        const proof = document.getElementById('transfer-proof');
        proof.classList.toggle('hidden', this.value !== 'transfer');
    });
});
       </script>

    </form>

</div>
@endsection
