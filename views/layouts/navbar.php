<nav class="navbar navbar-expand-lg navbar-dark fixed-top glossy-navbar" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-code-square me-2"></i>
            <span class="brand-text">Dwi Hardiansyah</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] === 'home') ? 'active' : ''; ?>"
                       href="index.php">
                        <i class="bi bi-house-door me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'about') ? 'active' : ''; ?>"
                       href="index.php?page=about">
                        <i class="bi bi-person me-1"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'vision-mission') ? 'active' : ''; ?>"
                       href="index.php?page=vision-mission">
                        <i class="bi bi-bullseye me-1"></i> Vision & Mission
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'skills') ? 'active' : ''; ?>"
                       href="index.php?page=skills">
                        <i class="bi bi-tools me-1"></i> Skills
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'projects') ? 'active' : ''; ?>"
                       href="index.php?page=projects">
                        <i class="bi bi-briefcase me-1"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] === 'contact') ? 'active' : ''; ?>"
                       href="index.php?page=contact">
                        <i class="bi bi-envelope me-1"></i> Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main>
