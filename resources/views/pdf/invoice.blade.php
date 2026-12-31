@extends('pdf.layout')

@section('title', 'Invoice ' . $order->invoice_number)
@section('doc_title', 'INVOICE PESANAN')
@section('doc_subtitle', $order->invoice_number)
@section('footer_right', $order->invoice_number)

@section('content')
    @php
        $addr = is_array($order->shipping_address_snapshot) ? $order->shipping_address_snapshot : [];
        $statusVal = $order->status instanceof \BackedEnum ? $order->status->value : $order->status;
    @endphp

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 9px;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding-right: 12px;">
                <div class="section-title">Penjual / Toko UMKM</div>
                <strong>{{ $order->store?->name }}</strong><br>
                {{ $order->store?->address }}<br>
                {{ $order->store?->city?->name ?? $order->store?->city_name }}
            </td>
            <td style="width: 50%; vertical-align: top; padding-left: 12px;">
                <div class="section-title">Penerima / Pembeli</div>
                <strong>{{ $addr['recipient_name'] ?? $order->buyer?->name }}</strong> ({{ $addr['phone'] ?? $order->buyer?->phone ?? '-' }})<br>
                {{ $addr['address_line'] ?? '-' }}<br>
                {{ $addr['district'] ?? '' }} {{ $addr['city_name'] ?? '' }} {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
            </td>
        </tr>
    </table>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 9px; background: #f9fafb; border: 1px solid #e5e7eb;">
        <tr>
            <td style="padding: 6px 8px;"><strong>Tanggal Order:</strong> {{ $order->created_at?->format('d M Y H:i') }}</td>
            <td style="padding: 6px 8px;"><strong>Kurir:</strong> {{ $order->courier_name }}</td>
            <td style="padding: 6px 8px;"><strong>No. Resi:</strong> {{ $order->tracking_number ?? '-' }}</td>
            <td style="padding: 6px 8px;" class="text-right"><span class="badge">{{ str_replace('_', ' ', $statusVal) }}</span></td>
        </tr>
    </table>

    <div class="section-title">Rincian Produk</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        @if ($item->variant_name)
                            <br><span style="color: #6b7280; font-size: 8px;">Varian: {{ $item->variant_name }}</span>
                        @endif
                    </td>
                    <td>{{ $item->sku }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->sell_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table style="width: 260px; margin-left: auto; margin-top: 12px; border-collapse: collapse; font-size: 9.5px;">
        <tr>
            <td style="padding: 4px 6px; color: #4b5563;">Subtotal Produk</td>
            <td class="text-right" style="padding: 4px 6px;">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="padding: 4px 6px; color: #4b5563;">Ongkos Kirim</td>
            <td class="text-right" style="padding: 4px 6px;">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="padding: 4px 6px; color: #4b5563;">Diskon Voucher</td>
            <td class="text-right" style="padding: 4px 6px;">- Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</td>
        </tr>
        <tr style="border-top: 2px solid #059669; font-weight: bold; font-size: 11px;">
            <td style="padding: 6px;">TOTAL BAYAR</td>
            <td class="text-right" style="padding: 6px; color: #059669;">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
        </tr>
    </table>
@endsection
