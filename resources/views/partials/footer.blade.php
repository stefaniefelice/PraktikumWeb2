<footer class="pink-footer">
    <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between" style="gap: 0.75rem;">
        <p class="mb-0">&copy; {{ date('Y') }} <strong>Stefanie Felice</strong>. All rights reserved.</p>
        <div class="d-flex align-items-center" style="gap: 1.25rem;">
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('portfolio.index') }}">Portfolio</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
    </div>
</footer>
