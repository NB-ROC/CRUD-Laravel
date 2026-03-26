<h1>menukaart</h1>
@foreach($menus as $item)
    <div class="menu-item">
        <h3>{{ $item->name }}</h3>
        <p>{{ $item->description }}</p>
        <strong>€ {{ number_format($item->price, 2, ',', '.') }}</strong>
    </div>
@endforeach

