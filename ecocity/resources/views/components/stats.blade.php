<h2>EcoCity в цифрах</h2>
<section class="stats row">
    @foreach(App\Catalog::stats() as $label => $count)
        <div><strong>{{ $count }}</strong>{{ $label }}</div>
    @endforeach
</section>
