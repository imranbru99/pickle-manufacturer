@extends('layouts.app')

@section('title', 'Brinecroft Foods')
@section('meta_description', 'Crisp dill spears, fermented kraut jars, and private-label packs for Michigan delis — brine lots, jar counts, and wholesale routes tracked from kettle to dock.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brinecroft<br>Foods</h1>
        <p>Crisp dill spears, fermented kraut jars, and private-label packs for Michigan delis — brine lots, jar counts, and wholesale routes tracked from kettle to dock.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View pickle products</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brinecroft manufactures dill spears, bread-and-butter chips, fermented kraut, private-label packs, wholesale case sales, and tasting kits across Mid-Michigan.</p>
        <div class="grid-3">
            @foreach([
                ['dill-spears','Dill Spears','Garlic-dill cases for deli coolers.','https://images.unsplash.com/photo-1600628421055-4d30de868b8f?auto=format&fit=crop&w=1600&q=80'],
                ['fermented-kraut','Fermented Kraut','Lot-coded jars with culture notes.','https://images.unsplash.com/photo-1589927986089-35812388d1f4?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Route-ready packing for markets.','https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Mid-Michigan stocks Brinecroft</h2>
        <p class="lede">A Lansing maker that treats brine chemistry, jar seals, and delivery windows as seriously as flavor.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lot-coded jars</h3>
                <p>Every brine batch carries a lot code so retailers can trace flavor and seal date.</p>
            </div>
            <div class="panel">
                <h3>Route-ready packs</h3>
                <p>Cases staged for deli, market, and private-label drop days.</p>
            </div>
            <div class="panel">
                <h3>ERP-run kitchen</h3>
                <p>Recipes, inventory, and invoices stay visible for production and sales.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brinecroft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open lots</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>9.4k</strong> Jars packed</div>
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
