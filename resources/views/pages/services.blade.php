@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brinecroft manufactures dill spears, bread-and-butter chips, fermented kraut, private-label packs, wholesale case sales, and tasting kits across Mid-Michigan.</p>
        <div class="grid-3">
            @foreach([
                ['dill-spears','Dill Spear Cases','https://images.unsplash.com/photo-1600628421055-4d30de868b8f?auto=format&fit=crop&w=1600&q=80'],
                ['bread-butter-chips','Bread & Butter Chips','https://images.unsplash.com/photo-1589927986089-35812388d1f4?auto=format&fit=crop&w=1600&q=80'],
                ['fermented-kraut','Fermented Kraut Jars','https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label Pack','https://images.unsplash.com/photo-1466637574441-749b8f19452f?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Case Sales','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-kit','Buyer Tasting Kit','https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80'],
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
