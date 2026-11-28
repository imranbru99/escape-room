@extends('layouts.app')

@section('title', 'Lockwick Escape')
@section('meta_description', 'Portland escape rooms with timed bookings, private buys, and reset checklists — every slot, prop kit, and team invoice on one ERP board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lockwick<br>Escape</h1>
        <p>Portland escape rooms with timed bookings, private buys, and reset checklists — every slot, prop kit, and team invoice on one ERP board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a room</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View escape experiences</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lockwick offers themed rooms, private buys, team-building packages, gift vouchers, game-master hours, and prop reset kits across Portland\'s eastside.</p>
        <div class="grid-3">
            @foreach([
                ['room-booking','Room Booking','Timed themes with reset buffers.','https://images.unsplash.com/photo-1605806616949-1e87b487fc2f?auto=format&fit=crop&w=1600&q=80'],
                ['private-buyout','Private Buyout','Whole-room holds for special nights.','https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=1600&q=80'],
                ['team-building-package','Team Building Package','Corporate debriefs included.','https://images.unsplash.com/photo-1560421683-6856ea585c78?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland teams pick Lockwick</h2>
        <p class="lede">An escape company that treats resets, hints, and private buys as one system — not a whiteboard in the lobby.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Resets that finish on time</h3>
                <p>Checklists keep the next team from waiting.</p>
            </div>
            <div class="panel">
                <h3>Hints without spoilers</h3>
                <p>Game-master notes stay on the booking.</p>
            </div>
            <div class="panel">
                <h3>ERP for corporate buys</h3>
                <p>Deposits, NDAs, and invoices share one job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lockwick ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Slots today</div>
                    <div class="metric"><strong>$22k</strong> Week revenue</div>
                    <div class="metric"><strong>4</strong> Private buys</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
