@extends('layouts.app')

@section('title', 'Alignora Orthodontics')
@section('meta_description', 'Clear aligners, braces, and retention plans for Charlotte families — consults, progress photos, and payment schedules live on one ERP chart.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Alignora<br>Orthodontics</h1>
        <p>Clear aligners, braces, and retention plans for Charlotte families — consults, progress photos, and payment schedules live on one ERP chart.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an ortho consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View orthodontic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Alignora provides orthodontic consults, clear aligner therapy, traditional braces, retention programs, habit appliances, and emergency wire visits across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['orthodontic-consult','Orthodontic Consult','Goal mapping with aligner vs braces trade-offs.','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
                ['clear-aligner-therapy','Clear Aligner Therapy','Digital plans with compliance check-ins.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['retention-program','Retention Program','Wear schedules that start when treatment ends.','https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Alignora</h2>
        <p class="lede">Orthodontics that explains trade-offs clearly — aligners vs braces, retention discipline, and honest timelines.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Consult-first plans</h3>
                <p>We map goals and compliance before promising tray counts.</p>
            </div>
            <div class="panel">
                <h3>Progress photo cadence</h3>
                <p>Visit photos stay on the chart so adjustments are evidence-based.</p>
            </div>
            <div class="panel">
                <h3>ERP-run payments</h3>
                <p>Treatment plans, appointments, and invoices sync for front desk and patients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Alignora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Active cases</div>
                    <div class="metric"><strong>$312k</strong> Pipeline</div>
                    <div class="metric"><strong>140</strong> Retainer kits</div>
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
