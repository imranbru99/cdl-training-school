@extends('layouts.app')

@section('title', 'Roadcrest CDL Academy')
@section('meta_description', 'Class A training for North Texas — permit prep, range skills, and supervised road hours with ERP-tracked behind-the-wheel logs from yard day one to road test.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Roadcrest<br>CDL Academy</h1>
        <p>Class A training for North Texas — permit prep, range skills, and supervised road hours with ERP-tracked behind-the-wheel logs from yard day one to road test.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start permit prep</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View CDL programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Roadcrest delivers CDL permit prep, Class A range skills, supervised road hours, DOT physical coordination, job placement coaching, and refresher road days across North Texas.</p>
        <div class="grid-3">
            @foreach([
                ['permit-prep','Permit Prep','Knowledge readiness before range.','https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1600&q=80'],
                ['range-skills','Range Skills','Backing and coupling checklists.','https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=1600&q=80'],
                ['road-hours','Road Hours','BTW logs with tractor assignments.','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why DFW fleets recruit Roadcrest grads</h2>
        <p class="lede">A CDL school that treats range checklists, road hours, and ELD habits as one training record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Permit-first clarity</h3>
                <p>Knowledge prep before range time so seats are not wasted.</p>
            </div>
            <div class="panel">
                <h3>Yard skills logged</h3>
                <p>Backing and coupling checklists travel with the trainee.</p>
            </div>
            <div class="panel">
                <h3>ERP-run road hours</h3>
                <p>Truck assignments, invoices, and test dates stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Roadcrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>112</strong> Active trainees</div>
                    <div class="metric"><strong>$295k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Tractors</div>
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
