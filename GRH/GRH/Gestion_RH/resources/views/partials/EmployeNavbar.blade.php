<style>


    
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    .container-fluid {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .row {
        flex: 1;
        display: flex;
    }
    .sidebar-sticky {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
        
    }
    .main-content {
        flex: 1;
        padding: 20px;
        margin-top: -60%;
        margin-left: 25%;
    }
    i {
        font-size: 20px;
       
    }
    .nav-link {
        color: black;
    }
    .nav-link:hover {
        color: #0000ff; 
    }
    
    .footer {
        background-color: #f8f9fa;
        padding: 10px 0;
        width: 100%;
        text-align: center;
       
    }
    .nav{
        padding: 40px 20px;
        margin-top:4px;
    }
    .ico{
        margin-right: 10px;
        font-size: 25px;
    }
    
    </style>
    
    
    
    <nav class="col-md-3 d-none d-md-block bg-light sidebar">
        <div class="sidebar-sticky">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="/employeside/Home">
                        <h6><i class="bi bi-house ico"></i> Home</h6>
                    </a>
                </li>
               
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/Profile">
                        <h6> <i class="bi bi-person ico"></i> Profile</h6>
                    </a>
                </li>
               
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/demande">
                        <h6><i class="bi bi-envelope ico"></i>Ajouter Demandes</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/Mission">
                        <h6> <i class="bi bi-ticket ico"></i>Voir Les Missions</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/Prime">
                        <h6> <i class="bi bi-wallet2 ico"></i>Voir Les Primes</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="{{route('congee.index')}}">
                        <h6> <i class="bi bi-calendar ico"></i>Demander congé</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/Leave">
                        <h6> <i class="bi bi-box-arrow-right ico"></i>Demander Démission</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="#">
                        <h6> <i class="bi bi-bar-chart ico"></i> Dashboard</h6>
                    </a>
                </li>
               
                <li class="nav-item my-2">
                    <a class="nav-link" href="/employeside/Fiche">
                        <h6><i class="bi bi-receipt ico"> </i>  Fiche de paie</h6>
                    </a>
                </li>
                <li class="nav-item my-2">
                    <a class="nav-link" href="{{route('Changer_mots_passe.index')}}">
                        <h6> <i class="bi bi-pass ico"></i> Changer le mots de passe</h6>
                    </a>
                </li>
                
                
                <li class="nav-item my-2">
                    <form id="logout-form" action="/employeside/logout" method="POST" class="d-inline">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="nav-link btn btn-link"><h6><i class="bi bi-box-arrow-left ico"></i> Déconnexion</h6></button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    
            <footer class="footer">
                <div class="container">
                    <span class="text-muted">&copy; 2024 Ayoub Addichane. Tous droits réservés.</span>
                </div>
            </footer>