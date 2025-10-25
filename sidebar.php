<!-- sidebar.php -->
<div class="d-flex flex-column flex-shrink-0 p-3 bg-light" style="width: 280px;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-dark text-decoration-none">
        <i class="fas fa-plane-departure me-2"></i>
        <span class="fs-4">TAMS</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link" aria-current="page">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="packages.php" class="nav-link link-dark">
                <i class="fas fa-box-open me-2"></i>
                Packages
            </a>
        </li>
        <li>
            <a href="groups.php" class="nav-link link-dark">
                <i class="fas fa-users me-2"></i>
                Groups
            </a>
        </li>
        <li>
            <a href="pilgrims.php" class="nav-link link-dark">
                <i class="fas fa-user-plus me-2"></i>
                Pilgrim/Booking
            </a>
        </li>
        <li>
            <a href="finance.php" class="nav-link link-dark">
                <i class="fas fa-dollar-sign me-2"></i>
                Finance
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle" id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong>Admin</strong>
        </a>
        <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser2">
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
        </ul>
    </div>
</div>