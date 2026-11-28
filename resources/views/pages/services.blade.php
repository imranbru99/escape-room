@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lockwick offers themed rooms, private buys, team-building packages, gift vouchers, game-master hours, and prop reset kits across Portland\'s eastside.</p>
        <div class="grid-3">
            @foreach([
                ['room-booking','Room Booking','https://images.unsplash.com/photo-1605806616949-1e87b487fc2f?auto=format&fit=crop&w=1600&q=80'],
                ['private-buyout','Private Buyout','https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1600&q=80'],
                ['team-building-package','Team Building Package','https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80'],
                ['gift-voucher','Gift Voucher','https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=1600&q=80'],
                ['game-master-hour','Game Master Hour','https://images.unsplash.com/photo-1456513087800-3d6a7d0a9d0a?auto=format&fit=crop&w=1600&q=80'],
                ['prop-reset-kit','Prop Reset Kit','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
