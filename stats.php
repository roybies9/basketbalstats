

<?php
include('header.php');

?>


<section class= "container">
    <div class= "stats-title">
        <h1>Giants u19-statistieken</h1>
    </div>
</section>

<section class= "container-dash container">
    <div class= "stats-sidebar">
        <ul>
            <li><a href="stats.php">Teamoverzicht</a></li>         
            <li><a href= "stats.php?speler=4"><span>#4</span> Cas</a></li>
            <li><a href= "stats.php?speler=5"><span>#5</span> Bas</a></li>
            <li><a href= "stats.php?speler=6"><span>#6</span> Luuk</a></li>
            <li><a href= "stats.php?speler=7"><span>#7</span> Casper</a></li>
            <li><a href= "stats.php?speler=8"><span>#8</span> Tom</a></li>
            <li><a href= "stats.php?speler=9"><span>#9</span> Wink</a></li>
            <li><a href= "stats.php?speler=10"><span>#10</span> Rick</a></li>
            <li><a href= "stats.php?speler=11"><span>#11</span> Bram</a></li>
            <li><a href= "stats.php?speler=12"><span>#12</span> Lenni</a></li>
            <li><a href= "stats.php?speler=13"><span>#13</span> Thijs</a></li>
            <li><a href= "stats.php?speler=14"> <span>#14</span> bankspeler</a></li>
            <li><a href= "stats.php?speler=15"><span>#15</span> Jake</a></li>

        </ul>
    </div>
    <div class= "dashboard">
        <h1>Team overzicht</h1>
        <p>Seizoen 2026/2027</p>

        <div class="stats-cards">
         <div class="stats-card">
            <h2>Points per game</h2>
            <span>0.0</span>
            <p>PPG</p>
            </div>
        
    

        
            <div class="stats-card">
                <h2>rebounds per game</h2>
                <span>0.0</span>
                <p>RPG</p>
            </div>
       

        
            <div class="stats-card">
                <h2>assists per game</h2>
                <span>0.0</span>
                <p>APG</p>
            </div>
       

            <div class="stats-card">
                <h2>Field goal percentage</h2>
                <span>0.0</span>
                <p>FG%</p>
            </div>
        </div>
        <div class="chart-container">
            <h2>Punten per wedstrijd</h2>
            <canvas id="pointsChart"></canvas>
        </div>
    </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="stats.js"></script>