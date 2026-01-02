<?php
include 'layouts/head.php';
include_once 'layouts/header.php';
?>
<main>
    <section class="normal_width fade bottom">
        <article class="course" id="cp_article2">
            <h1>ANGLAIS PROFESSIONNEL <?php echo date('Y')?></h1>
            <h2 class="sub_header"> Formation focalisée sur la communication orale, niveaux A1-A2 & B1-B2</h2>
            <div>
                <img src="app/public/images/generalE.jpg" alt="Two people having conversation">
                <h2> Objectif de la formation :</h2>
                               <p>Formation élaborée sur mesure en fonction de vos besoins spécifiques.</p>
                <div class="cp_flex">
                    <div class="content">
                        <h3>Contenu de la formation :</h3>
                        <p>Contenu de la formation adapté à votre environnement professionnel et vos
                            besoins particuliers.
                            Focalisation sur les tâches professionnelles récurrentes propres à votre
                            domaine d&#39;activité.</p>
                            <h4>Orientations possibles:</h4>
                        <ul >
                            <li>Voyage d&#39;affaires à l&#39;étranger ;</li>
                            <li>Communication par mail, au téléphone;</li>
                            <li>Prise en charge d&#39;un visiteur étranger ;</li>
                            <li>Présentation d&#39;une action commerciale ;</li>
                            <li>Préparation d&#39;une réunion;</li>
                            <li>etc.</li>
                            <li>Formation validée par un test Linguaskill.</li>
                        </ul>
                    </div>
                    <div class="points">
                       <h3 class="points">Les points forts de la formation :</h3>
                        <ul>
                            <li>Approches pédagogiques variées, adaptées, interactives et participatives ;</li>
                            <li>Accentuation de la pratique orale ;</li>
                            <li>Utilisation de nombreuses activités diverses.</li>
                        </ul>
                    </div>
                </div>
               <?php include 'layouts/modalGeneralBuissnes.php' ?>
            </div>
        </article>
        <?php include 'layouts/pricing.php' ?>
    </section>

</main>

<?php include 'layouts/footer.php' ?>
