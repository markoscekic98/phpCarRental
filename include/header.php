<header class="kola-header">
    <nav class="navbar" id="navBoja" role="navigation" aria-label="Main navigation">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="index.html" title="Kola home">
                    <img src="<?= htmlspecialchars(SITE_LOGO, ENT_QUOTES, 'UTF-8') ?>"
                         id="mkSwitch" width="120" height="40" alt="Kola car rental" />
                </a>
            </div>
            <button type="button" class="navbar-burger kola-glass-control" data-target="navbar" aria-label="Open menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="navbar-menu navBarAnchor" id="navbar">
                <div class="navbar-start">
                    <div class="navbar-item AboutHover">
                        <a href="products.php">Vehicles</a>
                    </div>
                    <div class="navbar-item has-dropdown is-hoverable AboutHover">
                        <a href="registration.php" class="navbar-link aPreventDefault">Contact</a>
                        <ul class="navbar-dropdown is-boxed">
                            <li class="navbar-item"><a href="registration.php">Form</a></li>
                            <li class="navbar-item"><a href="registration.php#a">Info</a></li>
                        </ul>
                    </div>
                    <div class="navbar-item AboutHover">
                        <a href="about.html">About Us</a>
                    </div>
                </div>
                <div class="navbar-end" id="loginRegisterButtons">
                    <div class="buttons ReLoButtons">
                        <a href="login.php">
                            <button type="button" class="button is-outlined" id="showUsersTable">Login</button>
                        </a>
                        <a href="registration.php">
                            <button type="button" class="button" id="showUsersTableRegister">Registration</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>