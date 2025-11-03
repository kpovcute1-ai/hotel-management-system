<style>
    .preloader h4 {
        font-weight: bold;
        color: #fcfcfcff;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>
<div class="dash-nav dash-nav-dark">
    <div class="preloader d-flex flex-column justify-content-center align-items-center" style="height: 20vh;">
        <img class="rounded-circle" src="{{ asset('image/logo.png') }}" alt="image" height="100" width="100"
            style="object-fit: cover; border: 3px solid #ddd; box-shadow: 0 0 10px rgba(0,0,0,0.2);">

        <h4 class="mt-3">Kon Pov</h4> <!-- ឈ្មោះខាងក្រោម -->
    </div>

    <!-- <h4 class="" style="color: white;">Kon Pov</h4> -->
    <nav class="dash-nav-list">
        <a href="index.html" class="dash-nav-item">
            <i class="fas fa-home"></i> Dashboard </a>
        <div class="dash-nav-dropdown">
            <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                <i class="fas fa-list-alt"></i> Subject </a>
            <div class="dash-nav-dropdown-menu">
                <a href="{{route('subjects.index')}}" class="dash-nav-dropdown-item">List Subject</a>
            </div>
        </div>
        <div class="dash-nav-dropdown ">
            <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                <i class="fas fa-cube"></i> Components </a>
            <div class="dash-nav-dropdown-menu">
                <a href="cards.html" class="dash-nav-dropdown-item">Cards</a>
                <a href="forms.html" class="dash-nav-dropdown-item">Forms</a>
                <div class="dash-nav-dropdown ">
                    <a href="#" class="dash-nav-dropdown-item dash-nav-dropdown-toggle">Icons</a>
                    <div class="dash-nav-dropdown-menu">
                        <a href="icons.html" class="dash-nav-dropdown-item">Solid Icons</a>
                        <a href="icons.html#regular-icons" class="dash-nav-dropdown-item">Regular Icons</a>
                        <a href="icons.html#brand-icons" class="dash-nav-dropdown-item">Brand Icons</a>
                    </div>
                </div>
                <a href="stats.html" class="dash-nav-dropdown-item">Stats</a>
                <a href="tables.html" class="dash-nav-dropdown-item">Tables</a>
                <a href="typography.html" class="dash-nav-dropdown-item">Typography</a>
                <a href="userinterface.html" class="dash-nav-dropdown-item">User Interface</a>
            </div>
        </div>
        <div class="dash-nav-dropdown">
            <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                <i class="fas fa-file"></i> Layouts </a>
            <div class="dash-nav-dropdown-menu">
                <a href="blank.html" class="dash-nav-dropdown-item">Blank</a>
                <a href="content.html" class="dash-nav-dropdown-item">Content</a>
                <a href="login.html" class="dash-nav-dropdown-item">Log in</a>
                <a href="signup.html" class="dash-nav-dropdown-item">Sign up</a>
            </div>
        </div>
        <div class="dash-nav-dropdown">
            <a href="#!" class="dash-nav-item dash-nav-dropdown-toggle">
                <i class="fas fa-info"></i> About </a>
            <div class="dash-nav-dropdown-menu">
                <a href="#" target="_blank" class="dash-nav-dropdown-item">GitHub</a>
                <a href="#" target="_blank" class="dash-nav-dropdown-item">UseBootstrap</a>
                <a href="#" target="_blank" class="dash-nav-dropdown-item">Jassa</a>
            </div>
        </div>
    </nav>
</div>