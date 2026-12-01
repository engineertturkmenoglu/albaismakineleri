@extends('layouts.storefront')

@section('title', 'Sipariş Tamamla')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900 mb-6">Sipariş Bilgileri</h1>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid lg:grid-cols-[1fr_360px] gap-8">
        @csrf
        <div class="space-y-6">
            {{-- İletişim --}}
            <div class="rounded-2xl border border-ink-200 bg-white p-6">
                <h2 class="font-bold text-ink-900 mb-4">İletişim Bilgileri</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">Ad Soyad *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                        @error('customer_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">Telefon *</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                        @error('customer_phone')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-ink-700 mb-1">E-posta *</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $user->email) }}" required class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                        @error('customer_email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Teslimat --}}
            <div class="rounded-2xl border border-ink-200 bg-white p-6">
                <h2 class="font-bold text-ink-900 mb-4">Teslimat Adresi</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-ink-700 mb-1">Adres *</label>
                        <textarea name="shipping_address" rows="3" required class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">İl *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                        @error('city')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">İlçe</label>
                        <input type="text" name="district" value="{{ old('district') }}" class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            {{-- Fatura (kurumsal) --}}
            <div class="rounded-2xl border border-ink-200 bg-white p-6" x-data="{ corp: {{ old('company') ? 'true' : 'false' }} }">
                <label class="flex items-center gap-2 font-bold text-ink-900 cursor-pointer">
                    <input type="checkbox" x-model="corp" class="rounded text-primary-600 focus:ring-primary-500">
                    Kurumsal Fatura İstiyorum
                </label>
                <div x-show="corp" x-collapse class="grid sm:grid-cols-2 gap-4 mt-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-ink-700 mb-1">Firma Ünvanı</label>
                        <input type="text" name="company" value="{{ old('company', $user->company) }}" class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">Vergi Dairesi</label>
                        <input type="text" name="tax_office" value="{{ old('tax_office') }}" class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 mb-1">Vergi No</label>
                        <input type="text" name="tax_number" value="{{ old('tax_number') }}" class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            {{-- Ödeme Yöntemi --}}
            <div class="rounded-2xl border border-ink-200 bg-white p-6" x-data="{ method: '{{ old('payment_method', 'bank_transfer') }}' }">
                <h2 class="font-bold text-ink-900 mb-4">Ödeme Yöntemi</h2>
                @error('payment_method')<p class="text-xs text-red-600 mb-2">{{ $message }}</p>@enderror
                <div class="space-y-3">
                    @foreach($paymentMethods as $key => $label)
                        <label class="flex items-start gap-3 rounded-xl border p-4 cursor-pointer transition"
                               :class="method === '{{ $key }}' ? 'border-primary-500 ring-1 ring-primary-500 bg-primary-50/50' : 'border-ink-200'">
                            <input type="radio" name="payment_method" value="{{ $key }}" x-model="method" class="mt-1 text-primary-600 focus:ring-primary-500">
                            <span class="flex-1">
                                <span class="flex items-center gap-2 font-semibold text-ink-900">
                                    @if($key === 'bank_transfer')
                                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/></svg>
                                    @else
                                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>
                                    @endif
                                    {{ $label }}
                                </span>
                                <span class="block text-sm text-ink-500 mt-0.5">
                                    @if($key === 'bank_transfer')
                                        Sipariş sonrası IBAN bilgilerimize havale/EFT yapabilirsiniz.
                                    @else
                                        Kredi/banka kartı ile güvenli online ödeme (iyzico).
                                    @endif
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-ink-200 bg-white p-6">
                <label class="block font-bold text-ink-900 mb-2">Sipariş Notu</label>
                <textarea name="note" rows="2" placeholder="Eklemek istedikleriniz..." class="w-full rounded-lg border-ink-300 focus:border-primary-500 focus:ring-primary-500">{{ old('note') }}</textarea>
            </div>
        </div>

        {{-- Özet --}}
        <div>
            <div class="rounded-2xl border border-ink-200 bg-white p-6 lg:sticky lg:top-40">
                <h2 class="font-bold text-ink-900 text-lg mb-4">Siparişiniz</h2>
                <div class="space-y-3 max-h-64 overflow-y-auto">
                    @foreach($items as $item)
                        <div class="flex items-center gap-3">
                            <span class="grid place-items-center w-8 h-8 rounded-md bg-ink-100 text-xs font-bold text-ink-600 shrink-0">{{ $item['qty'] }}×</span>
                            <span class="flex-1 text-sm text-ink-700 line-clamp-1">{{ $item['name'] }}</span>
                            <span class="text-sm font-semibold">{{ number_format($item['price'] * $item['qty'], 2, ',', '.') }} ₺</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t border-ink-200 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-ink-500">Ara Toplam</span><span class="font-medium">{{ number_format($subtotal, 2, ',', '.') }} ₺</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">KDV (%20)</span><span class="font-medium">{{ number_format($tax, 2, ',', '.') }} ₺</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Kargo</span><span class="font-medium text-green-600">Ücretsiz</span></div>
                </div>
                <div class="mt-4 pt-4 border-t border-ink-200 flex justify-between items-center">
                    <span class="font-bold text-ink-900">Toplam</span>
                    <span class="text-2xl font-extrabold text-ink-900">{{ number_format($total, 2, ',', '.') }} ₺</span>
                </div>
                <button type="submit" class="mt-5 w-full rounded-lg bg-primary-600 px-6 py-3.5 font-bold text-white hover:bg-primary-700 transition">Siparişi Onayla</button>
                <p class="mt-3 text-xs text-center text-ink-500">Ödeme, sipariş sonrası satış ekibimizce iletilecektir.</p>
            </div>
        </div>
    </form>
</div>
@endsection
