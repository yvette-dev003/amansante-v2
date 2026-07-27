<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Amansante - Centre de Phytothérapie</title>
    <style> 
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #F5F5F0; color: #333; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        
        header { background: white; padding: 20px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: bold; color: #2E7D32; }
        .logo { 
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo img { 
            height: 45px; /* tu peux mettre 40px à 60px selon la taille de ton logo */
            width: auto;
        }
        .logo span { 
            font-size: 24px; 
            font-weight: 800; 
            color: #2E7D32; 
        }
        nav a { margin: 0 12px; text-decoration: none; color: #333; font-weight: 600; }
        nav a:hover { color: #2E7D32; }
        .btn-whatsapp { background: #2E7D32; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; }
        
        .hero { display: flex; align-items: center; padding: 60px 0; gap: 40px; flex-wrap: wrap; }
        .hero-text { flex: 1; min-width: 300px; }
        .hero-text h1 { font-size: 40px; line-height: 1.2; margin-bottom: 20px; }
        .hero-text h1 span { color: #2E7D32; }
        .hero-text p { font-size: 16px; color: #555; margin-bottom: 30px; }
        .btn { padding: 14px 28px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-right: 10px; display: inline-block; }
        .btn-primary { background: #2E7D32; color: white; }
        .btn-secondary { background: white; color: #2E7D32; border: 2px solid #2E7D32; }
        .hero-img { flex: 1; min-width: 300px; }
        .hero-img img { width: 100%; border-radius: 15px; }
    </style>
</head>
<body>

    <header>
        <div class="container header-flex">
            <div class="logo"><img src="/images/logo.jpg"></div>
            <nav>
                <a href="#">Accueil</a>
                <a href="#" class="active">Astuces Naturelles</a>
                <a href="#">Traitements</a>
                <a href="#">Boutique</a>
                <a href="#">A propos</a>
            </nav>
            <a href="https://wa.me/229XXXXXXXX" class="btn-whatsapp">WhatsApp</a>
        </div>
    </header>

    <section class="container hero">
        <div class="hero-text">
            <h1>Retrouvez votre <span>fertilité</span> naturellement</h1>
            <p>Accompagnement personnalisé par des experts en phytothérapie. Des solutions naturelles et efficaces.</p>
            <div>
                <a href="#" class="btn btn-primary">Découvrir</a>
                <a href="#" class="btn btn-secondary">Consultation</a>
            </div>
        </div>
        <div class="hero-img">
            <img src="https://via.placeholder.com/500x350/2E7D32/FFFFFF?text=AMANSANTE" alt="Amansante">
        </div>
    </section>

</body>
</html>