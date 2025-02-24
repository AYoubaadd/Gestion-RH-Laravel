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
                <a class="nav-link active" href="/home">
                    <h6><i class="bi bi-house ico"></i> Home</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/services">
                    <h6><i class="bi bi-building ico" ></i> Départements et services</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/employees/create">
                    <h6> <i class="bi bi-person-add ico"></i> Ajouter Employés</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/employees">
                    <h6><i class="bi bi-people ico"></i> Liste des Employés</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/demandes">
                    <h6><i class="bi bi-envelope ico"></i>Les Demandes</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/missions">
                    <h6> <i class="bi bi-ticket ico"></i> Les Missions</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/prime">
                    <h6> <i class="bi bi-wallet2 ico"></i> Les Primes</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/conges">
                    <h6> <i class="bi bi-calendar ico"></i>Les congés</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/leave">
                    <h6> <i class="bi bi-box-arrow-right ico"></i>Les Démissions</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="#">
                    <h6> <i class="bi bi-bar-chart ico"></i> Dashboard</h6>
                </a>
            </li>
            <li class="nav-item my-2">
                <a class="nav-link" href="/EntrepriseProfile">
                    <h6> <i class="bi bi-person ico"></i> Profile</h6>
                </a>
            </li>

            
            <li class="nav-item my-2">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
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