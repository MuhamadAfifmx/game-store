@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-4 max-w-3xl">
    <div class="bg-gray-900 shadow-lg rounded-lg p-8 border border-gray-700">
        <h2 class="text-3xl font-bold mb-6 text-white">💳 Checkout Pembayaran</h2>

        @if(session('error'))
            <div class="bg-red-600/20 text-red-400 px-4 py-3 rounded mb-6 border border-red-500">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf

            <!-- Metode Pembayaran -->
            <div class="mb-6">
                <label for="payment_method" class="block text-sm font-semibold text-gray-200 mb-2">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method"
                    class="w-full bg-gray-800 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Pilih Metode --</option>
                    <option value="gopay" {{ old('payment_method') == 'gopay' ? 'selected' : '' }}>GoPay</option>
                    <option value="dana"  {{ old('payment_method') == 'dana'  ? 'selected' : '' }}>Dana</option>
                    <option value="ovo"   {{ old('payment_method') == 'ovo'   ? 'selected' : '' }}>OVO</option>
                </select>
                @error('payment_method')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nomor Pembayaran -->
            <div class="mb-6">
                <label for="payment_number" class="block text-sm font-semibold text-gray-200 mb-2">Nomor Pembayaran</label>
                <input type="text" id="payment_number" name="payment_number"
                    value="{{ old('payment_number', '085774407831') }}"
                    class="w-full bg-gray-800 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                    placeholder="0857xxxxxxxx">
                @error('payment_number')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ringkasan Cart -->
            <h3 class="text-xl font-semibold text-white mb-3 mt-8">🛒 Ringkasan Pesanan</h3>
            <div class="bg-gray-800 rounded-lg border border-gray-700 overflow-hidden">
                <ul>
                    @foreach($cartItems as $order)
                        <li class="px-4 py-3 flex justify-between border-b border-gray-700 text-gray-200">
                            <span>{{ $order->game->title }}</span>
                            <span class="font-semibold">Rp {{ number_format($order->game->price, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Tombol Submit -->
            <div class="mt-8">
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                    Konfirmasi Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
