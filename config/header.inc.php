<?php
$foto = $_SESSION['perfil_foto'] ?? '../imagens/admin_saitama.jpg';
?>
<nav class="blue darken-3">
    <div class="nav-wrapper container">
        <a href="home.php" class="brand-logo">ACADEMIA MONSTRO</a>
        <a href="#" data-target="mobile-nav" class="sidenav-trigger"><i class="material-icons">menu</i></a>
        <ul class="right hide-on-med-and-down">
            <li> 
                <a href="alunos.php"><i class="material-icons left">people</i>Alunos</a>
            </li>
            <li> 
                <a href="modalidades.php"><i class="material-icons left">fitness_center</i>Modalidades</a>
            </li>
            <li> 
                <a href="logs.php"><i class="material-icons left">history</i>Logs</a>
            </li>
            <li> 
                <a href="ajuda.php"><i class="material-icons left">help</i>Ajuda</a>
            </li>
            <li> 
                <a href="perfil.php" class="profile-link">
                    <img src="<?php echo htmlspecialchars($foto); ?>" alt="Admin" class="profile-photo">
                    <span class="profile-name">Admin</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Menu mobile -->
<ul class="sidenav" id="mobile-nav">
    <li><a href="alunos.php"><i class="material-icons left">people</i>Alunos</a></li>
    <li><a href="modalidades.php"><i class="material-icons left">fitness_center</i>Modalidades</a></li>
    <li><a href="logs.php"><i class="material-icons left">history</i>Logs</a></li>
    <li><a href="ajuda.php"><i class="material-icons left">help</i>Ajuda</a></li>
    <li><a href="perfil.php"><i class="material-icons left">account_circle</i>Perfil</a></li>
</ul>

<style>
    .profile-link {
        display: flex !important;
        align-items: center !important;
        padding: 0 15px !important;
        height: 64px !important;
    }
    
    .profile-photo {
        width: 35px !important;
        height: 35px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        object-position: center 20% !important;
        margin-right: 8px !important;
        border: 2px solid rgba(255,255,255,0.3) !important;
        max-width: 35px !important;
        max-height: 35px !important;
        min-width: 35px !important;
        min-height: 35px !important;
        flex-shrink: 0 !important;
        display: inline-block !important;
        vertical-align: middle !important;
    }
    
    .profile-name {
        color: white !important;
        font-weight: 500 !important;
        font-size: 14px !important;
    }
    
    .profile-link:hover .profile-photo {
        border-color: rgba(255,255,255,0.8) !important;
        transform: scale(1.05) !important;
        transition: all 0.3s ease !important;
    }
    
    /* Regras mais específicas para garantir o tamanho */
    .nav-wrapper .right .profile-photo,
    .nav-wrapper .right img.profile-photo,
    .nav-wrapper .right .profile-link img {
        width: 35px !important;
        height: 35px !important;
        max-width: 35px !important;
        max-height: 35px !important;
        min-width: 35px !important;
        min-height: 35px !important;
        object-fit: cover !important;
        object-position: center 20% !important;
        border-radius: 50% !important;
    }
    
    /* Prevenir que qualquer CSS global afete a foto */
    nav img,
    .nav-wrapper img,
    .right img {
        max-width: none !important;
    }
    
    /* Específico para a foto do perfil */
    nav .profile-photo,
    .nav-wrapper .profile-photo,
    .right .profile-photo {
        max-width: 35px !important;
        max-height: 35px !important;
    }
</style> 