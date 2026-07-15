<!-- Features Section Component -->
@if(!empty($features) && count($features) > 0)
<section class="belzzo-service-section">
    <div class="container-fluid">
        <div class="belzzo-service-grid">
            @foreach($features as $feature)
            <div class="belzzo-service-item">
                @if($feature->image)
                    <img src="{{ asset('resources/assets/upload/features/' . $feature->image) }}" 
                         alt="{{ $feature->title }}" 
                         style="width: 32px; height: 32px; object-fit: cover; margin-bottom: 15px;">
                @endif
                <h3 class="belzzo-service-title">{{ $feature->title }}</h3>
                <p class="belzzo-service-text">{{ $feature->description_line_1 }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.belzzo-service-section {
    padding: 60px 0;
    background: #FDFEFF;
}

.belzzo-service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

.belzzo-service-item {
    text-align: center;
    padding: 20px;
}

.belzzo-service-item img {
    display: block;
    margin: 0 auto 15px;
}

.belzzo-service-title {
    font-size: 18px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 10px;
}

.belzzo-service-text {
    font-size: 14px;
    color: #666;
    line-height: 1.5;
}

 @media (max-width: 992px) {
    .belzzo-service-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
} 

/* @media (max-width: 576px) {
    .belzzo-service-section {
        padding: 40px 0;
    }
    
    .belzzo-service-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
} */
</style>
@endif
