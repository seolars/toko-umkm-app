@extends('pdf.layout')

@section('title', 'Label Pengiriman ' . $order->invoice_number)
@section('doc_title', 'LABEL PENGIRIMAN')
@section('doc_subtitle', $order->courier_name)
@section('footer_right', 'Packing Slip • ' . $order->invoice_number)

@section('content')
    @php
        $addr = is_array($order->shipping_address_snapshot) ? $order->shipping_address_snapshot : [];
        $totalWeight = (int) $order->items->sum(fn ($i) => (int) $i->weight_grams * (int) $i->qty);
    @endphp

    <div style="border: 2px dashed #059669; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
        <table style="width: 100%; border-collapse: collapse; font-size: 9.5px;">
            <tr>
                <td style="padding: 4px 0;"><strong>No. Invoice:</strong> {{ $order->invoice_number }}</td>
                <td class="text-right" style="padding: 4px 0;"><strong>Berat:</strong> {{ number_format($totalWeight, 0, ',', '.') }} gr</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 4px 0; font-size: 11px;">
                    <strong>No. Resi:</strong> {{ $order->tracking_number ?? 'BELUM DIINPUT' }}
                </td>
            </tr>
        </table>

        <table style="width: 100%; border-collapse: collapse; margin-top: 8px; border-top: 1px solid #d1d5db; padding-top: 8px; font-size: 9.5px;">
            <tr>
                <td style="width: 50%; vertical-align: top; padding: 8px 8px 0 0;">
                    <div style="font-size: 8px; color: #6b7280; text-transform: uppercase;">Penerima</div>
                    <strong style="font-size: 11px;">{{ $addr['recipient_name'] ?? $order->buyer?->name }}</strong><br>
                    {{ $addr['phone'] ?? $order->buyer?->phone ?? '-' }}<br>
                    {{ $addr['address_line'] ?? '-' }}<br>
                    {{ $addr['district'] ?? '' }} {{ $addr['city_name'] ?? '' }}<br>
                    {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
                </td>
                <td style="width: 50%; vertical-align: top; padding: 8px 0 0 8px; border-left: 1px solid #e5e7eb;">
                    <div style="font-size: 8px; color: #6b7280; text-transform: uppercase;">Pengirim</div>
                    <strong style="font-size: 11px;">{{ $order->store?->name }}</strong><br>
                    {{ $order->store?->address }}<br>
                    {{ $order->store?->city?->name ?? $order->store?->city_name }}
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Daftar Isi Paket</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th class="text-center">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product_name }}
                        @if ($item->variant_name)
                            ({{ $item->variant_name }})
                        @endif
                    </td>
                    <td>{{ $item->sku }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($order->buyer_note)
        <div style="margin-top: 10px; font-size: 9px; background: #fef3c7; border: 1px solid #fde68a; padding: 6px 8px; border-radius: 4px;">
            <strong>Catatan Pembeli:</strong> {{ $order->buyer_note }}
        </div>
    @endif
@endsection
